@extends('layouts.master')

@section('title')
  {{ config('app.name') }} - User Dashboard
@endsection

@section('css')
  <style>
    :root {
      --primary: #2563eb;
      --primary-light: #3b82f6;
      --accent: #f59e0b;
      --dark: #1f2937;
      --light: #f9fafb;
      --success: #10b981;
      --danger: #ef4444;
      --warning: #f59e0b;
    }

    .dashboard-container {
      background: linear-gradient(135deg, var(--light) 0%, #f0f9ff 100%);
      min-height: 100vh;
      padding: 2rem 1rem;
    }

    .dashboard-header {
      margin-bottom: 3rem;
    }

    .welcome-card {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
      border-radius: 1.5rem;
      padding: 2.5rem;
      color: white;
      box-shadow: 0 8px 32px rgba(37, 99, 235, 0.2);
      margin-bottom: 2rem;
      position: relative;
      overflow: hidden;
    }

    .welcome-card::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -10%;
      width: 400px;
      height: 400px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
    }

    .welcome-card::after {
      content: '';
      position: absolute;
      bottom: -30%;
      left: -5%;
      width: 300px;
      height: 300px;
      background: rgba(255, 255, 255, 0.08);
      border-radius: 50%;
    }

    .welcome-content {
      position: relative;
      z-index: 1;
    }

    .welcome-content h1 {
      font-size: 2.5rem;
      font-weight: 800;
      margin-bottom: 0.5rem;
    }

    .welcome-content p {
      font-size: 1.1rem;
      opacity: 0.9;
      margin-bottom: 1.5rem;
    }

    .quick-actions {
      display: flex;
      gap: 1rem;
      flex-wrap: wrap;
    }

    .quick-action-btn {
      background: rgba(255, 255, 255, 0.2);
      color: white;
      padding: 0.8rem 1.5rem;
      border-radius: 0.75rem;
      border: 2px solid rgba(255, 255, 255, 0.3);
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
    }

    .quick-action-btn:hover {
      background: rgba(255, 255, 255, 0.3);
      border-color: rgba(255, 255, 255, 0.5);
      color: white;
      transform: translateY(-2px);
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 2rem;
      margin-bottom: 3rem;
    }

    .stat-card {
      background: white;
      border-radius: 1.25rem;
      padding: 2rem;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
      border: 1px solid #e5e7eb;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
      text-align: center;
    }

    .stat-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--primary) 0%, var(--accent) 100%);
    }

    .stat-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 32px rgba(37, 99, 235, 0.2);
    }

    .stat-card.completed::before {
      background: linear-gradient(90deg, var(--success) 0%, #34d399 100%);
    }

    .stat-card.upcoming::before {
      background: linear-gradient(90deg, var(--accent) 0%, #fbbf24 100%);
    }

    .stat-card.cancelled::before {
      background: linear-gradient(90deg, var(--danger) 0%, #f87171 100%);
    }

    .stat-icon {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2.5rem;
      color: white;
      background: linear-gradient(135deg, var(--primary-light) 0%, var(--accent) 100%);
      box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
      margin: 0 auto 1rem;
    }

    .stat-card.completed .stat-icon {
      background: linear-gradient(135deg, var(--success) 0%, #34d399 100%);
    }

    .stat-card.upcoming .stat-icon {
      background: linear-gradient(135deg, var(--accent) 0%, #fbbf24 100%);
    }

    .stat-card.cancelled .stat-icon {
      background: linear-gradient(135deg, var(--danger) 0%, #f87171 100%);
    }

    .stat-number {
      font-size: 2.5rem;
      font-weight: 800;
      color: var(--dark);
    }

    .stat-label {
      color: var(--dark);
      font-weight: 600;
      margin-top: 0.5rem;
    }

    .content-section {
      background: white;
      border-radius: 1.25rem;
      padding: 2rem;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
      margin-bottom: 2rem;
    }

    .section-title {
      font-size: 1.75rem;
      font-weight: 700;
      color: var(--dark);
      margin-bottom: 1.5rem;
      border-bottom: 2px solid var(--primary);
      padding-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 1rem;
    }

    .section-title i {
      color: var(--primary);
      font-size: 1.75rem;
    }

    .flight-card {
      background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);
      border-radius: 1rem;
      padding: 1.5rem;
      border-left: 4px solid var(--primary);
      margin-bottom: 1.5rem;
      transition: all 0.3s ease;
    }

    .flight-card:hover {
      transform: translateX(5px);
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    .flight-route {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 1rem;
    }

    .airport {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 0.5rem;
    }

    .airport-code {
      font-size: 1.5rem;
      font-weight: 800;
      color: var(--primary);
    }

    .airport-name {
      font-size: 0.9rem;
      color: var(--dark);
      font-weight: 500;
    }

    .flight-arrow {
      color: var(--accent);
      font-size: 2rem;
      margin: 0 1rem;
    }

    .flight-details {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
      gap: 1rem;
      padding-top: 1rem;
      border-top: 1px solid #e5e7eb;
    }

    .detail-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .detail-label {
      color: var(--dark);
      font-size: 0.85rem;
      font-weight: 600;
    }

    .detail-value {
      color: var(--primary);
      font-weight: 700;
    }

    .empty-state {
      text-align: center;
      padding: 3rem 1rem;
      color: var(--dark);
    }

    .empty-state-icon {
      font-size: 3rem;
      color: #d1d5db;
      margin-bottom: 1rem;
    }

    .empty-state-text {
      font-size: 1.1rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
    }

    .empty-state-subtext {
      color: #999;
      margin-bottom: 2rem;
    }

    .cta-button {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
      color: white;
      padding: 0.8rem 2rem;
      border-radius: 0.75rem;
      text-decoration: none;
      font-weight: 600;
      transition: all 0.3s ease;
      display: inline-block;
    }

    .cta-button:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 16px rgba(37, 99, 235, 0.3);
      color: white;
    }

    .badge-status {
      display: inline-block;
      padding: 0.4rem 0.8rem;
      border-radius: 0.5rem;
      font-size: 0.85rem;
      font-weight: 600;
      color: white;
    }

    .badge-completed {
      background: linear-gradient(135deg, var(--success) 0%, #34d399 100%);
    }

    .badge-cancelled {
      background: linear-gradient(135deg, var(--danger) 0%, #f87171 100%);
    }

    .badge-pending {
      background: linear-gradient(135deg, var(--warning) 0%, #fbbf24 100%);
    }

    .table-responsive {
      border-radius: 0.75rem;
      overflow: hidden;
    }

    .table {
      margin-bottom: 0;
    }

    .table thead th {
      background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
      color: white;
      font-weight: 700;
      border: none;
      padding: 1rem;
    }

    .table tbody tr {
      border-bottom: 1px solid #e5e7eb;
      transition: all 0.3s ease;
    }

    .table tbody tr:hover {
      background: #f9fafb;
    }

    .table tbody td {
      padding: 1rem;
      color: var(--dark);
    }

    @media (max-width: 768px) {
      .welcome-card {
        padding: 1.5rem;
      }

      .welcome-content h1 {
        font-size: 1.8rem;
      }

      .quick-actions {
        gap: 0.5rem;
      }

      .quick-action-btn {
        padding: 0.6rem 1rem;
        font-size: 0.9rem;
      }

      .stats-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
      }

      .stat-card {
        padding: 1.5rem;
      }

      .stat-number {
        font-size: 2rem;
      }

      .stat-icon {
        width: 60px;
        height: 60px;
        font-size: 1.75rem;
      }

      .section-title {
        font-size: 1.4rem;
      }

      .content-section {
        padding: 1.5rem;
      }

      .flight-card {
        padding: 1rem;
      }

      .flight-details {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 480px) {
      .dashboard-container {
        padding: 1rem;
      }

      .welcome-card {
        padding: 1.2rem;
        margin-bottom: 1.5rem;
      }

      .welcome-content h1 {
        font-size: 1.4rem;
        margin-bottom: 0.5rem;
      }

      .welcome-content p {
        font-size: 0.95rem;
      }

      .quick-actions {
        flex-direction: column;
      }

      .quick-action-btn {
        width: 100%;
        justify-content: center;
      }

      .stats-grid {
        gap: 1rem;
      }

      .stat-number {
        font-size: 1.6rem;
      }

      .stat-icon {
        width: 50px;
        height: 50px;
        font-size: 1.5rem;
      }

      .section-title {
        font-size: 1.2rem;
        gap: 0.5rem;
      }

      .section-title i {
        font-size: 1.4rem;
      }

      .content-section {
        padding: 1rem;
      }

      .flight-card {
        padding: 0.8rem;
      }

      .flight-route {
        margin-bottom: 0.8rem;
      }

      .airport-code {
        font-size: 1.2rem;
      }

      .airport-name {
        font-size: 0.8rem;
      }

      .flight-arrow {
        font-size: 1.5rem;
        margin: 0 0.5rem;
      }

      .table {
        font-size: 0.85rem;
      }

      .table thead th,
      .table tbody td {
        padding: 0.6rem !important;
      }
    }
  </style>
@endsection

@section('content')
  <div class="dashboard-container">
    <div class="container-fluid px-4">
      <!-- Welcome Card -->
      <div class="welcome-card">
        <div class="welcome-content">
          @php
            $greetings = [
              'Ready for your next adventure',
              'Your journey begins here',
              'Sky\'s the limit',
              'Let\'s explore the skies',
              'Adventure awaits',
              'Time to soar high',
              'Discover new horizons',
              'Your gateway to the world',
            ];
            $greeting = $greetings[array_rand($greetings)];
            
            $hasUpcoming = ($data['upcomingTickets'] ?? 0) > 0;
            $hasCompleted = ($data['completedTickets'] ?? 0) > 0;
          @endphp
          
          <h1>
            @if($hasUpcoming)
              {{ $greeting }}, {{ Auth::user()->name }}!
            @elseif($hasCompleted)
              ⭐ Welcome back, {{ Auth::user()->name }}!
            @else
              ✈️ Start your journey, {{ Auth::user()->name }}!
            @endif
          </h1>
          
          <p>
            @if($hasUpcoming)
              You have <strong>{{ $data['upcomingTickets'] }}</strong> upcoming {{ Str::plural('flight', $data['upcomingTickets']) }}. Safe travels!
            @elseif($hasCompleted)
              You've completed <strong>{{ $data['completedTickets'] }}</strong> {{ Str::plural('flight', $data['completedTickets']) }}. Where to next?
            @else
              Explore Nepal's breathtaking destinations and beyond. Your adventure starts now!
            @endif
          </p>
          
          <div class="quick-actions">
            @if(!$hasUpcoming)
              <a href="{{ route('tickets.flights') }}" class="quick-action-btn" style="background: rgba(245, 158, 11, 0.2); border: 2px solid rgba(245, 158, 11, 0.5);">
                <i class="bx bx-search-alt"></i>
                <span>Explore Flights</span>
              </a>
            @else
              <a href="{{ route('tickets.flights') }}" class="quick-action-btn">
                <i class="bx bx-search-alt"></i>
                <span>Find More Flights</span>
              </a>
            @endif
            
            <a href="{{ route('tickets.userTickets') }}" class="quick-action-btn">
              <i class="bx bx-trip"></i>
              <span>My Trips</span>
            </a>
            
            <a href="{{ route('profile') }}" class="quick-action-btn">
              <i class="bx bx-user-circle"></i>
              <span>Profile</span>
            </a>
          </div>
          
          @if($hasUpcoming)
            <div style="margin-top: 1.5rem; padding: 1rem; background: rgba(255, 255, 255, 0.15); border-radius: 0.75rem; border-left: 4px solid rgba(245, 158, 11, 0.8);">
              <div style="display: flex; align-items: center; gap: 0.5rem;">
                <i class="bx bx-info-circle" style="font-size: 1.2rem;"></i>
                <span style="font-size: 0.95rem; opacity: 0.95;">
                  <strong>Pro Tip:</strong> Check in online 24 hours before your flight to save time at the airport!
                </span>
              </div>
            </div>
          @endif
        </div>
      </div>

      <!-- Statistics Grid -->
      <div class="stats-grid">
        <div class="stat-card completed">
          <div class="stat-icon">
            <i class="bx bx-check-circle"></i>
          </div>
          <div class="stat-number">{{ $data['completedTickets'] ?? 0 }}</div>
          <div class="stat-label">Completed Flights</div>
        </div>

        <div class="stat-card upcoming">
          <div class="stat-icon">
            <i class="bx bxs-plane-alt"></i>
          </div>
          <div class="stat-number">{{ $data['upcomingTickets'] ?? 0 }}</div>
          <div class="stat-label">Upcoming Flights</div>
        </div>

        <div class="stat-card cancelled">
          <div class="stat-icon">
            <i class="bx bx-x-circle"></i>
          </div>
          <div class="stat-number">{{ $data['cancelledTickets'] ?? 0 }}</div>
          <div class="stat-label">Cancelled Flights</div>
        </div>

        <div class="stat-card">
          <div class="stat-icon">
            <i class="bx bx-wallet"></i>
          </div>
          <div class="stat-number">{{ $data['totalSpent'] ?? 'Rs 0' }}</div>
          <div class="stat-label">Total Spent</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Upcoming Flights Section -->
  <div class="container-fluid px-4" style="margin-top: 2rem; margin-bottom: 2rem;">
    <div class="content-section">
      <h3 class="section-title">
        <i class="bx bxs-plane-alt"></i>
        Upcoming Flights
      </h3>

      @if (count($data['upcomingFlights'] ?? []) > 0)
        @foreach ($data['upcomingFlights'] as $ticket)
          <div class="flight-card">
            <div class="flight-route">
              <div class="airport">
                <div class="airport-code">{{ $ticket->flight->origin->code }}</div>
                <div class="airport-name">{{ $ticket->flight->origin->name }}</div>
              </div>
              <div class="flight-arrow">→</div>
              <div class="airport">
                <div class="airport-code">{{ $ticket->flight->destination->code }}</div>
                <div class="airport-name">{{ $ticket->flight->destination->name }}</div>
              </div>
            </div>

            <div class="flight-details">
              <div class="detail-item">
                <span class="detail-label">Flight Number</span>
                <span class="detail-value">{{ $ticket->flight->flight_number }}</span>
              </div>
              <div class="detail-item">
                <span class="detail-label">Airline</span>
                <span class="detail-value">{{ $ticket->flight->airline->name }}</span>
              </div>
              <div class="detail-item">
                <span class="detail-label">Departure</span>
                <span class="detail-value">{{ formatDateWithTimezone($ticket->flight->departure) }}</span>
              </div>
              <div class="detail-item">
                <span class="detail-label">Price Paid</span>
                <span class="detail-value">{{ formatPrice($ticket->flight->price) }}</span>
              </div>
              @php
                $departureTime = $ticket->flight->departure_time ?? $ticket->flight->departure;
                $hoursUntilDeparture = now()->diffInHours($departureTime, false);
                $minHours = config('app.cancellation_hours_before_departure', 24);
                $canCancel = $hoursUntilDeparture >= $minHours && $ticket->status !== 'cancelled';
              @endphp
              <div class="detail-item">
                <span class="detail-label">Cancellation</span>
                @if($ticket->status === 'cancelled')
                  <span class="badge bg-secondary">Already Cancelled</span>
                @elseif($hoursUntilDeparture < 0)
                  <span class="badge bg-secondary">Flight Departed</span>
                @elseif($canCancel)
                  <span class="badge bg-success">Available until {{ $departureTime->subHours($minHours)->format('M d, H:i') }}</span>
                @else
                  <span class="badge bg-warning">Deadline Passed</span>
                @endif
              </div>
            </div>
          </div>
        @endforeach
      @else
        <div class="empty-state">
          <div class="empty-state-icon">📭</div>
          <div class="empty-state-text">No upcoming flights</div>
          <div class="empty-state-subtext">Start your next adventure by booking a flight!</div>
          <a href="{{ route('tickets.flights') }}" class="cta-button">
            <i class="bx bx-search"></i> Search Flights
          </a>
        </div>
      @endif
    </div>
  </div>

  <!-- Recent Bookings Section -->
  <div class="container-fluid px-4" style="margin-bottom: 2rem;">
    <div class="content-section">
      <h3 class="section-title">
        <i class="bx bx-history"></i>
        Recent Bookings
      </h3>

      @if (count($data['recentTickets'] ?? []) > 0)
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead>
              <tr>
                <th>Booking ID</th>
                <th>Flight</th>
                <th>Route</th>
                <th>Departure</th>
                <th>Status</th>
                <th>Price</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($data['recentTickets'] as $ticket)
                <tr>
                  <td>
                    <span style="color: var(--primary); font-weight: 700;">{{ $ticket->id }}</span>
                  </td>
                  <td>{{ $ticket->flight->flight_number }}</td>
                  <td>
                    <span>{{ $ticket->flight->origin->code }}</span>
                    <span style="margin: 0 0.5rem;">→</span>
                    <span>{{ $ticket->flight->destination->code }}</span>
                  </td>
                  <td>{{ formatDateWithTimezone($ticket->flight->departure) }}</td>
                  <td>
                    <span class="badge-status badge-{{ $ticket->status == 'approved' ? 'completed' : ($ticket->status == 'pending' ? 'pending' : 'cancelled') }}">
                      {{ ucfirst($ticket->status) }}
                    </span>
                  </td>
                  <td style="color: var(--primary); font-weight: 700;">{{ formatPrice($ticket->flight->price) }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <div class="empty-state">
          <div class="empty-state-icon">🎫</div>
          <div class="empty-state-text">No bookings yet</div>
          <div class="empty-state-subtext">Create your first booking today!</div>
          <a href="{{ route('tickets.flights') }}" class="cta-button">
            <i class="bx bx-plus"></i> Book a Flight
          </a>
        </div>
      @endif
    </div>
  </div>
@endsection

@section('script')
  <script>
    // Add any interactive features here
  </script>
@endsection
