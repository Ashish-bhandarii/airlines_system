<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Refund extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_id',
        'user_id',
        'flight_id',
        'refund_policy_id',
        'booking_reference',
        'original_amount',
        'refund_percentage',
        'processing_fee',
        'refund_amount',
        'forfeited_amount',
        'hours_before_departure',
        'status',
        'payment_method',
        'refund_method',
        'refund_transaction_id',
        'notes',
        'processed_at',
    ];

    protected $casts = [
        'original_amount' => 'decimal:2',
        'refund_percentage' => 'decimal:2',
        'processing_fee' => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'forfeited_amount' => 'decimal:2',
        'hours_before_departure' => 'integer',
        'processed_at' => 'datetime',
    ];

    /**
     * Relationship to ticket
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class)->withTrashed();
    }

    /**
     * Relationship to user
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship to flight
     */
    public function flight(): BelongsTo
    {
        return $this->belongsTo(Flight::class);
    }

    /**
     * Relationship to refund policy
     */
    public function refundPolicy(): BelongsTo
    {
        return $this->belongsTo(RefundPolicy::class);
    }

    /**
     * Scope for pending refunds
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope for completed refunds
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Scope for user's refunds
     */
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Mark refund as processing
     */
    public function markAsProcessing(): bool
    {
        return $this->update([
            'status' => 'processing',
        ]);
    }

    /**
     * Mark refund as completed
     */
    public function markAsCompleted(?string $transactionId = null, ?string $refundMethod = null): bool
    {
        return $this->update([
            'status' => 'completed',
            'refund_transaction_id' => $transactionId,
            'refund_method' => $refundMethod ?? 'wallet_credit',
            'processed_at' => now(),
        ]);
    }

    /**
     * Mark refund as failed
     */
    public function markAsFailed(?string $notes = null): bool
    {
        return $this->update([
            'status' => 'failed',
            'notes' => $notes,
        ]);
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending' => 'warning',
            'processing' => 'info',
            'completed' => 'success',
            'failed' => 'danger',
            default => 'secondary',
        };
    }
}
