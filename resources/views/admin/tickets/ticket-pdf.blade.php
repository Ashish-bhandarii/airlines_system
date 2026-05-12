<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flight Ticket - {{ $ticket->flight->flight_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }

        .ticket-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }

        /* Header Section */
        .ticket-header {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: white;
            padding: 30px 40px;
            position: relative;
            overflow: hidden;
        }

        .ticket-header::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .airline-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .airline-name {
            font-size: 32px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .airline-logo {
            font-size: 48px;
            opacity: 0.9;
        }

        .flight-type-badge {
            display: inline-block;
            background: rgba(245, 158, 11, 0.9);
            color: white;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        /* Main Content */
        .ticket-body {
            padding: 40px;
        }

        /* Passenger Info */
        .passenger-section {
            background: #f9fafb;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 30px;
            border-left: 4px solid #2563eb;
        }

        .section-title {
            font-size: 12px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
            font-weight: 600;
        }

        .passenger-name {
            font-size: 24px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .passenger-details {
            display: flex;
            gap: 30px;
            margin-top: 12px;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
        }

        .detail-label {
            font-size: 10px;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .detail-value {
            font-size: 14px;
            color: #374151;
            font-weight: 600;
        }

        /* Flight Route */
        .flight-route-section {
            margin-bottom: 30px;
        }

        .route-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: linear-gradient(to right, #eff6ff, #dbeafe, #eff6ff);
            padding: 30px;
            border-radius: 12px;
            position: relative;
        }

        .route-airport {
            text-align: center;
            flex: 1;
        }

        .airport-code {
            font-size: 42px;
            font-weight: 800;
            color: #1e40af;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }

        .airport-name {
            font-size: 13px;
            color: #4b5563;
            font-weight: 500;
        }

        .city-name {
            font-size: 16px;
            color: #1f2937;
            font-weight: 600;
            margin-top: 4px;
        }

        .route-arrow {
            flex: 0.8;
            text-align: center;
            position: relative;
        }

        .plane-icon {
            font-size: 32px;
            color: #2563eb;
            position: relative;
            z-index: 2;
        }

        .arrow-line {
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(to right, #2563eb, #60a5fa, #2563eb);
            transform: translateY(-50%);
            z-index: 1;
        }

        .arrow-line::after {
            content: '›';
            position: absolute;
            right: -10px;
            top: -12px;
            font-size: 24px;
            color: #2563eb;
        }

        /* Flight Details Grid */
        .flight-details-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
            margin-bottom: 30px;
        }

        .detail-box {
            background: #f9fafb;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        .detail-box-label {
            font-size: 11px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .detail-box-value {
            font-size: 18px;
            color: #111827;
            font-weight: 700;
        }

        .detail-box-sub {
            font-size: 12px;
            color: #6b7280;
            margin-top: 4px;
        }

        /* Time Details */
        .time-details {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            gap: 20px;
            margin-bottom: 30px;
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 25px;
        }

        .time-block {
            text-align: center;
        }

        .time-label {
            font-size: 11px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }

        .time-value {
            font-size: 28px;
            font-weight: 800;
            color: #1f2937;
            margin-bottom: 4px;
        }

        .date-value {
            font-size: 13px;
            color: #6b7280;
            font-weight: 500;
        }

        .duration-divider {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #9ca3af;
        }

        .duration-icon {
            font-size: 24px;
            margin-bottom: 8px;
        }

        .duration-text {
            font-size: 12px;
            font-weight: 600;
            color: #6b7280;
        }

        /* Barcode Section */
        .barcode-section {
            background: #1f2937;
            padding: 30px;
            text-align: center;
            margin-top: 30px;
        }

        .barcode-container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            display: inline-block;
        }

        .barcode {
            font-family: 'Courier New', monospace;
            font-size: 36px;
            letter-spacing: 2px;
            font-weight: 700;
            color: #111827;
        }

        .booking-ref {
            margin-top: 12px;
            font-size: 12px;
            color: #9ca3af;
            letter-spacing: 1px;
        }

        .booking-ref-value {
            color: white;
            font-weight: 700;
            font-size: 18px;
            margin-top: 8px;
        }

        /* Footer */
        .ticket-footer {
            background: #f9fafb;
            padding: 25px 40px;
            border-top: 2px dashed #d1d5db;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .footer-section {
            font-size: 11px;
            color: #6b7280;
            line-height: 1.6;
        }

        .footer-section strong {
            display: block;
            color: #1f2937;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .important-notice {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            margin-top: 20px;
            border-radius: 6px;
        }

        .important-notice strong {
            color: #92400e;
            font-size: 12px;
            display: block;
            margin-bottom: 6px;
        }

        .important-notice p {
            color: #78350f;
            font-size: 11px;
            line-height: 1.5;
        }

        /* Status Badge */
        .status-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #10b981;
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Tear-off perforation effect */
        .tear-line {
            border-top: 2px dashed #d1d5db;
            margin: 0 -40px;
            padding: 0 40px;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }
            
            .ticket-container {
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="ticket-container">
        <!-- Header -->
        <div class="ticket-header">
            <div class="status-badge">✓ CONFIRMED</div>
            <div class="airline-info">
                <div>
                    <div class="airline-name">{{ config('app.name') }}</div>
                    <div style="font-size: 14px; opacity: 0.9; margin-top: 5px;">E-Ticket Confirmation</div>
                </div>
                <div class="airline-logo">✈</div>
            </div>
            @php
                $isDomestic = $ticket->flight->origin->city->country_id === $ticket->flight->destination->city->country_id;
            @endphp
            <span class="flight-type-badge">{{ $isDomestic ? 'Domestic Flight' : 'International Flight' }}</span>
        </div>

        <!-- Body -->
        <div class="ticket-body">
            <!-- Passenger Information -->
            <div class="passenger-section">
                <div class="section-title">Passenger Information</div>
                <div class="passenger-name">{{ strtoupper($ticket->user->name) }}</div>
                <div class="passenger-details">
                    <div class="detail-item">
                        <span class="detail-label">Email</span>
                        <span class="detail-value">{{ $ticket->user->email }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Booking ID</span>
                        <span class="detail-value">#{{ str_pad($ticket->id, 6, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Seat Number</span>
                        <span class="detail-value">{{ $ticket->seat_number ?? 'TBA' }}</span>
                    </div>
                </div>
            </div>

            <!-- Flight Route -->
            <div class="flight-route-section">
                <div class="section-title">Flight Route</div>
                <div class="route-container">
                    <div class="route-airport">
                        <div class="airport-code">{{ strtoupper(substr($ticket->flight->origin->name, 0, 3)) }}</div>
                        <div class="city-name">{{ $ticket->flight->origin->city->name ?? 'N/A' }}</div>
                        <div class="airport-name">{{ $ticket->flight->origin->name }}</div>
                    </div>
                    <div class="route-arrow">
                        <div class="arrow-line"></div>
                        <div class="plane-icon">✈</div>
                    </div>
                    <div class="route-airport">
                        <div class="airport-code">{{ strtoupper(substr($ticket->flight->destination->name, 0, 3)) }}</div>
                        <div class="city-name">{{ $ticket->flight->destination->city->name ?? 'N/A' }}</div>
                        <div class="airport-name">{{ $ticket->flight->destination->name }}</div>
                    </div>
                </div>
            </div>

            <!-- Time Details -->
            <div class="time-details">
                <div class="time-block">
                    <div class="time-label">Departure</div>
                    <div class="time-value">{{ \Carbon\Carbon::parse($ticket->flight->departure)->format('H:i') }}</div>
                    <div class="date-value">{{ \Carbon\Carbon::parse($ticket->flight->departure)->format('D, d M Y') }}</div>
                </div>
                <div class="duration-divider">
                    <div class="duration-icon">⏱</div>
                    @php
                        $departure = \Carbon\Carbon::parse($ticket->flight->departure);
                        $arrival = \Carbon\Carbon::parse($ticket->flight->arrival);
                        $duration = $departure->diff($arrival);
                        $hours = $duration->h + ($duration->days * 24);
                        $minutes = $duration->i;
                    @endphp
                    <div class="duration-text">{{ $hours }}h {{ $minutes }}m</div>
                </div>
                <div class="time-block">
                    <div class="time-label">Arrival</div>
                    <div class="time-value">{{ \Carbon\Carbon::parse($ticket->flight->arrival)->format('H:i') }}</div>
                    <div class="date-value">{{ \Carbon\Carbon::parse($ticket->flight->arrival)->format('D, d M Y') }}</div>
                </div>
            </div>

            <!-- Flight Details -->
            <div class="flight-details-grid">
                <div class="detail-box">
                    <div class="detail-box-label">Flight Number</div>
                    <div class="detail-box-value">{{ $ticket->flight->flight_number }}</div>
                </div>
                <div class="detail-box">
                    <div class="detail-box-label">Airline</div>
                    <div class="detail-box-value">{{ $ticket->flight->airline->name }}</div>
                    <div class="detail-box-sub">{{ $ticket->flight->airline->code }}</div>
                </div>
                <div class="detail-box">
                    <div class="detail-box-label">Aircraft</div>
                    <div class="detail-box-value">{{ $ticket->flight->plane->code ?? 'TBA' }}</div>
                </div>
            </div>

            <div class="tear-line"></div>

            <!-- Barcode Section -->
            <div class="barcode-section">
                <div class="barcode-container">
                    <div class="barcode">||||| {{ $ticket->flight->flight_number }} |||||</div>
                </div>
                <div class="booking-ref">BOOKING REFERENCE</div>
                <div class="booking-ref-value">{{ strtoupper(substr(md5($ticket->id . $ticket->user_id), 0, 6)) }}</div>
            </div>
        </div>

        <!-- Footer -->
        <div class="ticket-footer">
            <div class="footer-grid">
                <div class="footer-section">
                    <strong>Check-in Information</strong>
                    <p>• Online check-in opens 24 hours before departure</p>
                    <p>• Please arrive at least 2 hours before domestic flights</p>
                    <p>• Arrive 3 hours before international flights</p>
                    <p>• Carry a valid government-issued ID</p>
                </div>
                <div class="footer-section">
                    <strong>Baggage Allowance</strong>
                    <p>• Cabin: 7 kg (1 piece)</p>
                    <p>• Check-in: 20 kg ({{ $isDomestic ? 'Domestic' : 'International' }})</p>
                    <p>• Excess baggage charges apply</p>
                    <p>• Restricted items not allowed</p>
                </div>
            </div>

            <div class="important-notice">
                <strong>⚠ Important Notice</strong>
                <p>This is your official e-ticket. Please present this document (printed or digital) along with a valid photo ID at the airport. Ensure all passenger details match your identification documents. Flight timings are subject to change - please confirm 24 hours before departure.</p>
            </div>

            <div style="text-align: center; margin-top: 20px; padding-top: 20px; border-top: 1px solid #e5e7eb;">
                <p style="font-size: 11px; color: #9ca3af;">
                    Generated on {{ now()->format('d M Y, H:i') }} | {{ config('app.name') }} - Sky Routes Nepal
                </p>
                <p style="font-size: 10px; color: #9ca3af; margin-top: 5px;">
                    For support, contact: support@neflyr.com | +977-XXXXXXXXX
                </p>
            </div>
        </div>
    </div>
</body>
</html>
