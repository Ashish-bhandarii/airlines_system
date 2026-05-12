@extends('layouts.master')

@section('title', 'Select Payment Method')

@section('css')
<style>
    .payment-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
    }
    
    .booking-summary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
    }
    
    .booking-summary h4 {
        font-weight: 600;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        padding: 10px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .summary-row:last-child {
        border-bottom: none;
        font-size: 1.3em;
        font-weight: 700;
        margin-top: 10px;
        padding-top: 15px;
        border-top: 2px solid rgba(255, 255, 255, 0.3);
    }
    
    .payment-methods {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }
    
    .payment-card {
        background: white;
        border: 2px solid #e0e0e0;
        border-radius: 15px;
        padding: 30px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .payment-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    }
    
    .payment-card.khalti {
        border-color: #5C2D91;
    }
    
    .payment-card.khalti:hover {
        border-color: #5C2D91;
        box-shadow: 0 15px 35px rgba(92, 45, 145, 0.2);
    }
    
    .payment-card.esewa {
        border-color: #60BB46;
    }
    
    .payment-card.esewa:hover {
        border-color: #60BB46;
        box-shadow: 0 15px 35px rgba(96, 187, 70, 0.2);
    }
    
    .payment-logo {
        width: 120px;
        height: 60px;
        object-fit: contain;
        margin-bottom: 15px;
    }
    
    .payment-name {
        font-size: 1.3em;
        font-weight: 600;
        margin-bottom: 10px;
        color: #333;
    }
    
    .payment-desc {
        color: #666;
        font-size: 0.9em;
        margin-bottom: 20px;
    }
    
    .payment-btn {
        width: 100%;
        padding: 12px 25px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1em;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .payment-btn.khalti-btn {
        background: linear-gradient(135deg, #5C2D91 0%, #7B3FA0 100%);
        color: white;
    }
    
    .payment-btn.khalti-btn:hover {
        background: linear-gradient(135deg, #4A2373 0%, #6B3090 100%);
    }
    
    .payment-btn.esewa-btn {
        background: linear-gradient(135deg, #60BB46 0%, #7ACC60 100%);
        color: white;
    }
    
    .payment-btn.esewa-btn:hover {
        background: linear-gradient(135deg, #50A036 0%, #6ABB50 100%);
    }
    
    .test-mode-badge {
        position: absolute;
        top: 10px;
        right: -30px;
        background: #ff9800;
        color: white;
        padding: 5px 40px;
        font-size: 0.7em;
        font-weight: 600;
        transform: rotate(45deg);
    }
    
    .flight-info {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid rgba(255, 255, 255, 0.2);
    }
    
    .flight-route {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .airport-code {
        font-size: 1.5em;
        font-weight: 700;
    }
    
    .flight-arrow {
        font-size: 1.5em;
    }
    
    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #667eea;
        text-decoration: none;
        font-weight: 500;
        margin-bottom: 20px;
        transition: all 0.3s ease;
    }
    
    .back-btn:hover {
        color: #5567d5;
        transform: translateX(-5px);
    }
    
    .security-note {
        text-align: center;
        margin-top: 30px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 10px;
        color: #666;
        font-size: 0.9em;
    }
    
    .security-note i {
        color: #28a745;
        margin-right: 8px;
    }
</style>
@endsection

@section('content')
<div class="payment-container">
    <a href="{{ route('tickets.flights') }}" class="back-btn">
        <i class="ri-arrow-left-line"></i> Back to Flights
    </a>
    
    <div class="booking-summary">
        <h4><i class="ri-plane-fill"></i> Booking Summary</h4>
        
        <div class="flight-info">
            <div class="flight-route">
                <span class="airport-code">{{ $flight->departureAirport->code ?? 'DEP' }}</span>
                <span class="flight-arrow">→</span>
                <span class="airport-code">{{ $flight->arrivalAirport->code ?? 'ARR' }}</span>
            </div>
            <div>
                <strong>{{ $flight->flight_number }}</strong><br>
                <small>{{ $flight->departure->format('M d, Y - H:i') }}</small>
            </div>
        </div>
        
        <div class="summary-row">
            <span>Flight</span>
            <span>{{ $flight->departureAirport->city->name ?? 'Departure' }} → {{ $flight->arrivalAirport->city->name ?? 'Arrival' }}</span>
        </div>
        <div class="summary-row">
            <span>Class</span>
            <span style="text-transform: capitalize;">{{ $class }}</span>
        </div>
        <div class="summary-row">
            <span>Passengers</span>
            <span>{{ $seats }}</span>
        </div>
        <div class="summary-row">
            <span>Price per seat</span>
            <span>
                Rs {{ number_format($pricePerSeat, 2) }}
                @if(isset($isDynamic) && $isDynamic && isset($basePrice) && $basePrice != $pricePerSeat)
                    <small style="opacity: 0.8;">
                        <del>Rs {{ number_format($basePrice, 2) }}</del>
                    </small>
                @endif
            </span>
        </div>
        @if(isset($isDynamic) && $isDynamic && isset($multiplier) && $multiplier != 1)
        <div class="summary-row" style="border-bottom: none; padding: 5px 0;">
            <span><i class="ri-flashlight-line"></i> Dynamic Pricing</span>
            <span>
                @if($multiplier > 1)
                    <span class="badge" style="background: rgba(255,255,255,0.2);">+{{ number_format(($multiplier - 1) * 100, 0) }}% surge</span>
                @else
                    <span class="badge" style="background: rgba(255,255,255,0.2);">{{ number_format(($multiplier - 1) * 100, 0) }}% discount</span>
                @endif
            </span>
        </div>
        @endif
        <div class="summary-row">
            <span>Total Amount</span>
            <span>Rs {{ number_format($totalAmount, 2) }}</span>
        </div>
    </div>
    
    <h5 class="mb-4 text-center">Choose Your Payment Method</h5>
    
    <div class="payment-methods">
        @if(config('payment.gateways.khalti.enabled'))
        <div class="payment-card khalti">
            @if(config('payment.gateways.khalti.mode') === 'test')
            <span class="test-mode-badge">TEST MODE</span>
            @endif
            <img src="https://khalti.s3.ap-south-1.amazonaws.com/KPP/khalti-icon.png" 
                 alt="Khalti" class="payment-logo"
                 onerror="this.src='https://web.khalti.com/static/img/logo1.png'">
            <div class="payment-name">Khalti</div>
            <div class="payment-desc">Pay securely using Khalti Digital Wallet or connected bank accounts</div>
            <form action="{{ route('payment.khalti.initiate') }}" method="POST">
                @csrf
                <button type="submit" class="payment-btn khalti-btn">
                    <i class="ri-wallet-3-line"></i> Pay with Khalti
                </button>
            </form>
        </div>
        @endif
        
        @if(config('payment.gateways.esewa.enabled'))
        <div class="payment-card esewa">
            @if(config('payment.gateways.esewa.mode') === 'test')
            <span class="test-mode-badge">TEST MODE</span>
            @endif
            <img src="https://esewa.com.np/common/images/esewa_logo.png" 
                 alt="eSewa" class="payment-logo"
                 onerror="this.src='https://cdn.esewa.com.np/ui/images/esewa_og.png'">
            <div class="payment-name">eSewa</div>
            <div class="payment-desc">Pay securely using eSewa Digital Wallet</div>
            <form action="{{ route('payment.esewa.initiate') }}" method="POST">
                @csrf
                <button type="submit" class="payment-btn esewa-btn">
                    <i class="ri-wallet-3-line"></i> Pay with eSewa
                </button>
            </form>
        </div>
        @endif
    </div>
    
    <div class="security-note">
        <i class="ri-shield-check-line"></i>
        Your payment information is secure. We use industry-standard encryption to protect your data.
    </div>
    
    <div class="text-center mt-4">
        <a href="{{ route('payment.cancel') }}" class="btn btn-outline-secondary">
            <i class="ri-close-line"></i> Cancel & Go Back
        </a>
        <p class="text-muted mt-2" style="font-size: 0.85em;">
            <i class="ri-time-line"></i> Your seats are reserved for 10 minutes. Please complete payment within this time.
        </p>
    </div>
</div>
@endsection
