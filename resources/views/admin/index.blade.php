@extends('layouts.master')

@section('title')
  {{ config('app.name') }} - Admin Dashboard
@endsection

@section('css')
  <!-- Lightbox css -->
  <link href="{{ URL::asset('/assets/libs/magnific-popup/magnific-popup.min.css') }}" rel="stylesheet" type="text/css" />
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
      padding: 2rem 0;
    }

    .dashboard-header {
      margin-bottom: 3rem;
      text-align: center;
    }

    .dashboard-header h1 {
      font-size: 2.5rem;
      font-weight: 800;
      background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 0.5rem;
    }

    .dashboard-header p {
      color: var(--dark);
      font-size: 1.1rem;
      font-weight: 500;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 2rem;
      margin-bottom: 3rem;
    }

    .stat-card {
      background: var(--white);
      border-radius: 1.25rem;
      padding: 2rem;
      box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
      border: 1px solid #e5e7eb;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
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

    .stat-card-content {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .stat-text h3 {
      font-size: 2.5rem;
      font-weight: 800;
      color: var(--dark);
      margin: 0;
    }

    .stat-text p {
      color: var(--dark);
      font-weight: 600;
      font-size: 0.95rem;
      margin: 0.5rem 0 0;
    }

    .stat-icon {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 2.5rem;
      color: var(--white);
      background: linear-gradient(135deg, var(--primary-light) 0%, var(--accent) 100%);
      box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
    }

    .content-section {
      background: var(--white);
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
    }

    @media (max-width: 768px) {
      .stats-grid {
        grid-template-columns: 1fr;
        gap: 1.5rem;
      }

      .dashboard-header h1 {
        font-size: 1.8rem;
      }

      .stat-card {
        padding: 1.5rem;
      }

      .stat-text h3 {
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

      .table {
        font-size: 0.85rem;
      }

      .content-section {
        padding: 1.5rem;
      }
    }

    @media (max-width: 480px) {
      .dashboard-container {
        padding: 1rem 0;
      }

      .dashboard-header h1 {
        font-size: 1.4rem;
        margin-bottom: 0.5rem;
      }

      .dashboard-header p {
        font-size: 0.95rem;
      }

      .dashboard-header {
        margin-bottom: 2rem;
      }

      .stats-grid {
        gap: 1rem;
      }

      .stat-card {
        padding: 1.2rem;
      }

      .stat-card-content {
        flex-direction: column;
        text-align: center;
      }

      .stat-text h3 {
        font-size: 1.6rem;
        margin-bottom: 0.5rem;
      }

      .stat-text p {
        font-size: 0.85rem;
      }

      .stat-icon {
        width: 50px;
        height: 50px;
        font-size: 1.5rem;
        margin-top: 1rem;
      }

      .section-title {
        font-size: 1.2rem;
      }

      .table {
        font-size: 0.75rem;
      }

      .table thead th {
        padding: 0.5rem !important;
      }

      .table tbody td {
        padding: 0.5rem !important;
      }

      .content-section {
        padding: 1rem;
      }
    }
  </style>
@endsection

@section('content')
  <div class="dashboard-container">
    <div class="container-fluid px-4">
      <div class="dashboard-header">
        <h1>{{ config('app.name') }} Admin Dashboard</h1>
        <p>Welcome, {{ Auth::user()->name }}! Here's your system overview.</p>
      </div>

      <!-- Statistics Grid -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-card-content">
            <div class="stat-text">
              <p>Total Airlines</p>
              <h3>{{ $data['totalAirline'] }}</h3>
            </div>
            <div class="stat-icon">
              <i class='bx bx-globe'></i>
            </div>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-card-content">
            <div class="stat-text">
              <p>Total Planes</p>
              <h3>{{ $data['totalPlane'] }}</h3>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%);">
              <i class='bx bxs-paper-plane'></i>
            </div>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-card-content">
            <div class="stat-text">
              <p>Total Airports</p>
              <h3>{{ $data['totalAirport'] }}</h3>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);">
              <i class='bx bx-buildings'></i>
            </div>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-card-content">
            <div class="stat-text">
              <p>Total Flights</p>
              <h3>{{ $data['totalFlight'] }}</h3>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #ef4444 0%, #f87171 100%);">
              <i class='bx bxs-plane-alt'></i>
            </div>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-card-content">
            <div class="stat-text">
              <p>Total Tickets</p>
              <h3>{{ $data['totalTicket'] }}</h3>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #8b5cf6 0%, #a78bfa 100%);">
              <i class='bx bx-purchase-tag-alt'></i>
            </div>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-card-content">
            <div class="stat-text">
              <p>Total Customers</p>
              <h3>{{ $data['totalCustomer'] }}</h3>
            </div>
            <div class="stat-icon" style="background: linear-gradient(135deg, #06b6d4 0%, #22d3ee 100%);">
              <i class='bx bx-user'></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Active Airlines & Flight Status Chart --}}
  <div class="row" style="margin-top: 2rem;">
    <div class="col-xl-6">
      <div class="content-section">
        <h3 class="section-title">Active Airlines</h3>
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead>
              <tr style="border-bottom: 2px solid var(--primary);">
                <th style="color: var(--primary); font-weight: 700;">#</th>
                <th style="color: var(--primary); font-weight: 700;">Airline Name</th>
                <th style="color: var(--primary); font-weight: 700;">Code</th>
                <th style="color: var(--primary); font-weight: 700;">Flights</th>
                <th style="color: var(--primary); font-weight: 700;">Planes</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($data['activeAirlines'] as $airline)
                <tr style="border-bottom: 1px solid #e5e7eb; transition: all 0.3s ease;">
                  <td style="padding: 1rem; color: var(--dark); font-weight: 600;">{{ $loop->iteration }}</td>
                  <td style="padding: 1rem; color: var(--primary); font-weight: 700;">{{ ucfirst($airline->name) }}</td>
                  <td style="padding: 1rem; color: var(--dark); font-weight: 600;">{{ strtoupper($airline->code) }}</td>
                  <td style="padding: 1rem;">
                    <span style="background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%); color: white; padding: 0.4rem 0.8rem; border-radius: 0.5rem; font-weight: 600; display: inline-block;">
                      {{ $airline->flights_count }}
                    </span>
                  </td>
                  <td style="padding: 1rem;">
                    <span style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%); color: white; padding: 0.4rem 0.8rem; border-radius: 0.5rem; font-weight: 600; display: inline-block;">
                      {{ $airline->planes_count }}
                    </span>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center" style="padding: 2rem; color: #999;">No active airlines found</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-xl-6">
      <div class="content-section">
        <h3 class="section-title">Flight Status Overview</h3>
        <div style="text-align: center; padding: 1.5rem 0;">
          @forelse ($data['flightStatusChart'] as $flight)
            <div style="display: inline-block; margin: 0 1.5rem;">
              <div style="font-size: 2.5rem; font-weight: 800; color: var(--primary);">
                {{ $flight['total'] }}
              </div>
              <p style="color: var(--dark); font-weight: 600; margin: 0.5rem 0 0 0;">
                {{ $flight['status'] ? 'Take Off' : 'Landing' }}
              </p>
            </div>
          @empty
            <p style="color: #999; margin: 2rem 0;">No flight data available</p>
          @endforelse
        </div>
        <canvas id="flightStatusChart" height="200" style="margin-top: 1rem;"></canvas>
      </div>
    </div>
  </div>

  {{-- Latest Flights Table --}}
  <div class="row" style="margin-top: 2rem;">
    <div class="col-lg-12">
      <div class="content-section">
        <h3 class="section-title">Latest Flights</h3>
        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead>
              <tr style="border-bottom: 2px solid var(--primary);">
                <th style="color: var(--primary); font-weight: 700;">#</th>
                <th style="color: var(--primary); font-weight: 700;">Flight Number</th>
                <th style="color: var(--primary); font-weight: 700;">Airline</th>
                <th style="color: var(--primary); font-weight: 700;">From</th>
                <th style="color: var(--primary); font-weight: 700;">To</th>
                <th style="color: var(--primary); font-weight: 700;">Departure</th>
                <th style="color: var(--primary); font-weight: 700;">Arrival</th>
                <th style="color: var(--primary); font-weight: 700;">Price</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($data['lastFlights'] as $flight)
                <tr style="border-bottom: 1px solid #e5e7eb; transition: all 0.3s ease;">
                  <td style="padding: 1rem; color: var(--dark); font-weight: 600;">#{{ $loop->iteration }}</td>
                  <td style="padding: 1rem; color: var(--primary); font-weight: 700;">{{ $flight->flight_number }}</td>
                  <td style="padding: 1rem; color: var(--dark); font-weight: 600;">{{ $flight->airline->name }}</td>
                  <td style="padding: 1rem;">
                    <span style="background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%); color: white; padding: 0.4rem 0.8rem; border-radius: 0.5rem; font-size: 0.9rem; font-weight: 600;">
                      {{ $flight->origin->name }}
                    </span>
                  </td>
                  <td style="padding: 1rem;">
                    <span style="background: linear-gradient(135deg, #10b981 0%, #34d399 100%); color: white; padding: 0.4rem 0.8rem; border-radius: 0.5rem; font-size: 0.9rem; font-weight: 600;">
                      {{ $flight->destination->name }}
                    </span>
                  </td>
                  <td style="padding: 1rem; color: var(--dark); font-size: 0.9rem;">{{ formatDateWithTimezone($flight->departure) }}</td>
                  <td style="padding: 1rem; color: var(--dark); font-size: 0.9rem;">{{ formatDateWithTimezone($flight->arrival) }}</td>
                  <td style="padding: 1rem; color: var(--primary); font-weight: 700; font-size: 1.1rem;">{{ formatPrice($flight->price) }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" class="text-center" style="padding: 2rem; color: #999;">No flights available</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <!-- end row -->
@endsection
@section('script')
  <!-- Chart JS -->
  <script src="{{ URL::asset('/assets/libs/chart-js/chart-js.min.js') }}"></script>
  <!-- Magnific Popup-->
  <script src="{{ URL::asset('/assets/libs/magnific-popup/magnific-popup.min.js') }}"></script>

  {{-- 
  @if ($data['expenseChart'])
    {!! $data['expenseChart']->renderJs() !!}
  @endif --}}

  <script>
    // light box init
    $(".productImageLightBox").magnificPopup({
      type: "image",
      closeOnContentClick: !0,
      closeBtnInside: !1,
      fixedContentPos: !0,
      mainClass: "mfp-no-margins mfp-with-zoom",
      image: {
        verticalFit: !0
      },
      zoom: {
        enabled: !0,
        duration: 300
      }
    });

    // order status chart
    let flightStatusChart = @json($data['flightStatusChart']);
    let flightStatusLabel = [];
    let flightStatusData = [];
    let flightStatusColor = [];

    flightStatusChart.forEach(item => {
      flightStatusLabel.push(item.label);
      flightStatusData.push(item.total);
      flightStatusColor.push(item.color);
    });

    ! function(l) {
      "use strict";

      function r() {}

      r.prototype.respChart = function(r, o, e, a) {
        Chart.defaults.global.defaultFontColor = "#8791af",
          Chart.defaults.scale.gridLines.color = "rgba(166, 176, 207, 0.1)";
        var t = r.get(0).getContext("2d"),
          n = l(r).parent();

        function i() {
          r.attr("width", l(n).width());

          switch (o) {
            case "Line":
              new Chart(t, {
                type: "line",
                data: e,
                options: a
              });
              break;

            case "Doughnut":
              new Chart(t, {
                type: "doughnut",
                data: e,
                options: a
              });
              break;

            case "Pie":
              new Chart(t, {
                type: "pie",
                data: e,
                options: a
              });
              break;

            case "Bar":
              new Chart(t, {
                type: "bar",
                data: e,
                options: a
              });
              break;
          }
        }

        l(window).resize(i), i();
      }, r.prototype.init = function() {
        // order payment chart
        this.respChart(l("#flightStatusChart"), "Doughnut", {
        //   labels: ["Take Off", "Landing", "Canceled"],
          labels: ["Take Off", "Landing"],
          datasets: [{
            data: flightStatusData,
            backgroundColor: flightStatusColor,
            hoverBackgroundColor: flightStatusColor,
            hoverBorderColor: "#fff"
          }]
        });
      }, l.ChartJs = new r(), l.ChartJs.Constructor = r;
    }(window.jQuery),
    function() {
      "use strict";

      window.jQuery.ChartJs.init();
    }();
  </script>
@endsection
