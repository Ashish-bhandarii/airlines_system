<!-- ========== Left Sidebar Start ========== -->
<div class="vertical-menu" style="display: block !important; opacity: 1 !important;">
  <div data-simplebar class="h-100">
    <!-- Sidebar Header with Logo and Toggle -->
    <div class="sidebar-header">
      <div class="sidebar-brand-wrapper">
        <!-- Three-line Toggle Button -->
        <button type="button" class="btn-sidebar-toggle" id="vertical-menu-btn-sidebar">
          <i class="fa fa-fw fa-bars"></i>
        </button>

        <!-- Brand Logo -->
        @auth
          @if (Auth::user()->is_admin)
            <a href="{{ route('admin.root') }}" class="sidebar-brand">
          @else
            <a href="{{ route('root') }}" class="sidebar-brand">
          @endif
        @else
          <a href="{{ url('/') }}" class="sidebar-brand">
        @endauth
          <i class="fas fa-plane-departure"></i>
          <span>{{ config('app.name') }}</span>
        </a>
      </div>
      
      <p class="brand-tagline">Sky Routes Nepal</p>
    </div>

    <!-- User Profile Section with Dropdown -->
    <div class="sidebar-user-section">
      <div class="user-card dropdown" id="user-profile-dropdown">
        <img class="user-avatar" src="{{ getAvatar(auth()->user()) }}" alt="User Avatar">
        <div class="user-info">
          <p class="user-name">{{ ucfirst(Auth::user()->name) }}</p>
          <p class="user-email">{{ Auth::user()->email }}</p>
        </div>
        <i class="bx bx-chevron-down dropdown-icon"></i>
        
        <!-- Dropdown Menu -->
        <div class="user-dropdown-menu">
          <a href="{{ route('profile') }}" class="dropdown-menu-item">
            <i class="bx bx-user"></i>
            <span>@lang('translation.Profile')</span>
          </a>
          <a href="javascript:void();" onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();" class="dropdown-menu-item logout-item">
            <i class="bx bx-power-off"></i>
            <span>@lang('translation.Logout')</span>
          </a>
          <form id="logout-form-sidebar" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
          </form>
        </div>
      </div>
    </div>

    <!--- Sidemenu -->
    <div id="sidebar-menu">
      <!-- Left Menu Start -->
      <ul class="metismenu list-unstyled" id="side-menu">

        @admin
          <li class="sidebar-section">
            <span class="section-title">Admin Panel</span>
          </li>
          
          <li class="{{ request()->routeIs('admin.root') ? 'mm-active' : '' }}">
            <a href="{{ route('admin.root') }}" class="waves-effect menu-item">
              <i class="bx bx-home-circle"></i>
              <span>@lang('sidebar.dashboard')</span>
            </a>
          </li>

          <li class="sidebar-section">
            <span class="section-title">Management</span>
          </li>

          <li class="{{ request()->routeIs('airlines.*') ? 'mm-active' : '' }}">
            <a href="{{ route('airlines.index') }}" class="waves-effect menu-item">
              <i class='bx bx-globe'></i>
              <span>@lang('sidebar.airlines')</span>
            </a>
          </li>

          <li class="{{ request()->routeIs('planes.*') ? 'mm-active' : '' }}">
            <a href="{{ route('planes.index') }}" class="waves-effect menu-item">
              <i class='bx bxs-paper-plane'></i>
              <span>@lang('sidebar.planes')</span>
            </a>
          </li>

          <li class="{{ request()->routeIs('airports.*') ? 'mm-active' : '' }}">
            <a href="{{ route('airports.index') }}" class="waves-effect menu-item">
              <i class='bx bx-buildings'></i>
              <span>@lang('sidebar.airports')</span>
            </a>
          </li>
          
          <li class="{{ request()->routeIs('admin.supports.*') ? 'mm-active' : '' }}">
            <a href="{{ route('admin.supports.index') }}" class="waves-effect menu-item">
              <i class='bx bx-support'></i>
              <span>Support Requests</span>
            </a>
          </li>

          <li class="{{ request()->routeIs('flights.*') ? 'mm-active' : '' }}">
            <a href="{{ route('flights.index') }}" class="waves-effect menu-item">
              <i class='bx bxs-plane-alt'></i>
              <span>@lang('sidebar.flights')</span>
            </a>
          </li>

          {{-- tickets --}}
          <li class="{{ request()->routeIs('tickets.*') ? 'mm-active' : '' }}">
            <a href="javascript: void(0);" class="has-arrow waves-effect menu-item {{ request()->routeIs('tickets.*') ? 'mm-active' : '' }}">
              <i class="bx bx-purchase-tag-alt"></i>
              <span>@lang('sidebar.tickets')</span>
            </a>
            <ul class="{{ request()->routeIs('tickets.*') ? 'sub-menu mm-collapse mm-show' : 'sub-menu' }}" aria-expanded="false">
              <li>
                <a href="{{ route('tickets.index') }}" class="submenu-item">
                  All Tickets
                  <span class="badge badge-count ticket-badge d-none" id="totalTickets"></span>
                </a>
              </li>
              <li>
                <a href="{{ route('tickets.index', ['status' => 'pending']) }}" class="submenu-item {{ request()->get('status') == 'pending' ? 'active' : '' }}">
                  Pending
                  <span class="badge badge-count ticket-badge d-none" id="pendingTickets"></span>
                </a>
              </li>
              <li>
                <a href="{{ route('tickets.index', ['status' => 'approved']) }}" class="submenu-item {{ request()->get('status') == 'approved' ? 'active' : '' }}">
                  Approved
                  <span class="badge badge-count ticket-badge d-none" id="approvedTickets"></span>
                </a>
              </li>
              <li>
                <a href="{{ route('tickets.index', ['status' => 'canceled']) }}" class="submenu-item {{ request()->get('status') == 'canceled' ? 'active' : '' }}">
                  Canceled
                  <span class="badge badge-count ticket-badge d-none" id="canceledTickets"></span>
                </a>
              </li>
            </ul>
          </li>

          <li class="{{ request()->routeIs('customers.*') ? 'mm-active' : '' }}">
            <a href="{{ route('customers.index') }}" class="waves-effect menu-item">
              <i class='bx bx-user-circle'></i>
              <span>Customers</span>
            </a>
          </li>

          {{-- Dynamic Pricing --}}
          <li class="{{ request()->routeIs('admin.pricing.*') ? 'mm-active' : '' }}">
            <a href="javascript: void(0);" class="has-arrow waves-effect menu-item {{ request()->routeIs('admin.pricing.*') ? 'mm-active' : '' }}">
              <i class="bx bx-trending-up"></i>
              <span>Dynamic Pricing</span>
            </a>
            <ul class="{{ request()->routeIs('admin.pricing.*') ? 'sub-menu mm-collapse mm-show' : 'sub-menu' }}" aria-expanded="false">
              <li>
                <a href="{{ route('admin.pricing.index') }}" class="submenu-item {{ request()->routeIs('admin.pricing.index') ? 'active' : '' }}">
                  Dashboard
                </a>
              </li>
              <li>
                <a href="{{ route('admin.pricing.rules') }}" class="submenu-item {{ request()->routeIs('admin.pricing.rules') ? 'active' : '' }}">
                  Pricing Rules
                </a>
              </li>
              <li>
                <a href="{{ route('admin.pricing.seasonal') }}" class="submenu-item {{ request()->routeIs('admin.pricing.seasonal') ? 'active' : '' }}">
                  Seasonal Pricing
                </a>
              </li>
              <li>
                <a href="{{ route('admin.pricing.settings') }}" class="submenu-item {{ request()->routeIs('admin.pricing.settings') ? 'active' : '' }}">
                  Settings
                </a>
              </li>
              <li>
                <a href="{{ route('admin.pricing.flight') }}" class="submenu-item {{ request()->routeIs('admin.pricing.flight') ? 'active' : '' }}">
                  Flight Pricing
                </a>
              </li>
              <li>
                <a href="{{ route('admin.pricing.simulate') }}" class="submenu-item {{ request()->routeIs('admin.pricing.simulate') ? 'active' : '' }}">
                  Simulator
                </a>
              </li>
            </ul>
          </li>

          {{-- Refunds Management --}}
          <li class="{{ request()->routeIs('admin.refunds.*') ? 'mm-active' : '' }}">
            <a href="javascript: void(0);" class="has-arrow waves-effect menu-item {{ request()->routeIs('admin.refunds.*') ? 'mm-active' : '' }}">
              <i class="bx bx-refresh"></i>
              <span>Refunds</span>
            </a>
            <ul class="{{ request()->routeIs('admin.refunds.*') ? 'sub-menu mm-collapse mm-show' : 'sub-menu' }}" aria-expanded="false">
              <li>
                <a href="{{ route('admin.refunds.index') }}" class="submenu-item {{ request()->routeIs('admin.refunds.index') ? 'active' : '' }}">
                  Dashboard
                </a>
              </li>
              <li>
                <a href="{{ route('admin.refunds.policies') }}" class="submenu-item {{ request()->routeIs('admin.refunds.policies') ? 'active' : '' }}">
                  Refund Policies
                </a>
              </li>
              <li>
                <a href="{{ route('admin.refunds.list') }}" class="submenu-item {{ request()->routeIs('admin.refunds.list') ? 'active' : '' }}">
                  All Refunds
                </a>
              </li>
              <li>
                <a href="{{ route('admin.refunds.list', ['status' => 'pending']) }}" class="submenu-item">
                  Pending Refunds
                </a>
              </li>
            </ul>
          </li>

            <!-- Admins do not need the front-facing support form link; they should use Support Requests -->
        @else
          {{-- USER ROUTES  --}}
          <li class="sidebar-section">
            <span class="section-title">Dashboard</span>
          </li>

          <li class="{{ request()->routeIs('root') ? 'mm-active' : '' }}">
            <a href="{{ route('root') }}" class="waves-effect menu-item">
              <i class="bx bx-home-circle"></i>
              <span>Dashboard</span>
            </a>
          </li>

          <li class="sidebar-section">
            <span class="section-title">Bookings</span>
          </li>

          <li class="{{ request()->routeIs('tickets.flights') ? 'mm-active' : '' }}">
            <a href="{{ route('tickets.flights') }}" class="waves-effect menu-item">
              <i class="bx bx-search-alt"></i>
              <span>@lang('sidebar.book_ticket')</span>
            </a>
          </li>

          <li class="{{ request()->routeIs('tickets.userTickets') ? 'mm-active' : '' }}">
            <a href="{{ route('tickets.userTickets') }}" class="waves-effect menu-item">
              <i class="bx bx-purchase-tag-alt"></i>
              <span>@lang('sidebar.my_tickets')</span>
            </a>
          </li>

          <li class="{{ request()->routeIs('support.create') ? 'mm-active' : '' }}">
            <a href="{{ route('support.create') }}" class="waves-effect menu-item">
              <i class='bx bx-support'></i>
              <span>Customer Support</span>
            </a>
          </li>
        @endadmin

      </ul>
    </div>
  </div>
