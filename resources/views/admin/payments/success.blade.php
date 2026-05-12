@extends('layouts.master')

@section('title', 'Payment Successful')

@section('css')
<style>
    .success-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 20px;
        text-align: center;
    }
    
    .success-icon {
        width: 120px;
        height: 120px;
        background: linear-gradient(135deg, #28a745 0%, #34ce57 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
        animation: scaleIn 0.5s ease-out;
    }
    
    .success-icon i {
        font-size: 60px;
        color: white;
    }
    
    @keyframes scaleIn {
        0% {
            transform: scale(0);
            opacity: 0;
        }
        50% {
            transform: scale(1.1);
        }
        100% {
            transform: scale(1);
            opacity: 1;
        }
    }
    
    .success-title {
        font-size: 2em;
        font-weight: 700;
        color: #28a745;
        margin-bottom: 15px;
    }
    
    .success-message {
        font-size: 1.1em;
        color: #666;
        margin-bottom: 30px;
    }
    
    .booking-ref {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 30px;
        display: inline-block;
    }
    
    .booking-ref-label {
        font-size: 0.9em;
        color: #888;
        margin-bottom: 5px;
    }
    
    .booking-ref-code {
        font-size: 1.5em;
        font-weight: 700;
        color: #333;
        font-family: monospace;
        letter-spacing: 2px;
    }
    
    .payment-method-badge {
        display: inline-block;
        padding: 8px 20px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.9em;
        margin-bottom: 30px;
    }
    
    .payment-method-badge.khalti {
        background: #5C2D91;
        color: white;
    }
    
    .payment-method-badge.esewa {
        background: #60BB46;
        color: white;
    }
    
    .tickets-section {
        background: white;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        text-align: left;
    }
    
    .tickets-section h5 {
        margin-bottom: 20px;
        color: #333;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .ticket-card {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .ticket-card:last-child {
        margin-bottom: 0;
    }
    
    .ticket-info {
        flex: 1;
    }
    
    .ticket-ref {
        font-family: monospace;
        font-weight: 600;
        color: #333;
    }
    
    .ticket-flight {
        color: #666;
        font-size: 0.9em;
        margin-top: 5px;
    }
    
    .ticket-route {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 600;
    }
    
    .download-btn {
        padding: 10px 20px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }
    
    .download-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    .action-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .action-btn {
        padding: 15px 30px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }
    
    .action-btn.primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .action-btn.secondary {
        background: #f8f9fa;
        color: #333;
        border: 2px solid #e0e0e0;
    }
    
    .action-btn:hover {
        transform: translateY(-2px);
    }
    
    .action-btn.primary:hover {
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
        color: white;
    }
    
    .action-btn.secondary:hover {
        background: #e9ecef;
        color: #333;
    }
    
    .confetti {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 9999;
    }
</style>
@endsection

@section('content')
<div class="success-container">
    <div class="success-icon">
        <i class="ri-check-line"></i>
    </div>
    
    <h1 class="success-title">Payment Successful!</h1>
    <p class="success-message">Your flight booking has been confirmed. You will receive a confirmation email shortly.</p>
    
    <div class="booking-ref">
        <div class="booking-ref-label">Booking Reference</div>
        <div class="booking-ref-code">{{ $bookingReference }}</div>
    </div>
    
    <br>
    
    <span class="payment-method-badge {{ $method }}">
        <i class="ri-wallet-3-line"></i>
        Paid via {{ ucfirst($method) }}
    </span>
    
    @if($tickets->count() > 0)
    <div class="tickets-section">
        <h5><i class="ri-ticket-2-line"></i> Your Tickets</h5>
        
        @foreach($tickets as $ticket)
        <div class="ticket-card">
            <div class="ticket-info">
                <div class="ticket-ref">{{ $ticket->booking_reference }}</div>
                <div class="ticket-flight">
                    Flight: {{ $ticket->flight->flight_number ?? 'N/A' }} | 
                    Class: {{ ucfirst($ticket->class) }} | 
                    Price: Rs {{ number_format($ticket->price, 2) }}
                </div>
            </div>
            <div class="ticket-route">
                {{ $ticket->flight->departureAirport->code ?? 'DEP' }}
                <i class="ri-arrow-right-line"></i>
                {{ $ticket->flight->arrivalAirport->code ?? 'ARR' }}
            </div>
            <a href="{{ route('tickets.download', $ticket->id) }}" class="download-btn">
                <i class="ri-download-2-line"></i> Download
            </a>
        </div>
        @endforeach
    </div>
    @endif
    
    <div class="action-buttons">
        <a href="{{ route('tickets.userTickets') }}" class="action-btn primary">
            <i class="ri-ticket-2-line"></i> View All Tickets
        </a>
        <a href="{{ route('tickets.flights') }}" class="action-btn secondary">
            <i class="ri-plane-line"></i> Book Another Flight
        </a>
    </div>
</div>

<!-- Simple confetti animation -->
<canvas id="confetti" class="confetti"></canvas>

<script>
// Simple confetti effect
(function() {
    const canvas = document.getElementById('confetti');
    const ctx = canvas.getContext('2d');
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
    
    const confetti = [];
    const colors = ['#667eea', '#764ba2', '#28a745', '#ffc107', '#e91e63', '#00bcd4'];
    
    for (let i = 0; i < 100; i++) {
        confetti.push({
            x: Math.random() * canvas.width,
            y: Math.random() * canvas.height - canvas.height,
            w: Math.random() * 10 + 5,
            h: Math.random() * 6 + 4,
            color: colors[Math.floor(Math.random() * colors.length)],
            speed: Math.random() * 3 + 2,
            angle: Math.random() * Math.PI * 2,
            spin: Math.random() * 0.2 - 0.1
        });
    }
    
    function animate() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        
        confetti.forEach((c, i) => {
            ctx.save();
            ctx.translate(c.x + c.w / 2, c.y + c.h / 2);
            ctx.rotate(c.angle);
            ctx.fillStyle = c.color;
            ctx.fillRect(-c.w / 2, -c.h / 2, c.w, c.h);
            ctx.restore();
            
            c.y += c.speed;
            c.angle += c.spin;
            
            if (c.y > canvas.height + 20) {
                confetti[i].y = -20;
                confetti[i].x = Math.random() * canvas.width;
            }
        });
        
        requestAnimationFrame(animate);
    }
    
    animate();
    
    // Stop confetti after 5 seconds
    setTimeout(() => {
        canvas.style.display = 'none';
    }, 5000);
})();
</script>
@endsection
