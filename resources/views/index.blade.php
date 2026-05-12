<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="{{ asset('frontend/style.css') }}" />
  <title>{{ config('app.name') }} - Book Flights in Nepal</title>
</head>

<body>
  <!-- Floating Particles Background -->
  <div class="particles" id="particles"></div>
  
  <!-- Navbar -->
  <nav class="navbar-landing" id="navbar">
    <div class="nav-container">
      @auth
        @if (Auth::user()->is_admin)
          <a href="{{ route('admin.root') }}" class="brand-name">
        @else
          <a href="{{ route('root') }}" class="brand-name">
        @endif
      @else
        <a href="{{ url('/') }}" class="brand-name">
      @endauth
        <div class="logo-icon">
          <i class="fas fa-plane-departure"></i>
        </div>
        <div class="brand-text">
          <h1 class="app-title">{{ config('app.name') }}</h1>
          <span class="tagline">Sky Routes Nepal</span>
        </div>
      </a>
      
      <div class="nav-actions">
        @auth
          @if (Auth::user()->is_admin)
            <a href="{{ route('admin.root') }}" class="nav-link">
              <i class="fas fa-gauge"></i> Dashboard
            </a>
          @else
            <a href="{{ route('tickets.flights') }}" class="nav-link nav-book">
              <i class="fas fa-plane"></i> Book Flight
            </a>
            <a href="{{ route('tickets.userTickets') }}" class="nav-link">
              <i class="fas fa-ticket"></i> My Bookings
            </a>
          @endif
          <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
          </form>
          <a href="javascript:void();" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="nav-link logout-link">
            <i class="fas fa-sign-out-alt"></i>
          </a>
        @else
          <a href="{{ route('login') }}" class="nav-link">Login</a>
          @if (Route::has('register'))
            <a href="{{ route('register') }}" class="nav-link nav-register">
              <i class="fas fa-rocket"></i> Get Started
            </a>
          @endif
        @endauth
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero-section">
    <video muted autoplay loop playsinline class="hero-video" src="{{ asset('frontend/assets/video.mp4') }}"></video>
    <div class="hero-overlay"></div>
    
    <!-- Animated Clouds -->
    <div class="clouds">
      <div class="cloud cloud-1"></div>
      <div class="cloud cloud-2"></div>
      <div class="cloud cloud-3"></div>
    </div>
    
    <!-- Flying Plane Animation -->
    <div class="flying-plane">
      <i class="fas fa-plane"></i>
    </div>
    
    <div class="hero-content">
      <div class="hero-badge">
        <i class="fas fa-mountain-sun"></i>
        <span>Nepal's Premier Airline Booking</span>
      </div>
      
      <h1 class="hero-title">
        <span class="title-line">Adventure Awaits</span>
        <span class="title-line gradient-text">Above the Clouds</span>
      </h1>
      
      <p class="hero-subtitle">
        Discover breathtaking Himalayan destinations. Book your flight to Kathmandu, Pokhara, 
        Lukla, and beyond with just a few clicks.
      </p>
      
      <!-- Stats -->
      <div class="hero-stats">
        <div class="stat-item">
          <span class="stat-number" data-count="50">0</span>
          <span class="stat-plus">+</span>
          <span class="stat-label">Destinations</span>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
          <span class="stat-number" data-count="10000">0</span>
          <span class="stat-plus">+</span>
          <span class="stat-label">Happy Travelers</span>
        </div>
        <div class="stat-divider"></div>
        <div class="stat-item">
          <span class="stat-number" data-count="99">0</span>
          <span class="stat-plus">%</span>
          <span class="stat-label">Satisfaction</span>
        </div>
      </div>
      
      <div class="hero-ctas">
        @auth
          @if (Auth::user()->is_admin)
            <a href="{{ route('admin.root') }}" class="cta-primary pulse-btn">
              <span>Admin Dashboard</span>
              <i class="fas fa-arrow-right"></i>
            </a>
          @else
            <a href="{{ route('tickets.flights') }}" class="cta-primary pulse-btn">
              <span>Book Your Flight</span>
              <i class="fas fa-arrow-right"></i>
            </a>
          @endif
        @else
          <a href="{{ route('tickets.flights') }}" class="cta-primary pulse-btn">
            <span>Book Your Flight</span>
            <i class="fas fa-arrow-right"></i>
          </a>
          <a href="{{ route('register') }}" class="cta-secondary">
            <i class="fas fa-user-plus"></i>
            <span>Create Account</span>
          </a>
        @endauth
      </div>
      
      <!-- Trust Badges -->
      <div class="trust-badges">
        <div class="trust-item">
          <i class="fas fa-shield-halved"></i>
          <span>Secure Payment</span>
        </div>
        <div class="trust-item">
          <i class="fas fa-headset"></i>
          <span>24/7 Support</span>
        </div>
        <div class="trust-item">
          <i class="fas fa-rotate-left"></i>
          <span>Easy Refunds</span>
        </div>
      </div>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="scroll-indicator">
      <div class="mouse">
        <div class="wheel"></div>
      </div>
      <span>Scroll to explore</span>
    </div>
  </section>

  <!-- Features Section -->
  <section class="features-section" id="features">
    <div class="section-container">
      <div class="section-header">
        <span class="section-badge">Why Choose Us</span>
        <h2 class="section-title">The Smart Way to <span class="gradient-text">Travel Nepal</span></h2>
        <p class="section-subtitle">Experience seamless booking with features designed for modern travelers</p>
      </div>
      
      <div class="features-grid">
        <div class="feature-card featured">
          <div class="feature-icon-wrapper">
            <div class="feature-icon">
              <i class="fas fa-bolt"></i>
            </div>
            <div class="feature-glow"></div>
          </div>
          <h3>Instant Booking</h3>
          <p>Book your flight in under 60 seconds. No waiting, no hassle. Just fast, reliable reservations.</p>
          <div class="feature-footer">
            <span class="feature-stat">60s</span>
            <span class="feature-stat-label">Average booking time</span>
          </div>
        </div>
        
        <div class="feature-card">
          <div class="feature-icon-wrapper">
            <div class="feature-icon">
              <i class="fas fa-route"></i>
            </div>
            <div class="feature-glow"></div>
          </div>
          <h3>All Nepal Routes</h3>
          <p>Connect to every major destination including Lukla, Jomsom, Simikot, and remote airstrips.</p>
          <div class="feature-footer">
            <span class="feature-stat">50+</span>
            <span class="feature-stat-label">Destinations</span>
          </div>
        </div>
        
        <div class="feature-card">
          <div class="feature-icon-wrapper">
            <div class="feature-icon">
              <i class="fas fa-wallet"></i>
            </div>
            <div class="feature-glow"></div>
          </div>
          <h3>Best Prices</h3>
          <p>Compare fares across airlines and get the best deals. Price match guarantee included.</p>
          <div class="feature-footer">
            <span class="feature-stat">15%</span>
            <span class="feature-stat-label">Average savings</span>
          </div>
        </div>
        
        <div class="feature-card">
          <div class="feature-icon-wrapper">
            <div class="feature-icon">
              <i class="fas fa-lock"></i>
            </div>
            <div class="feature-glow"></div>
          </div>
          <h3>Secure & Safe</h3>
          <p>Bank-level encryption protects your data. Your payment information is always secure.</p>
          <div class="feature-footer">
            <span class="feature-stat">256-bit</span>
            <span class="feature-stat-label">SSL Encryption</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Destinations Section -->
  <section class="destinations-section" id="destinations">
    <div class="section-container">
      <div class="section-header">
        <span class="section-badge">Popular Routes</span>
        <h2 class="section-title">Explore <span class="gradient-text">Breathtaking Nepal</span></h2>
        <p class="section-subtitle">From bustling cities to remote mountain airstrips</p>
      </div>
      
      <div class="destinations-showcase">
        <div class="destination-main">
          <div class="destination-card-large">
            <video muted loop playsinline class="destination-video" src="{{ asset('frontend/assets/travel-4.mp4') }}"></video>
            <div class="destination-overlay"></div>
            <div class="destination-content">
              <div class="destination-badge">Most Popular</div>
              <h3>Kathmandu</h3>
              <p>The heart of Nepal</p>
              <div class="destination-details">
                <span><i class="fas fa-clock"></i> 25 min from Pokhara</span>
                <span><i class="fas fa-plane"></i> Daily flights</span>
              </div>
              <a href="{{ route('tickets.flights') }}" class="destination-cta">
                Book Now <i class="fas fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
        
        <div class="destination-grid">
          <div class="destination-card-small">
            <video muted loop playsinline class="destination-video" src="{{ asset('frontend/assets/travel-2.mp4') }}"></video>
            <div class="destination-overlay"></div>
            <div class="destination-content">
              <span class="dest-tag">Adventure</span>
              <h4>Pokhara</h4>
              <p>Gateway to Annapurna</p>
            </div>
          </div>
          
          <div class="destination-card-small">
            <video muted loop playsinline class="destination-video" src="{{ asset('frontend/assets/travel-3.mp4') }}"></video>
            <div class="destination-overlay"></div>
            <div class="destination-content">
              <span class="dest-tag">Nature</span>
              <h4>Bharatpur</h4>
              <p>Wildlife paradise</p>
            </div>
          </div>
          
          <div class="destination-card-small highlight-card-dest">
            <div class="more-destinations">
              <div class="more-icon">
                <i class="fas fa-compass"></i>
              </div>
              <h4>50+ More</h4>
              <p>Destinations await</p>
              <a href="{{ route('tickets.flights') }}" class="explore-link">
                Explore All <i class="fas fa-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- How It Works Section -->
  <section class="how-it-works" id="how-it-works">
    <div class="section-container">
      <div class="section-header">
        <span class="section-badge">Simple Process</span>
        <h2 class="section-title">Book in <span class="gradient-text">3 Easy Steps</span></h2>
        <p class="section-subtitle">From search to boarding pass in minutes</p>
      </div>
      
      <div class="steps-container">
        <div class="step-line"></div>
        
        <div class="step-card">
          <div class="step-number">1</div>
          <div class="step-icon">
            <i class="fas fa-search"></i>
          </div>
          <h3>Search Flights</h3>
          <p>Enter your destination and travel dates to find available flights</p>
        </div>
        
        <div class="step-card">
          <div class="step-number">2</div>
          <div class="step-icon">
            <i class="fas fa-check-circle"></i>
          </div>
          <h3>Select & Pay</h3>
          <p>Choose your preferred flight and complete secure payment</p>
        </div>
        
        <div class="step-card">
          <div class="step-number">3</div>
          <div class="step-icon">
            <i class="fas fa-ticket"></i>
          </div>
          <h3>Get Ticket</h3>
          <p>Receive your e-ticket instantly via email and SMS</p>
        </div>
      </div>
      
      <div class="steps-cta">
        <a href="{{ route('tickets.flights') }}" class="cta-primary large-cta">
          <span>Start Booking Now</span>
          <i class="fas fa-arrow-right"></i>
        </a>
      </div>
    </div>
  </section>

  <!-- Testimonials Section -->
  <section class="testimonials-section" id="testimonials">
    <div class="section-container">
      <div class="section-header">
        <span class="section-badge">Testimonials</span>
        <h2 class="section-title">Loved by <span class="gradient-text">Travelers</span></h2>
        <p class="section-subtitle">Join thousands of happy customers</p>
      </div>
      
      <div class="testimonials-grid">
        <div class="testimonial-card">
          <div class="testimonial-rating">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
          </div>
          <p class="testimonial-text">"Booked my Lukla flight in 2 minutes! The process was incredibly smooth. Best booking experience I've had in Nepal."</p>
          <div class="testimonial-author">
            <div class="author-avatar">
              <i class="fas fa-user"></i>
            </div>
            <div class="author-info">
              <h4>Sarah Johnson</h4>
              <span>Everest Trekker</span>
            </div>
          </div>
        </div>
        
        <div class="testimonial-card featured-testimonial">
          <div class="testimonial-rating">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
          </div>
          <p class="testimonial-text">"The price comparison feature saved me Rs 3000 on my family trip. Customer support was excellent when I needed to reschedule."</p>
          <div class="testimonial-author">
            <div class="author-avatar">
              <i class="fas fa-user"></i>
            </div>
            <div class="author-info">
              <h4>Rajesh Sharma</h4>
              <span>Frequent Flyer</span>
            </div>
          </div>
        </div>
        
        <div class="testimonial-card">
          <div class="testimonial-rating">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
          </div>
          <p class="testimonial-text">"Finally a booking site that understands Nepal routes! Found flights to Simikot that I couldn't find anywhere else."</p>
          <div class="testimonial-author">
            <div class="author-avatar">
              <i class="fas fa-user"></i>
            </div>
            <div class="author-info">
              <h4>Mike Chen</h4>
              <span>Adventure Photographer</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="final-cta-section">
    <div class="cta-bg-elements">
      <div class="cta-plane">
        <i class="fas fa-plane"></i>
      </div>
      <div class="cta-clouds"></div>
    </div>
    
    <div class="section-container">
      <div class="final-cta-content">
        <h2>Ready for Your Next Adventure?</h2>
        <p>Join thousands of travelers who book with confidence. Your journey starts here.</p>
        
        <div class="final-cta-buttons">
          @auth
            <a href="{{ route('tickets.flights') }}" class="cta-primary glow-btn">
              <i class="fas fa-plane-departure"></i>
              <span>Book Your Flight Now</span>
            </a>
          @else
            <a href="{{ route('register') }}" class="cta-primary glow-btn">
              <i class="fas fa-rocket"></i>
              <span>Create Free Account</span>
            </a>
            <a href="{{ route('login') }}" class="cta-secondary">
              <span>Already have an account? Login</span>
            </a>
          @endauth
        </div>
        
        <div class="cta-features">
          <span><i class="fas fa-check"></i> Free to join</span>
          <span><i class="fas fa-check"></i> No booking fees</span>
          <span><i class="fas fa-check"></i> Instant confirmation</span>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="main-footer">
    <div class="footer-content">
      <div class="footer-brand">
        <div class="footer-logo">
          <i class="fas fa-plane-departure"></i>
          <span>{{ config('app.name') }}</span>
        </div>
        <p>Nepal's trusted airline booking platform. Connecting you to the Himalayas and beyond.</p>
        <div class="social-links">
          <a href="#"><i class="fab fa-facebook-f"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
        </div>
      </div>
      
      <div class="footer-links">
        <div class="footer-column">
          <h4>Quick Links</h4>
          <a href="{{ route('tickets.flights') }}">Book Flight</a>
          <a href="#">Destinations</a>
          <a href="#">Airlines</a>
        </div>
        <div class="footer-column">
          <h4>Support</h4>
          <a href="#">Help Center</a>
          <a href="#">Contact Us</a>
          <a href="#">FAQs</a>
        </div>
        <div class="footer-column">
          <h4>Legal</h4>
          <a href="#">Privacy Policy</a>
          <a href="#">Terms of Service</a>
          <a href="#">Refund Policy</a>
        </div>
      </div>
    </div>
    
    <div class="footer-bottom">
      <p>© <span id="year"></span> {{ config('app.name') }}. All rights reserved.</p>
    </div>
  </footer>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
  <script>
    // Set current year
    document.getElementById('year').textContent = new Date().getFullYear();
    
    // Navbar scroll effect
    window.addEventListener('scroll', () => {
      const navbar = document.getElementById('navbar');
      if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    });
    
    // Counter animation
    const animateCounters = () => {
      const counters = document.querySelectorAll('.stat-number');
      counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-count'));
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;
        
        const updateCounter = () => {
          current += step;
          if (current < target) {
            counter.textContent = Math.floor(current).toLocaleString();
            requestAnimationFrame(updateCounter);
          } else {
            counter.textContent = target.toLocaleString();
          }
        };
        updateCounter();
      });
    };
    
    // GSAP Animations
    gsap.registerPlugin(ScrollTrigger);
    
    // Hero animations
    gsap.from('.hero-badge', { opacity: 0, y: 30, duration: 0.8, delay: 0.3 });
    gsap.from('.title-line', { opacity: 0, y: 50, duration: 0.8, stagger: 0.2, delay: 0.5 });
    gsap.from('.hero-subtitle', { opacity: 0, y: 30, duration: 0.8, delay: 1 });
    gsap.from('.hero-stats', { opacity: 0, y: 30, duration: 0.8, delay: 1.2, onComplete: animateCounters });
    gsap.from('.hero-ctas', { opacity: 0, y: 30, duration: 0.8, delay: 1.4 });
    gsap.from('.trust-badges', { opacity: 0, y: 30, duration: 0.8, delay: 1.6 });
    
    // Flying plane animation
    gsap.to('.flying-plane', {
      x: '100vw',
      duration: 15,
      repeat: -1,
      ease: 'none'
    });
    
    // Section animations
    gsap.utils.toArray('.feature-card').forEach((card, i) => {
      gsap.from(card, {
        scrollTrigger: {
          trigger: card,
          start: 'top 80%',
        },
        opacity: 0,
        y: 60,
        duration: 0.6,
        delay: i * 0.1
      });
    });
    
    gsap.utils.toArray('.step-card').forEach((card, i) => {
      gsap.from(card, {
        scrollTrigger: {
          trigger: card,
          start: 'top 80%',
        },
        opacity: 0,
        y: 60,
        duration: 0.6,
        delay: i * 0.2
      });
    });
    
    gsap.utils.toArray('.testimonial-card').forEach((card, i) => {
      gsap.from(card, {
        scrollTrigger: {
          trigger: card,
          start: 'top 80%',
        },
        opacity: 0,
        y: 60,
        duration: 0.6,
        delay: i * 0.15
      });
    });
    
    // Destination videos
    const destVideos = document.querySelectorAll('.destination-video');
    destVideos.forEach(video => {
      ScrollTrigger.create({
        trigger: video,
        start: 'top 80%',
        onEnter: () => video.play(),
        onLeave: () => video.pause(),
        onEnterBack: () => video.play(),
        onLeaveBack: () => video.pause()
      });
    });
    
    // Parallax effects
    gsap.to('.cloud-1', { x: 100, scrollTrigger: { scrub: 1 } });
    gsap.to('.cloud-2', { x: -100, scrollTrigger: { scrub: 1 } });
    gsap.to('.cloud-3', { x: 150, scrollTrigger: { scrub: 1 } });
    
    // Create particles
    const particlesContainer = document.getElementById('particles');
    for (let i = 0; i < 50; i++) {
      const particle = document.createElement('div');
      particle.className = 'particle';
      particle.style.left = Math.random() * 100 + '%';
      particle.style.animationDelay = Math.random() * 15 + 's';
      particle.style.animationDuration = (15 + Math.random() * 15) + 's';
      particlesContainer.appendChild(particle);
    }
  </script>
</body>

</html>
