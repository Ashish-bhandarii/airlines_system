<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\Flight;
use App\Models\SeatLock;
use App\Services\Payment\KhaltiPaymentService;
use App\Services\Payment\EsewaPaymentService;
use App\Services\Pricing\DynamicPricingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    protected KhaltiPaymentService $khaltiService;
    protected EsewaPaymentService $esewaService;
    protected DynamicPricingService $pricingService;

    public function __construct(
        KhaltiPaymentService $khaltiService, 
        EsewaPaymentService $esewaService,
        DynamicPricingService $pricingService
    ) {
        $this->khaltiService = $khaltiService;
        $this->esewaService = $esewaService;
        $this->pricingService = $pricingService;
    }

    /**
     * Show payment method selection page
     */
    public function showPaymentMethods(Request $request)
    {
        $validated = $request->validate([
            'flight_id' => 'required|exists:flights,id',
            'seats' => 'required|integer|min:1',
            'class' => 'nullable|in:economy,business',
            'seat_numbers' => 'nullable|string',
        ]);

        $flight = Flight::findOrFail($validated['flight_id']);
        $seats = (int) $validated['seats'];
        $class = $validated['class'] ?? 'economy';
        $seatNumbers = isset($validated['seat_numbers']) ? explode(',', $validated['seat_numbers']) : [];

        // Check if any of the requested seats are already booked or locked
        if (!empty($seatNumbers)) {
            // Check for already booked seats
            $bookedSeats = $flight->tickets()
                ->whereIn('seat_number', $seatNumbers)
                ->whereIn('status', [0, 1]) // pending or approved
                ->pluck('seat_number')
                ->toArray();
            
            if (!empty($bookedSeats)) {
                return redirect()->route('tickets.booking', ['flight' => $flight->id])
                    ->with('error', 'Some seats are no longer available: ' . implode(', ', $bookedSeats) . '. Please select different seats.');
            }

            // Check for seats locked by other users
            $lockedSeats = SeatLock::where('flight_id', $flight->id)
                ->whereIn('seat_number', $seatNumbers)
                ->active()
                ->where('user_id', '!=', auth()->id())
                ->pluck('seat_number')
                ->toArray();
            
            if (!empty($lockedSeats)) {
                return redirect()->route('tickets.booking', ['flight' => $flight->id])
                    ->with('error', 'Some seats are currently being booked by another user: ' . implode(', ', $lockedSeats) . '. Please select different seats or try again in a few minutes.');
            }

            // Release any previous locks by this user for this flight
            SeatLock::releaseSeats($flight->id, auth()->id());

            // Lock the seats for this user (10 minute expiry)
            $locked = SeatLock::lockSeats($flight->id, auth()->id(), $seatNumbers);
            
            if (!$locked) {
                return redirect()->route('tickets.booking', ['flight' => $flight->id])
                    ->with('error', 'Failed to reserve seats. Please try again.');
            }
        }

        // Use dynamic pricing to calculate the price
        $pricing = $this->pricingService->calculatePrice($flight, $class);
        $pricePerSeat = $pricing['final_price'];
        $basePrice = $pricing['base_price'];
        $isDynamic = $pricing['is_dynamic'];
        $multiplier = $pricing['multiplier'];
        
        $totalAmount = $pricePerSeat * $seats;

        // Generate a temporary booking reference
        $bookingReference = 'TEMP-' . strtoupper(Str::random(8));

        // Store booking details in session for later
        session([
            'pending_booking' => [
                'flight_id' => $flight->id,
                'seats' => $seats,
                'class' => $class,
                'seat_numbers' => $seatNumbers,
                'price_per_seat' => $pricePerSeat,
                'base_price' => $basePrice,
                'total_amount' => $totalAmount,
                'booking_reference' => $bookingReference,
                'is_dynamic_pricing' => $isDynamic,
                'pricing_multiplier' => $multiplier,
            ]
        ]);

        return view('admin.payments.select-method', compact(
            'flight',
            'seats',
            'class',
            'pricePerSeat',
            'basePrice',
            'totalAmount',
            'bookingReference',
            'isDynamic',
            'multiplier'
        ));
    }

    /**
     * Initiate payment with Khalti
     */
    public function initiateKhalti(Request $request)
    {
        $pendingBooking = session('pending_booking');
        
        if (!$pendingBooking) {
            return redirect()->route('tickets.flights')->with('error', 'Booking session expired. Please start again.');
        }

        $flight = Flight::findOrFail($pendingBooking['flight_id']);
        $bookingReference = 'BK-' . strtoupper(Str::random(10));

        // Update session with final booking reference
        session([
            'pending_booking' => array_merge($pendingBooking, [
                'booking_reference' => $bookingReference,
                'payment_method' => 'khalti',
            ])
        ]);

        $paymentData = [
            'return_url' => route('payment.khalti.callback'),
            'website_url' => config('app.url'),
            'amount' => $pendingBooking['total_amount'], // Khalti service converts to paisa
            'purchase_order_id' => $bookingReference,
            'purchase_order_name' => "Flight Booking - {$flight->flight_number}",
            'customer_info' => [
                'name' => auth()->user()->name ?? 'Guest',
                'email' => auth()->user()->email ?? 'guest@example.com',
                'phone' => auth()->user()->phone ?? '9800000000',
            ],
        ];

        $response = $this->khaltiService->initiate($paymentData);

        if ($response['success']) {
            // Store pidx in session for verification
            session(['khalti_pidx' => $response['pidx'] ?? null]);
            
            // If sandbox mode, show the simulated payment page
            if (isset($response['show_payment_page']) && $response['show_payment_page']) {
                return view('admin.payments.sandbox-payment', [
                    'gateway' => 'khalti',
                    'amount' => $response['amount'],
                    'success_url' => $response['success_url'],
                    'failure_url' => route('payment.failure'),
                ]);
            }
            
            // Otherwise redirect to actual payment URL
            return redirect()->away($response['payment_url']);
        }

        Log::error('Khalti payment initiation failed', $response);
        return redirect()->route('tickets.flights')->with('error', 'Payment initiation failed. Please try again.');
    }

    /**
     * Handle Khalti payment callback
     */
    public function khaltiCallback(Request $request)
    {
        $pidx = $request->query('pidx');
        $status = $request->query('status');
        $transactionId = $request->query('transaction_id');
        $purchaseOrderId = $request->query('purchase_order_id');

        $pendingBooking = session('pending_booking');

        if ($status !== 'Completed') {
            // Release seat locks on payment failure
            if ($pendingBooking) {
                SeatLock::releaseSeats($pendingBooking['flight_id'], auth()->id());
            }
            session()->forget(['pending_booking', 'khalti_pidx']);
            return redirect()->route('tickets.flights')->with('error', 'Payment was not completed.');
        }

        // Verify the payment
        $verification = $this->khaltiService->verify($pidx);

        if (!$verification['success'] || !$verification['verified']) {
            Log::error('Khalti payment verification failed', $verification);
            // Release seat locks on verification failure
            if ($pendingBooking) {
                SeatLock::releaseSeats($pendingBooking['flight_id'], auth()->id());
            }
            session()->forget(['pending_booking', 'khalti_pidx']);
            return redirect()->route('tickets.flights')->with('error', 'Payment verification failed.');
        }

        // Create the tickets
        if (!$pendingBooking) {
            return redirect()->route('tickets.flights')->with('error', 'Booking session expired.');
        }

        try {
            DB::beginTransaction();

            $flight = Flight::lockForUpdate()->findOrFail($pendingBooking['flight_id']);
            
            if ($flight->remain_seats < $pendingBooking['seats']) {
                DB::rollBack();
                SeatLock::releaseSeats($pendingBooking['flight_id'], auth()->id());
                return redirect()->route('tickets.flights')->with('error', 'Not enough seats available.');
            }

            $tickets = [];
            $seatNumbers = $pendingBooking['seat_numbers'] ?? [];
            for ($i = 0; $i < $pendingBooking['seats']; $i++) {
                $seatNumber = $seatNumbers[$i] ?? 'AUTO-' . ($i + 1);
                $ticket = Ticket::create([
                    'flight_id' => $flight->id,
                    'user_id' => auth()->id(),
                    'seat_number' => $seatNumber,
                    'booking_reference' => $pendingBooking['booking_reference'] . '-' . ($i + 1),
                    'class' => $pendingBooking['class'],
                    'price' => $pendingBooking['price_per_seat'],
                    'payment_method' => 'khalti',
                    'payment_status' => 'paid',
                    'payment_reference' => $transactionId,
                    'status' => 1, // 1 = approved
                ]);
                $tickets[] = $ticket;
            }

            $flight->decrement('remain_seats', $pendingBooking['seats']);

            // Release seat locks after successful ticket creation
            SeatLock::releaseSeats($pendingBooking['flight_id'], auth()->id());

            DB::commit();

            session()->forget(['pending_booking', 'khalti_pidx']);

            return redirect()->route('payment.success', [
                'booking_reference' => $pendingBooking['booking_reference'],
                'method' => 'khalti'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            // Release seat locks on error
            SeatLock::releaseSeats($pendingBooking['flight_id'], auth()->id());
            Log::error('Ticket creation failed after Khalti payment', ['error' => $e->getMessage()]);
            return redirect()->route('tickets.flights')->with('error', 'Failed to create booking. Please contact support with reference: ' . $transactionId);
        }
    }

    /**
     * Initiate payment with eSewa
     */
    public function initiateEsewa(Request $request)
    {
        $pendingBooking = session('pending_booking');
        
        if (!$pendingBooking) {
            return redirect()->route('tickets.flights')->with('error', 'Booking session expired. Please start again.');
        }

        $bookingReference = 'BK-' . strtoupper(Str::random(10)) . '-' . time();

        // Update session with final booking reference
        session([
            'pending_booking' => array_merge($pendingBooking, [
                'booking_reference' => $bookingReference,
                'payment_method' => 'esewa',
            ])
        ]);

        $paymentData = [
            'amount' => $pendingBooking['total_amount'],
            'tax_amount' => 0,
            'service_charge' => 0,
            'delivery_charge' => 0,
            'transaction_uuid' => $bookingReference,
            'success_url' => route('payment.esewa.success'),
            'failure_url' => route('payment.esewa.failure'),
        ];

        $response = $this->esewaService->initiate($paymentData);

        if ($response['success']) {
            // If sandbox mode, show the simulated payment page
            if (isset($response['show_payment_page']) && $response['show_payment_page']) {
                return view('admin.payments.sandbox-payment', [
                    'gateway' => 'esewa',
                    'amount' => $response['amount'],
                    'success_url' => $response['success_url'],
                    'failure_url' => $response['failure_url'],
                ]);
            }
            
            // If sandbox mode returns a redirect URL directly
            if (isset($response['redirect']) && $response['redirect']) {
                return redirect()->away($response['payment_url']);
            }
            
            // Otherwise, show the form redirect page
            return view('admin.payments.esewa-redirect', [
                'payment_url' => $response['payment_url'],
                'form_data' => $response['form_data'] ?? [],
            ]);
        }

        Log::error('eSewa payment initiation failed', $response);
        return redirect()->route('tickets.flights')->with('error', 'Payment initiation failed. Please try again.');
    }

    /**
     * Handle eSewa success callback
     */
    public function esewaSuccess(Request $request)
    {
        $encodedData = $request->query('data');
        $pendingBooking = session('pending_booking');
        
        if (!$encodedData) {
            if ($pendingBooking) {
                SeatLock::releaseSeats($pendingBooking['flight_id'], auth()->id());
            }
            return redirect()->route('tickets.flights')->with('error', 'Invalid payment response.');
        }

        // Verify the payment
        $verification = $this->esewaService->verify($encodedData);

        if (!$verification['success'] || !$verification['verified']) {
            Log::error('eSewa payment verification failed', $verification);
            if ($pendingBooking) {
                SeatLock::releaseSeats($pendingBooking['flight_id'], auth()->id());
            }
            session()->forget('pending_booking');
            return redirect()->route('tickets.flights')->with('error', 'Payment verification failed.');
        }

        // Create the tickets
        if (!$pendingBooking) {
            return redirect()->route('tickets.flights')->with('error', 'Booking session expired.');
        }

        try {
            DB::beginTransaction();

            $flight = Flight::lockForUpdate()->findOrFail($pendingBooking['flight_id']);
            
            if ($flight->remain_seats < $pendingBooking['seats']) {
                DB::rollBack();
                SeatLock::releaseSeats($pendingBooking['flight_id'], auth()->id());
                return redirect()->route('tickets.flights')->with('error', 'Not enough seats available.');
            }

            $tickets = [];
            $seatNumbers = $pendingBooking['seat_numbers'] ?? [];
            for ($i = 0; $i < $pendingBooking['seats']; $i++) {
                $seatNumber = $seatNumbers[$i] ?? 'AUTO-' . ($i + 1);
                $ticket = Ticket::create([
                    'flight_id' => $flight->id,
                    'user_id' => auth()->id(),
                    'seat_number' => $seatNumber,
                    'booking_reference' => $pendingBooking['booking_reference'] . '-' . ($i + 1),
                    'class' => $pendingBooking['class'],
                    'price' => $pendingBooking['price_per_seat'],
                    'payment_method' => 'esewa',
                    'payment_status' => 'paid',
                    'payment_reference' => $verification['transaction_code'] ?? null,
                    'status' => 1, // 1 = approved
                ]);
                $tickets[] = $ticket;
            }

            $flight->decrement('remain_seats', $pendingBooking['seats']);

            // Release seat locks after successful ticket creation
            SeatLock::releaseSeats($pendingBooking['flight_id'], auth()->id());

            DB::commit();

            session()->forget('pending_booking');

            return redirect()->route('payment.success', [
                'booking_reference' => $pendingBooking['booking_reference'],
                'method' => 'esewa'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            SeatLock::releaseSeats($pendingBooking['flight_id'], auth()->id());
            Log::error('Ticket creation failed after eSewa payment', ['error' => $e->getMessage()]);
            return redirect()->route('tickets.flights')->with('error', 'Failed to create booking. Please contact support.');
        }
    }

    /**
     * Handle eSewa failure callback
     */
    public function esewaFailure(Request $request)
    {
        $pendingBooking = session('pending_booking');
        
        // Release seat locks on payment failure
        if ($pendingBooking) {
            SeatLock::releaseSeats($pendingBooking['flight_id'], auth()->id());
        }
        
        session()->forget('pending_booking');
        return redirect()->route('tickets.flights')->with('error', 'Payment was cancelled or failed.');
    }

    /**
     * Show payment success page
     */
    public function success(Request $request)
    {
        $bookingReference = $request->query('booking_reference');
        $method = $request->query('method');

        $tickets = Ticket::where('booking_reference', 'like', $bookingReference . '%')
            ->with('flight')
            ->get();

        return view('admin.payments.success', compact('bookingReference', 'method', 'tickets'));
    }

    /**
     * Show payment failure page
     */
    public function failure(Request $request)
    {
        $pendingBooking = session('pending_booking');
        
        // Release seat locks on payment failure
        if ($pendingBooking) {
            SeatLock::releaseSeats($pendingBooking['flight_id'], auth()->id());
        }
        
        session()->forget(['pending_booking', 'khalti_pidx']);
        
        $reason = $request->query('reason', 'Payment failed or was cancelled.');
        return view('admin.payments.failure', compact('reason'));
    }

    /**
     * Cancel payment and release seat locks
     */
    public function cancel(Request $request)
    {
        $pendingBooking = session('pending_booking');
        
        // Release seat locks
        if ($pendingBooking) {
            SeatLock::releaseSeats($pendingBooking['flight_id'], auth()->id());
        }
        
        session()->forget(['pending_booking', 'khalti_pidx']);
        
        return redirect()->route('tickets.flights')->with('info', 'Payment cancelled. Your seat selection has been released.');
    }
}
