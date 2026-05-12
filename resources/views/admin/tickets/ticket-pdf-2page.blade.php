<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket - {{ $ticket->flight->flight_number }}</title>
    <style>
        @page {
            margin: 0;
            size: A4;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', 'Arial', sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.6;
        }

        /* =============== PAGE 1: E-TICKET =============== */
        .page {
            page-break-after: always;
            width: 100%;
            height: 297mm;
            position: relative;
            background: white;
        }

        .page:last-child {
            page-break-after: avoid;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            padding: 40px 50px;
            position: relative;
            overflow: hidden;
        }

        .header::after {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .airline-section {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .airline-left, .airline-right {
            display: table-cell;
            vertical-align: middle;
        }

        .airline-logo {
            font-size: 48px;
            margin-bottom: 10px;
        }

        .airline-name {
            font-size: 28px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .airline-tagline {
            font-size: 14px;
            opacity: 0.9;
            margin-top: 5px;
        }

        .ticket-status {
            text-align: right;
        }

        .status-badge {
            background: #10b981;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 16px;
            display: inline-block;
        }

        .flight-type-badge {
            background: rgba(245, 158, 11, 0.9);
            padding: 6px 15px;
            border-radius: 15px;
            font-size: 14px;
            margin-top: 10px;
            display: inline-block;
        }

        /* Passenger Info */
        .passenger-section {
            padding: 40px 50px;
            background: #f8fafc;
            border-bottom: 3px dashed #cbd5e1;
        }

        .passenger-name {
            font-size: 24px;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .info-grid {
            display: table;
            width: 100%;
            margin-top: 15px;
        }

        .info-item {
            display: table-cell;
            padding: 10px 20px;
            width: 25%;
            border-right: 1px solid #e2e8f0;
        }

        .info-item:last-child {
            border-right: none;
        }

        .info-label {
            font-size: 11px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 16px;
            font-weight: bold;
            color: #1e293b;
        }

        /* Flight Route */
        .route-section {
            padding: 40px 50px;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        }

        .route-container {
            display: table;
            width: 100%;
        }

        .route-item {
            display: table-cell;
            text-align: center;
            vertical-align: middle;
            width: 40%;
        }

        .route-arrow {
            display: table-cell;
            width: 20%;
            text-align: center;
            vertical-align: middle;
        }

        .arrow-icon {
            font-size: 40px;
            color: #3b82f6;
        }

        .flight-icon {
            font-size: 30px;
            display: inline-block;
            margin: 0 10px;
        }

        .airport-code {
            font-size: 48px;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 5px;
        }

        .city-name {
            font-size: 18px;
            color: #475569;
            margin-bottom: 3px;
        }

        .airport-name {
            font-size: 12px;
            color: #94a3b8;
        }

        /* Time Section */
        .time-section {
            padding: 30px 50px;
            background: white;
        }

        .time-container {
            display: table;
            width: 100%;
        }

        .time-item {
            display: table-cell;
            text-align: center;
            width: 40%;
        }

        .time-divider {
            display: table-cell;
            width: 20%;
            text-align: center;
            vertical-align: middle;
        }

        .time-label {
            font-size: 12px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }

        .time-value {
            font-size: 28px;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 5px;
        }

        .date-value {
            font-size: 14px;
            color: #475569;
        }

        .duration {
            background: #f1f5f9;
            padding: 10px 20px;
            border-radius: 20px;
            display: inline-block;
        }

        .duration-text {
            font-size: 14px;
            font-weight: bold;
            color: #475569;
        }

        /* Flight Details */
        .details-section {
            padding: 30px 50px;
            background: #f8fafc;
        }

        .details-grid {
            display: table;
            width: 100%;
        }

        .detail-box {
            display: table-cell;
            padding: 20px;
            background: white;
            border-radius: 8px;
            margin-right: 15px;
            border: 1px solid #e2e8f0;
            text-align: center;
            width: 33.33%;
        }

        .detail-label {
            font-size: 11px;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .detail-value {
            font-size: 20px;
            font-weight: bold;
            color: #1e3a8a;
        }

        .detail-sub {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 3px;
        }

        /* Barcode Section */
        .barcode-section {
            padding: 30px 50px;
            text-align: center;
            background: white;
        }

        .barcode {
            font-family: 'Courier New', monospace;
            font-size: 32px;
            font-weight: bold;
            letter-spacing: 3px;
            color: #1e3a8a;
            padding: 15px;
            background: white;
            border: 2px solid #e2e8f0;
            display: inline-block;
            border-radius: 8px;
        }

        .booking-ref {
            margin-top: 15px;
        }

        .booking-ref-label {
            font-size: 11px;
            color: #64748b;
            text-transform: uppercase;
        }

        .booking-ref-value {
            font-size: 24px;
            font-weight: bold;
            color: #1e3a8a;
            letter-spacing: 3px;
        }

        /* =============== PAGE 2: BOARDING PASS & INFO =============== */
        .boarding-pass {
            padding: 50px;
            background: white;
        }

        .bp-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e2e8f0;
        }

        .bp-title {
            font-size: 32px;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 10px;
        }

        .bp-subtitle {
            font-size: 14px;
            color: #64748b;
        }

        .bp-main {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            padding: 40px;
            border-radius: 12px;
            margin-bottom: 30px;
        }

        .bp-flight-route {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }

        .bp-airport {
            display: table-cell;
            text-align: center;
            width: 40%;
        }

        .bp-arrow {
            display: table-cell;
            width: 20%;
            text-align: center;
            font-size: 36px;
            color: #3b82f6;
        }

        .bp-code {
            font-size: 64px;
            font-weight: bold;
            color: #1e3a8a;
        }

        .bp-city {
            font-size: 16px;
            color: #475569;
            margin-top: 5px;
        }

        .bp-details-grid {
            display: table;
            width: 100%;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        .bp-detail {
            display: table-cell;
            width: 33.33%;
            padding: 15px;
            text-align: center;
            border-right: 1px solid #e2e8f0;
        }

        .bp-detail:last-child {
            border-right: none;
        }

        .bp-detail-label {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 8px;
        }

        .bp-detail-value {
            font-size: 22px;
            font-weight: bold;
            color: #1e3a8a;
        }

        /* Important Information */
        .info-section {
            margin-top: 30px;
        }

        .info-title {
            font-size: 20px;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
        }

        .info-box {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 4px;
        }

        .info-box-title {
            font-size: 14px;
            font-weight: bold;
            color: #92400e;
            margin-bottom: 10px;
        }

        .info-list {
            list-style: none;
            padding-left: 0;
        }

        .info-list li {
            padding: 5px 0;
            color: #78350f;
            font-size: 12px;
        }

        .info-list li:before {
            content: "• ";
            font-weight: bold;
            margin-right: 8px;
        }

        .terms-section {
            background: #f8fafc;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }

        .terms-title {
            font-size: 14px;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 10px;
        }

        .terms-list {
            font-size: 11px;
            color: #64748b;
            line-height: 1.8;
        }

        .terms-list li {
            margin-bottom: 5px;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 30px;
            background: #f8fafc;
            color: #64748b;
            font-size: 11px;
        }

        .footer-logo {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .footer-text {
            margin-bottom: 5px;
        }

        .footer-contact {
            margin-top: 15px;
            font-size: 10px;
        }
    </style>
</head>
<body>
    @php
        $isDomestic = $ticket->flight->origin->city->country_id === $ticket->flight->destination->city->country_id;
        $flightType = $isDomestic ? 'Domestic Flight' : 'International Flight';
        $flagEmoji = $isDomestic ? 'NP' : 'WW';
    @endphp

    <!-- PAGE 1: E-TICKET -->
    <div class="page">
        <!-- Header -->
        <div class="header">
            <div class="airline-section">
                <div class="airline-left">
                    <div class="airline-logo">&#9992;</div>
                    <div class="airline-name">NEFLYR AIRLINES</div>
                    <div class="airline-tagline">Sky Routes Nepal</div>
                </div>
                <div class="airline-right">
                    <div class="ticket-status">
                        <div class="status-badge">&#10004; CONFIRMED</div>
                        <div class="flight-type-badge">{{ $flagEmoji }} {{ $flightType }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Passenger Info -->
        <div class="passenger-section">
            <div class="passenger-name">{{ strtoupper($ticket->user->name) }}</div>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label">Email</div>
                    <div class="info-value">{{ $ticket->user->email }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Booking ID</div>
                    <div class="info-value">#{{ str_pad($ticket->id, 6, '0', STR_PAD_LEFT) }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Seat Number</div>
                    <div class="info-value">{{ $ticket->seat_number ?? 'TBA' }}</div>
                </div>
                <div class="info-item">
                    <div class="info-label">Class</div>
                    <div class="info-value">Economy</div>
                </div>
            </div>
        </div>

        <!-- Flight Route -->
        <div class="route-section">
            <div class="route-container">
                <div class="route-item">
                    <div class="airport-code">{{ strtoupper(substr($ticket->flight->origin->name, 0, 3)) }}</div>
                    <div class="city-name">{{ $ticket->flight->origin->city->name ?? 'N/A' }}</div>
                    <div class="airport-name">{{ $ticket->flight->origin->name }}</div>
                </div>
                <div class="route-arrow">
                    <div class="arrow-icon">&#8594;</div>
                    <div class="flight-icon">&#9992;</div>
                </div>
                <div class="route-item">
                    <div class="airport-code">{{ strtoupper(substr($ticket->flight->destination->name, 0, 3)) }}</div>
                    <div class="city-name">{{ $ticket->flight->destination->city->name ?? 'N/A' }}</div>
                    <div class="airport-name">{{ $ticket->flight->destination->name }}</div>
                </div>
            </div>
        </div>

        <!-- Time Details -->
        <div class="time-section">
            <div class="time-container">
                <div class="time-item">
                    <div class="time-label">Departure</div>
                    <div class="time-value">{{ \Carbon\Carbon::parse($ticket->flight->departure)->format('H:i') }}</div>
                    <div class="date-value">{{ \Carbon\Carbon::parse($ticket->flight->departure)->format('D, d M Y') }}</div>
                </div>
                <div class="time-divider">
                    @php
                        $departure = \Carbon\Carbon::parse($ticket->flight->departure);
                        $arrival = \Carbon\Carbon::parse($ticket->flight->arrival);
                        $duration = $departure->diff($arrival);
                        $hours = $duration->h + ($duration->days * 24);
                        $minutes = $duration->i;
                    @endphp
                    <div class="duration">
                        <div class="duration-text">{{ $hours }}h {{ $minutes }}m</div>
                    </div>
                </div>
                <div class="time-item">
                    <div class="time-label">Arrival</div>
                    <div class="time-value">{{ \Carbon\Carbon::parse($ticket->flight->arrival)->format('H:i') }}</div>
                    <div class="date-value">{{ \Carbon\Carbon::parse($ticket->flight->arrival)->format('D, d M Y') }}</div>
                </div>
            </div>
        </div>

        <!-- Flight Details -->
        <div class="details-section">
            <div class="details-grid">
                <div class="detail-box">
                    <div class="detail-label">Flight Number</div>
                    <div class="detail-value">{{ $ticket->flight->flight_number }}</div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Airline</div>
                    <div class="detail-value">{{ $ticket->flight->airline->name }}</div>
                    <div class="detail-sub">{{ $ticket->flight->airline->code }}</div>
                </div>
                <div class="detail-box">
                    <div class="detail-label">Aircraft</div>
                    <div class="detail-value">{{ $ticket->flight->plane->code ?? 'TBA' }}</div>
                </div>
            </div>
        </div>

        <!-- Barcode -->
        <div class="barcode-section">
            <div class="barcode">| | | {{ $ticket->flight->flight_number }} | | |</div>
            <div class="booking-ref">
                <div class="booking-ref-label">Booking Reference</div>
                <div class="booking-ref-value">{{ strtoupper(substr(md5($ticket->id . $ticket->user_id), 0, 6)) }}</div>
            </div>
        </div>
    </div>

    <!-- PAGE 2: BOARDING PASS & INFORMATION -->
    <div class="page">
        <div class="boarding-pass">
            <!-- Boarding Pass Header -->
            <div class="bp-header">
                <div class="bp-title">BOARDING PASS</div>
                <div class="bp-subtitle">Please arrive at the gate 45 minutes before departure</div>
            </div>

            <!-- Main Boarding Pass -->
            <div class="bp-main">
                <div class="bp-flight-route">
                    <div class="bp-airport">
                        <div class="bp-code">{{ strtoupper(substr($ticket->flight->origin->name, 0, 3)) }}</div>
                        <div class="bp-city">{{ $ticket->flight->origin->city->name ?? 'N/A' }}</div>
                    </div>
                    <div class="bp-arrow">&#8594;</div>
                    <div class="bp-airport">
                        <div class="bp-code">{{ strtoupper(substr($ticket->flight->destination->name, 0, 3)) }}</div>
                        <div class="bp-city">{{ $ticket->flight->destination->city->name ?? 'N/A' }}</div>
                    </div>
                </div>

                <div class="bp-details-grid">
                    <div class="bp-detail">
                        <div class="bp-detail-label">Passenger</div>
                        <div class="bp-detail-value">{{ strtoupper(substr($ticket->user->name, 0, 15)) }}</div>
                    </div>
                    <div class="bp-detail">
                        <div class="bp-detail-label">Flight</div>
                        <div class="bp-detail-value">{{ $ticket->flight->flight_number }}</div>
                    </div>
                    <div class="bp-detail">
                        <div class="bp-detail-label">Gate</div>
                        <div class="bp-detail-value">{{ chr(65 + ($ticket->id % 10)) }}{{ ($ticket->id % 20) + 1 }}</div>
                    </div>
                    <div class="bp-detail">
                        <div class="bp-detail-label">Seat</div>
                        <div class="bp-detail-value">{{ $ticket->seat_number ?? 'TBA' }}</div>
                    </div>
                    <div class="bp-detail">
                        <div class="bp-detail-label">Boarding Time</div>
                        <div class="bp-detail-value">{{ \Carbon\Carbon::parse($ticket->flight->departure)->subMinutes(30)->format('H:i') }}</div>
                    </div>
                    <div class="bp-detail">
                        <div class="bp-detail-label">Date</div>
                        <div class="bp-detail-value">{{ \Carbon\Carbon::parse($ticket->flight->departure)->format('d/m') }}</div>
                    </div>
                </div>
            </div>

            <!-- Important Information -->
            <div class="info-section">
                <div class="info-title">Important Information</div>

                <div class="info-box">
                    <div class="info-box-title">Check-in & Boarding</div>
                    <ul class="info-list">
                        <li>Check-in: {{ $isDomestic ? '3 hours' : '4 hours' }} before departure</li>
                        <li>Boarding starts: 45 minutes before departure</li>
                        <li>Gate closes: 20 minutes before departure</li>
                        <li>Bring valid government-issued photo ID</li>
                    </ul>
                </div>

                <div class="info-box">
                    <div class="info-box-title">Baggage Allowance</div>
                    <ul class="info-list">
                        <li>Check-in: 20 kg ({{ $isDomestic ? 'Domestic' : 'International' }})</li>
                        <li>Cabin: 7 kg (1 piece)</li>
                        <li>Personal item allowed (laptop bag, handbag)</li>
                        <li>Excess baggage charges apply</li>
                    </ul>
                </div>

                <div class="terms-section">
                    <div class="terms-title">Terms & Conditions</div>
                    <ul class="terms-list">
                        <li>This is an electronic ticket. No paper ticket is required for travel.</li>
                        <li>Please verify all flight details before proceeding to the airport.</li>
                        <li>Passengers must complete web check-in or airport check-in before boarding.</li>
                        <li>Flight schedules are subject to change. Please check flight status before departure.</li>
                        <li>Refunds and cancellations as per airline policy.</li>
                        <li>{{ $isDomestic ? 'Valid photo ID required for domestic travel.' : 'Valid passport and visa (if required) mandatory for international travel.' }}</li>
                        <li>Arrive at the airport at least {{ $isDomestic ? '2' : '3' }} hours before departure.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <div class="footer-logo">&#9992;</div>
            <div class="footer-text">Neflyr Airlines - Sky Routes Nepal</div>
            <div class="footer-text">Thank you for choosing Neflyr. Have a pleasant journey!</div>
            <div class="footer-contact">
                For support: support@neflyr.com | +977-XXXXXXXXX<br>
                Website: www.neflyr.com | 24/7 Customer Service
            </div>
        </div>
    </div>
</body>
</html>