</div>
<!-- Left Sidebar End -->

@push('scripts')
  <script>
    $(document).ready(function() {
      getOrderStatusCount()

      // Toggle sidebar with button inside sidebar
      $('#vertical-menu-btn-sidebar').click(function(e) {
        e.preventDefault();
        $('body').toggleClass('sidebar-enable');
        if ($(window).width() >= 992) {
          $('body').toggleClass('vertical-collpsed');
        } else {
          $('body').removeClass('vertical-collpsed');
        }
      });

      // User profile dropdown toggle
      $('#user-profile-dropdown').click(function(e) {
        e.stopPropagation();
        $(this).toggleClass('show');
      });

      // Close dropdown when clicking outside
      $(document).click(function() {
        $('#user-profile-dropdown').removeClass('show');
      });

      // Prevent dropdown from closing when clicking inside it
      $('#user-profile-dropdown .user-dropdown-menu').click(function(e) {
        e.stopPropagation();
      });
    });

    const getOrderStatusCount = () => {
      $.ajax({
        url: "{{ route('ticketStatusCount') }}",
        type: "GET",
        dataType: "json",
        success: function(data) {
          // remove d-none class from the badge
          $('.ticket-badge').removeClass('d-none');

          $("#totalTickets").html(data.totalTickets);
          $("#pendingTickets").html(data.pendingTickets);
          $("#approvedTickets").html(data.approvedTickets);
          $("#canceledTickets").html(data.canceledTickets);
        }
      });
    }

  </script>
@endpush
