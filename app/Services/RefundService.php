<?php

namespace App\Services;

use App\Models\Flight;
use App\Models\Refund;
use App\Models\RefundPolicy;
use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RefundService
{
    /**
     * Calculate refund for a ticket
     */
    public function calculateRefund(Ticket $ticket): array
    {
        $ticket->loadMissing('flight');
        $flight = $ticket->flight;
        
        $departureTime = $flight->departure_time ?? $flight->departure;
        $hoursBeforeDeparture = (int) now()->diffInHours($departureTime, false);
        
        // Get the amount paid for this ticket
        $originalAmount = $this->getTicketAmount($ticket);
        
        // Check if refund is even possible
        if ($hoursBeforeDeparture < 0) {
            return [
                'can_refund' => false,
                'reason' => 'Flight has already departed',
                'original_amount' => $originalAmount,
                'refund_amount' => 0,
                'forfeited_amount' => $originalAmount,
                'refund_percentage' => 0,
                'hours_before_departure' => $hoursBeforeDeparture,
            ];
        }
        
        $minHours = config('app.cancellation_hours_before_departure', 24);
        if ($hoursBeforeDeparture < $minHours) {
            return [
                'can_refund' => false,
                'reason' => "Cancellation not allowed within {$minHours} hours of departure",
                'original_amount' => $originalAmount,
                'refund_amount' => 0,
                'forfeited_amount' => $originalAmount,
                'refund_percentage' => 0,
                'hours_before_departure' => $hoursBeforeDeparture,
            ];
        }
        
        // Find applicable refund policy
        $policy = RefundPolicy::findForHours($hoursBeforeDeparture);
        
        if (!$policy) {
            // No policy found - use default (no refund)
            return [
                'can_refund' => true,
                'reason' => 'No refund policy applies - cancellation allowed but no refund',
                'original_amount' => $originalAmount,
                'refund_amount' => 0,
                'forfeited_amount' => $originalAmount,
                'refund_percentage' => 0,
                'processing_fee' => 0,
                'hours_before_departure' => $hoursBeforeDeparture,
                'policy' => null,
            ];
        }
        
        // Calculate refund based on policy
        $refundDetails = $policy->calculateRefund($originalAmount);
        
        return [
            'can_refund' => true,
            'reason' => null,
            'original_amount' => $originalAmount,
            'refund_amount' => $refundDetails['refund_amount'],
            'forfeited_amount' => $refundDetails['forfeited_amount'],
            'refund_percentage' => $refundDetails['refund_percentage'],
            'processing_fee' => $refundDetails['processing_fee'],
            'hours_before_departure' => $hoursBeforeDeparture,
            'policy' => $policy,
            'policy_name' => $policy->name,
        ];
    }

    /**
     * Calculate refund for multiple tickets (group booking)
     */
    public function calculateGroupRefund(array $ticketIds): array
    {
        $tickets = Ticket::whereIn('id', $ticketIds)->with('flight')->get();
        
        if ($tickets->isEmpty()) {
            return [
                'can_refund' => false,
                'reason' => 'No tickets found',
                'tickets' => [],
            ];
        }
        
        $totalOriginal = 0;
        $totalRefund = 0;
        $totalForfeited = 0;
        $ticketDetails = [];
        $canRefundAll = true;
        $reason = null;
        
        foreach ($tickets as $ticket) {
            $refundInfo = $this->calculateRefund($ticket);
            $ticketDetails[] = array_merge($refundInfo, ['ticket_id' => $ticket->id]);
            
            if (!$refundInfo['can_refund']) {
                $canRefundAll = false;
                $reason = $refundInfo['reason'];
            }
            
            $totalOriginal += $refundInfo['original_amount'];
            $totalRefund += $refundInfo['refund_amount'];
            $totalForfeited += $refundInfo['forfeited_amount'];
        }
        
        return [
            'can_refund' => $canRefundAll,
            'reason' => $reason,
            'total_original_amount' => $totalOriginal,
            'total_refund_amount' => $totalRefund,
            'total_forfeited_amount' => $totalForfeited,
            'ticket_count' => $tickets->count(),
            'tickets' => $ticketDetails,
        ];
    }

    /**
     * Process refund for a ticket
     */
    public function processRefund(Ticket $ticket, ?string $notes = null): Refund
    {
        $refundInfo = $this->calculateRefund($ticket);
        
        if (!$refundInfo['can_refund']) {
            throw new \Exception($refundInfo['reason']);
        }
        
        $ticket->loadMissing('flight', 'user');
        
        return DB::transaction(function () use ($ticket, $refundInfo, $notes) {
            // Create refund record
            $refund = Refund::create([
                'ticket_id' => $ticket->id,
                'user_id' => $ticket->user_id,
                'flight_id' => $ticket->flight_id,
                'refund_policy_id' => $refundInfo['policy']?->id,
                'booking_reference' => $ticket->booking_reference,
                'original_amount' => $refundInfo['original_amount'],
                'refund_percentage' => $refundInfo['refund_percentage'],
                'processing_fee' => $refundInfo['processing_fee'] ?? 0,
                'refund_amount' => $refundInfo['refund_amount'],
                'forfeited_amount' => $refundInfo['forfeited_amount'],
                'hours_before_departure' => $refundInfo['hours_before_departure'],
                'status' => 'pending',
                'payment_method' => $ticket->payment_method ?? 'unknown',
                'notes' => $notes,
            ]);
            
            // Update ticket with refund info
            $ticket->update([
                'is_refunded' => true,
                'refund_amount' => $refundInfo['refund_amount'],
            ]);
            
            // For now, auto-complete the refund (in production, this might go through a queue)
            // In a real system, you'd integrate with payment gateways for actual refunds
            $this->completeRefund($refund);
            
            return $refund;
        });
    }

    /**
     * Process refund for a group of tickets (booking reference)
     */
    public function processGroupRefund(string $bookingReference, int $userId, ?string $notes = null): array
    {
        $tickets = Ticket::where('booking_reference', $bookingReference)
            ->where('user_id', $userId)
            ->where('status', '!=', 2) // Not already cancelled
            ->with('flight')
            ->get();
        
        if ($tickets->isEmpty()) {
            throw new \Exception('No active tickets found for this booking');
        }
        
        $refunds = [];
        
        foreach ($tickets as $ticket) {
            $refunds[] = $this->processRefund($ticket, $notes);
        }
        
        return $refunds;
    }

    /**
     * Complete a refund (mark as completed)
     * In production, this would integrate with payment gateways
     */
    public function completeRefund(Refund $refund): bool
    {
        // In a real system, you would:
        // 1. Call the payment gateway's refund API
        // 2. Credit the user's wallet
        // 3. Send notification email
        
        // For now, we just mark it as completed
        $refund->markAsCompleted(
            'REF-' . strtoupper(uniqid()),
            'wallet_credit'
        );
        
        // Log the refund
        Log::info('Refund processed', [
            'refund_id' => $refund->id,
            'user_id' => $refund->user_id,
            'amount' => $refund->refund_amount,
        ]);
        
        return true;
    }

    /**
     * Get the amount paid for a ticket
     */
    protected function getTicketAmount(Ticket $ticket): float
    {
        // If ticket has stored amount, use that
        if ($ticket->amount_paid) {
            return (float) $ticket->amount_paid;
        }
        
        // Otherwise, calculate from flight price and class
        $flight = $ticket->flight;
        $class = $ticket->seat_class ?? 'economy';
        
        if ($class === 'business') {
            return (float) ($flight->business_price ?? ($flight->price * 1.5));
        }
        
        return (float) ($flight->economy_price ?? $flight->price);
    }

    /**
     * Get refund policy tiers for display
     */
    public function getRefundPolicyTiers(): array
    {
        return RefundPolicy::getPolicyTiers();
    }

    /**
     * Get user's refund history
     */
    public function getUserRefundHistory(int $userId, int $limit = 10)
    {
        return Refund::forUser($userId)
            ->with(['flight', 'ticket', 'refundPolicy'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
