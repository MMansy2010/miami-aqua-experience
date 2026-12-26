<?php
require_once __DIR__ . '/config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MIAMI AQUA EXPERIENCE | Premium E-Foil & Wake Surfing in Miami</title>
  <meta name="description" content="Discover the ultimate Miami water adventure. Premium e-foil and wake surfing experiences in Miami's crystal-clear waters. 2-hour private sessions from $350.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/booking.css">
</head>
<body>

  <!-- =========================================================================
       NAVIGATION
       ========================================================================= -->
  <header class="site-header">
    <div class="container header-container">
      <a href="#hero" class="brand-logo" aria-label="Miami Aqua Experience Home">
        <svg class="logo-icon" viewBox="0 0 40 40" fill="none">
          <circle cx="20" cy="20" r="18" stroke="currentColor" stroke-width="2" stroke-opacity="0.3"/>
          <path d="M10 24C14 20 17 21 21 24C25 27 28 26 31 22" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
          <path d="M12 18C15 15 18 16 22 18C25 20 28 19 30 16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-opacity="0.7"/>
          <circle cx="27" cy="13" r="2.5" fill="currentColor"/>
        </svg>
        <span>MIAMI AQUA <span class="accent">EXPERIENCE</span></span>
      </a>

      <nav aria-label="Main Navigation">
        <ul class="nav-links">
          <li><a href="#hero" class="nav-link">Home</a></li>
          <li><a href="#experiences" class="nav-link">Experiences</a></li>
          <li><a href="#about" class="nav-link">About</a></li>
          <li><a href="#why-us" class="nav-link">Why Choose Us</a></li>
          <li><a href="#gallery" class="nav-link">Gallery</a></li>
          <li><a href="#faq" class="nav-link">FAQ</a></li>
          <li><a href="#booking" class="nav-link" style="color: var(--accent-cyan); font-weight:700;">Book Now</a></li>
        </ul>
      </nav>

      <div class="header-actions">
        <a href="#booking" class="btn btn-primary btn-sm">Book Experience</a>
        <button class="mobile-nav-toggle" aria-label="Toggle navigation menu" aria-expanded="false">&#9776;</button>
      </div>
    </div>
  </header>

  <!-- =========================================================================
       HERO SECTION
       ========================================================================= -->
  <section id="hero" class="hero-section">
    <div class="hero-bg-media">
      <!-- Genuine company video or luxury background -->
      <video class="hero-video-element" autoplay loop muted playsinline poster="assets/media/hero-poster.jpg" onerror="this.style.display='none'">
        <source src="assets/media/hero-video.mp4" type="video/mp4">
      </video>
      <div class="hero-media-placeholder">
        <div class="placeholder-badge">
          <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 7l-7 5 7 5V7z"/><rect x="1" y="5" width="15" height="14" rx="2" ry="2"/></svg>
          Company Media Slot: Video Background
        </div>
        <p style="font-size:0.8rem; color:#64748b; max-width:340px; text-align:center;">
          Insert company drone reel or Miami water video at <code>assets/media/hero-video.mp4</code>
        </p>
      </div>
      <svg class="hero-ambient-waves" viewBox="0 0 1440 220" fill="none" preserveAspectRatio="none">
        <path d="M0,96L48,112C96,128,192,160,288,154.7C384,149,480,107,576,96C672,85,768,107,864,128C960,149,1056,171,1152,165.3C1248,160,1344,128,1392,112L1440,96L1440,220L1392,220C1344,220,1248,220,1152,220C1056,220,960,220,864,220C768,220,672,220,576,220C480,220,384,220,288,220C192,220,96,220,48,220L0,220Z" fill="#050b14"/>
      </svg>
    </div>

    <div class="hero-overlay-gradient"></div>

    <div class="container hero-content">
      <div class="pill-badge">
        <span class="pulse-dot"></span>
        Miami Water Sports & Charters
      </div>

      <h1 class="hero-title">
        MAKE WAVES.<br>
        <span class="highlight">LIVE THE EXPERIENCE.</span>
      </h1>

      <p class="hero-subtitle">
        Discover the ultimate Miami water adventure with unforgettable e-foil and wake surfing experiences.
      </p>

      <div class="hero-ctas">
        <a href="#booking" class="btn btn-primary">
          <span>Book Your Experience</span>
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
        <a href="#experiences" class="btn btn-secondary">Explore Experiences</a>
      </div>

      <div class="hero-features-bar">
        <div class="hero-feat-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          <span>2-Hour Dedicated Sessions</span>
        </div>
        <div class="hero-feat-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          <span>Private Group Charters</span>
        </div>
        <div class="hero-feat-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          <span>Safety Equipment Included</span>
        </div>
      </div>
    </div>

    <a href="#experiences" class="scroll-indicator" aria-label="Scroll to experiences">
      <div class="mouse-icon">
        <div class="mouse-wheel"></div>
      </div>
      <span>SCROLL</span>
    </a>
  </section>

  <!-- =========================================================================
       EXPERIENCES SECTION
       ========================================================================= -->
  <section id="experiences" class="section">
    <div class="container">
      <div class="section-header">
        <div class="pill-badge">Signature Offerings</div>
        <h2 class="section-title">CHOOSE YOUR ADVENTURE</h2>
        <p class="section-subtitle">
          Two premier water adventures crafted for high thrills, scenic views, and personalized coaching across Miami waters.
        </p>
      </div>

      <div class="experiences-grid">
        <!-- E-FOIL / E-SURF CARD -->
        <article class="experience-card">
          <div class="card-media-wrap">
            <span class="card-badge-top">Electric Hydrofoil</span>
            <!-- Company Image / Placeholder -->
            <img src="assets/media/efoil.jpg" alt="E-Foil Hydrofoil Experience in Miami" class="card-img" onerror="this.style.display='none'">
            <div class="card-media-placeholder">
              <div class="placeholder-badge">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                Company Media Slot
              </div>
              <svg class="placeholder-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M2 17L12 12L22 17M2 12L12 7L22 12" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
              <h4 class="placeholder-title">E-FOIL / E-SURF ASSET</h4>
              <p class="placeholder-note">Insert official company photo/clip at <code>assets/media/efoil.jpg</code></p>
            </div>
          </div>

          <div class="card-body">
            <div class="card-header-row">
              <h3 class="card-title">E-FOIL / E-SURF</h3>
              <div class="card-price-tag">
                <div class="price-val">$350</div>
                <span class="price-sub">per person</span>
              </div>
            </div>

            <div class="card-specs-row">
              <div class="spec-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <span>2 Hours Duration</span>
              </div>
              <div class="spec-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                <span>All Levels Welcome</span>
              </div>
            </div>

            <p class="card-desc">
              Experience the excitement of riding above the water with an electric hydrofoil. Glide smoothly over Miami's calm bay with effortless control.
            </p>

            <ul class="card-highlights">
              <li>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                <span>State-of-the-art carbon fiber electric hydrofoil board</span>
              </li>
              <li>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                <span>Real-time Bluetooth helmet coaching</span>
              </li>
              <li>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                <span>Flotation vest & impact helmet included</span>
              </li>
            </ul>

            <button type="button" class="btn btn-primary card-cta-btn" data-book-experience="efoil">
              <span>Book E-Foil</span>
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>
          </div>
        </article>

        <!-- WAKE SURFING CARD -->
        <article class="experience-card">
          <div class="card-media-wrap">
            <span class="card-badge-top">Boat Tow Adventure</span>
            <!-- Company Image / Placeholder -->
            <img src="assets/media/wakesurf.jpg" alt="Wake Surfing Experience in Miami" class="card-img" onerror="this.style.display='none'">
            <div class="card-media-placeholder">
              <div class="placeholder-badge">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                Company Media Slot
              </div>
              <svg class="placeholder-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M3 15C5 12 8 12 10 15C12 18 15 18 17 15C19 12 21 12 23 15" stroke-linecap="round"/>
                <path d="M3 19C5 16 8 16 10 19C12 22 15 22 17 19C19 16 21 16 23 19" stroke-linecap="round"/>
              </svg>
              <h4 class="placeholder-title">WAKE SURFING ASSET</h4>
              <p class="placeholder-note">Insert official company photo/clip at <code>assets/media/wakesurf.jpg</code></p>
            </div>
          </div>

          <div class="card-body">
            <div class="card-header-row">
              <h3 class="card-title">WAKE SURFING</h3>
              <div class="card-price-tag">
                <div class="price-val">$350</div>
                <span class="price-sub">per person</span>
              </div>
            </div>

            <div class="card-specs-row">
              <div class="spec-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                <span>2 Hours Duration</span>
              </div>
              <div class="spec-item">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                <span>Endless Wave Thrills</span>
              </div>
            </div>

            <p class="card-desc">
              Enjoy an exciting wake surfing experience behind a boat in Miami. Carve endless waves with private captain guidance and scenic skyline views.
            </p>

            <ul class="card-highlights">
              <li>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                <span>High-performance wake craft & tailored surf wave</span>
              </li>
              <li>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                <span>Dedicated boat captain & one-on-one tow coaching</span>
              </li>
              <li>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                <span>Premium boards, tow lines, and safety equipment included</span>
              </li>
            </ul>

            <button type="button" class="btn btn-primary card-cta-btn" data-book-experience="wakesurf">
              <span>Book Wake Surfing</span>
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </button>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- =========================================================================
       BOOKING FUNNEL SECTION
       ========================================================================= -->
  <section id="booking" class="booking-section">
    <div class="container">
      <div class="section-header">
        <div class="pill-badge">Online Reservations</div>
        <h2 class="section-title">RESERVE YOUR SESSION</h2>
        <p class="section-subtitle">
          Select your experience, participants, and preferred date to book your private Miami water adventure.
        </p>
      </div>

      <div class="booking-wrapper">
        <!-- Progress Stepper -->
        <nav class="booking-stepper" aria-label="Booking Steps">
          <div class="stepper-progress-line">
            <div class="stepper-progress-fill" id="stepperProgressFill"></div>
          </div>

          <div class="step-indicator active" data-step="1">
            <div class="step-circle">1</div>
            <span class="step-title">Experience</span>
          </div>
          <div class="step-indicator" data-step="2">
            <div class="step-circle">2</div>
            <span class="step-title">Participants</span>
          </div>
          <div class="step-indicator" data-step="3">
            <div class="step-circle">3</div>
            <span class="step-title">Date & Time</span>
          </div>
          <div class="step-indicator" data-step="4">
            <div class="step-circle">4</div>
            <span class="step-title">Summary</span>
          </div>
          <div class="step-indicator" data-step="5">
            <div class="step-circle">5</div>
            <span class="step-title">Checkout</span>
          </div>
          <div class="step-indicator" data-step="6">
            <div class="step-circle">6</div>
            <span class="step-title">Confirmation</span>
          </div>
        </nav>

        <div class="booking-content-area">

          <!-- ============================================================
               STEP 1: SELECT EXPERIENCE
               ============================================================ -->
          <div class="booking-step-panel active" data-step-panel="1">
            <div class="panel-header">
              <h3 class="panel-title">Step 1 — Select Experience</h3>
              <p class="panel-subtitle">Choose the water sports adventure you would like to book today.</p>
            </div>

            <div class="experience-selection-cards">
              <!-- E-Foil Select -->
              <div class="exp-select-card selected" data-exp-type="efoil">
                <div class="card-radio-mark">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
                <div class="exp-badge-row">
                  <span class="exp-tag">Electric Hydrofoil</span>
                  <span class="exp-duration">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    2 Hours
                  </span>
                </div>
                <h4 class="exp-select-title">E-Foil / E-Surf</h4>
                <p class="exp-select-desc">
                  Experience the excitement of riding above the water with an electric hydrofoil.
                </p>
                <div class="exp-select-price">
                  $350 <span>/ person</span>
                </div>
              </div>

              <!-- Wake Surf Select -->
              <div class="exp-select-card" data-exp-type="wakesurf">
                <div class="card-radio-mark">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
                <div class="exp-badge-row">
                  <span class="exp-tag">Boat Tow</span>
                  <span class="exp-duration">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    2 Hours
                  </span>
                </div>
                <h4 class="exp-select-title">Wake Surfing</h4>
                <p class="exp-select-desc">
                  Enjoy an exciting wake surfing experience behind a boat in Miami.
                </p>
                <div class="exp-select-price">
                  $350 <span>/ person</span>
                </div>
              </div>
            </div>

            <div class="step-actions-footer">
              <div></div>
              <button type="button" class="btn btn-primary" data-step-nav="next">
                <span>Continue to Participants</span>
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
              </button>
            </div>
          </div>

          <!-- ============================================================
               STEP 2: PARTICIPANTS
               ============================================================ -->
          <div class="booking-step-panel" data-step-panel="2">
            <div class="panel-header">
              <h3 class="panel-title">Step 2 — Participants</h3>
              <p class="panel-subtitle">Select how many riders will join and enter each participant's full name and phone number.</p>
            </div>

            <div class="participants-counter-wrap">
              <div class="counter-info">
                <h4>Number of Participants</h4>
                <p>Private session capacity: 1 to 8 riders ($350 per person)</p>
              </div>
              <div class="counter-controls">
                <button type="button" class="counter-btn" id="btnDecParticipants" aria-label="Decrease participants" disabled>&minus;</button>
                <div class="counter-display" id="participantsCountDisplay">1</div>
                <button type="button" class="counter-btn" id="btnIncParticipants" aria-label="Increase participants">&plus;</button>
              </div>
            </div>

            <!-- Dynamic Participant Fields -->
            <div class="participants-roster" id="participantsRoster">
              <!-- Dynamically populated by booking.js -->
            </div>

            <div class="step-actions-footer">
              <button type="button" class="btn btn-secondary" data-step-nav="prev">&larr; Back</button>
              <button type="button" class="btn btn-primary" data-step-nav="next">
                <span>Select Date & Time</span>
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
              </button>
            </div>
          </div>

          <!-- ============================================================
               STEP 3: SELECT DATE & TIME
               ============================================================ -->
          <div class="booking-step-panel" data-step-panel="3">
            <div class="panel-header">
              <h3 class="panel-title">Step 3 — Select Date & Time</h3>
              <p class="panel-subtitle">Navigate the calendar to choose an upcoming date and pick an available daily time slot.</p>
            </div>

            <div class="datetime-grid">
              <!-- Mini Calendar Widget -->
              <div class="calendar-widget">
                <div class="calendar-nav-bar">
                  <h4 class="calendar-month-label" id="calendarMonthLabel">Month Year</h4>
                  <div style="display:flex; gap:8px;">
                    <button type="button" class="cal-nav-btn" id="calPrevMonth" aria-label="Previous month">&larr;</button>
                    <button type="button" class="cal-nav-btn" id="calNextMonth" aria-label="Next month">&rarr;</button>
                  </div>
                </div>

                <div class="calendar-weekdays">
                  <div>Su</div><div>Mo</div><div>Tu</div><div>We</div><div>Th</div><div>Fr</div><div>Sa</div>
                </div>

                <div class="calendar-days-grid" id="calendarDaysGrid">
                  <!-- Generated by booking.js -->
                </div>
              </div>

              <!-- Time Slots Panel -->
              <div class="time-slots-panel">
                <div class="time-slots-header">
                  <h4>Daily Time Slots</h4>
                  <span class="availability-mode-badge" id="availabilityModeBadge">Live Availability</span>
                </div>

                <div class="selected-date-preview" id="selectedDatePreview">
                  Selected Date
                </div>

                <div class="slots-list" id="timeSlotsList">
                  <!-- Populated from server API: 9:30 AM, 12:30 PM, 3:30 PM -->
                </div>

                <div style="margin-top:20px; font-size:0.8rem; color:#64748b; line-height:1.5;">
                  <strong>Note:</strong> Double-booking protection is enabled on the server. Slots update in real-time.
                </div>
              </div>
            </div>

            <div class="step-actions-footer">
              <button type="button" class="btn btn-secondary" data-step-nav="prev">&larr; Back</button>
              <button type="button" class="btn btn-primary" data-step-nav="next">
                <span>Review Order Summary</span>
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
              </button>
            </div>
          </div>

          <!-- ============================================================
               STEP 4: ORDER SUMMARY
               ============================================================ -->
          <div class="booking-step-panel" data-step-panel="4">
            <div class="panel-header">
              <h3 class="panel-title">Step 4 — Order Summary</h3>
              <p class="panel-subtitle">Review your reservation details and verified price calculation.</p>
            </div>

            <div class="order-summary-box">
              <div class="summary-item-header">
                <div class="summary-title-col">
                  <h4 id="summaryExpTitle">E-Foil / E-Surf</h4>
                  <div class="summary-badges-row">
                    <span class="summary-badge" id="summaryDuration">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                      2 Hours
                    </span>
                    <span class="summary-badge">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                      <span id="summaryDate">Date</span>
                    </span>
                    <span class="summary-badge">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                      <span id="summarySlot">Time Slot</span>
                    </span>
                    <span class="summary-badge">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                      <span id="summaryGuestsCount">1 Participant</span>
                    </span>
                  </div>
                </div>
              </div>

              <!-- Participant Roster Chips -->
              <div class="summary-guests-section">
                <h5>Registered Participants</h5>
                <div class="guests-list-chips" id="summaryGuestsChips">
                  <!-- Populated by booking.js -->
                </div>
              </div>

              <!-- Math Table -->
              <div class="summary-math-table">
                <div class="math-row">
                  <span>Experience Price per Person</span>
                  <span id="summaryRate">$350.00</span>
                </div>
                <div class="math-row">
                  <span>Carbon E-Foil / Tow Equipment & Safety Gear</span>
                  <span style="color:#10b981;">Included ($0.00)</span>
                </div>
                <div class="math-row">
                  <span>Dedicated Instructor / Session Guide</span>
                  <span style="color:#10b981;">Included ($0.00)</span>
                </div>
                <div class="math-row total-row">
                  <span>Total Amount Due</span>
                  <span class="total-amount" id="summaryTotalAmount">$350.00</span>
                </div>
              </div>
            </div>

            <div class="step-actions-footer">
              <button type="button" class="btn btn-secondary" data-step-nav="prev">&larr; Back</button>
              <button type="button" class="btn btn-primary" data-step-nav="next">
                <span>Proceed to Checkout</span>
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
              </button>
            </div>
          </div>

          <!-- ============================================================
               STEP 5: CHECKOUT
               ============================================================ -->
          <div class="booking-step-panel" data-step-panel="5">
            <div class="panel-header">
              <h3 class="panel-title">Step 5 — Checkout</h3>
              <p class="panel-subtitle">Provide your primary contact details to secure your booking via encrypted Stripe payment.</p>
            </div>

            <form id="bookingCheckoutForm">
              <div class="checkout-grid">
                <!-- Contact info -->
                <div class="checkout-details-card">
                  <h4 style="font-size:1.2rem; margin-bottom: 20px;">Primary Contact Details</h4>

                  <div class="form-group" style="margin-bottom: 16px;">
                    <label class="form-label">Full Name *</label>
                    <input type="text" class="form-input" id="checkoutPrimaryName" placeholder="Full name of lead guest" required>
                  </div>

                  <div class="form-group" style="margin-bottom: 16px;">
                    <label class="form-label">Email Address (for confirmation ticket) *</label>
                    <input type="email" class="form-input" id="checkoutPrimaryEmail" placeholder="your.email@example.com" required>
                  </div>

                  <div class="form-group" style="margin-bottom: 16px;">
                    <label class="form-label">Phone Number *</label>
                    <input type="tel" class="form-input" id="checkoutPrimaryPhone" placeholder="+1 (305) 555-0100" required>
                  </div>

                  <div class="form-group">
                    <label class="form-label">Special Requests / Notes (Optional)</label>
                    <textarea class="form-input" id="checkoutNotes" rows="3" placeholder="Skill level, shoe size, or special occasions..."></textarea>
                  </div>
                </div>

                <!-- Payment Area -->
                <div class="payment-portal-card">
                  <h4 style="font-size:1.2rem; margin-bottom: 16px;">Payment Summary</h4>

                  <!-- Demo Mode Alert / Notice -->
                  <div class="demo-mode-alert">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    <div class="demo-mode-text">
                      <h5>Stripe Integration Architecture Ready</h5>
                      <p>
                        Stripe Checkout session backend is fully implemented in <code>api/create-checkout.php</code> and <code>api/webhook.php</code>.
                        <?php if (DEMO_MODE): ?>
                          Currently running in <strong>Interactive Test Mode</strong>. You can test the complete end-to-end booking journey, database storage, and confirmation ticket without entering a real credit card.
                        <?php else: ?>
                          Live Stripe keys detected. Real payments enabled.
                        <?php endif; ?>
                      </p>
                    </div>
                  </div>

                  <div style="background:#060d17; border:1px solid rgba(255,255,255,0.08); border-radius:12px; padding:20px; margin-bottom:20px;">
                    <div style="display:flex; justify-content:space-between; margin-bottom:10px; font-size:0.95rem;">
                      <span style="color:#94a3b8;">Total to Charge:</span>
                      <strong style="color:#00f0ff; font-size:1.4rem;" id="checkoutTotalDisplay">$350.00</strong>
                    </div>
                    <div style="font-size:0.8rem; color:#64748b;">
                      Calculated as $350.00 &times; registered participants.
                    </div>
                  </div>

                  <button type="submit" class="btn btn-primary" id="btnSubmitStripeCheckout" style="width:100%; margin-bottom:12px;">
                    <span>Pay with Stripe Checkout</span>
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                  </button>

                  <button type="button" class="btn btn-outline-cyan" id="btnDemoCheckoutSubmit" style="width:100%;">
                    <span>Simulate Verified Test Checkout (Instant DB Persistence)</span>
                  </button>

                  <div class="payment-security-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    <span>256-Bit SSL Encrypted. Card numbers are processed directly by Stripe and never stored on our servers.</span>
                  </div>
                </div>
              </div>

              <div class="step-actions-footer">
                <button type="button" class="btn btn-secondary" data-step-nav="prev">&larr; Back</button>
                <div></div>
              </div>
            </form>
          </div>

          <!-- ============================================================
               STEP 6: CONFIRMATION
               ============================================================ -->
          <div class="booking-step-panel" data-step-panel="6">
            <div class="confirmation-container">
              <div class="confirmation-success-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
              </div>

              <h3 style="font-size:2.2rem; margin-bottom: 8px;">BOOKING CONFIRMED</h3>
              <p style="color:#94a3b8; max-width:540px; margin-bottom:24px;">
                Your Miami Aqua Experience adventure has been verified and registered in our reservations database.
              </p>

              <!-- Boarding Pass Style Ticket -->
              <div class="ticket-pass" id="printableTicket">
                <div class="ticket-header">
                  <div class="ticket-brand">
                    <span style="color:#00f0ff;">MIAMI AQUA</span> EXPERIENCE
                  </div>
                  <div class="ticket-ref-box">
                    <div class="ticket-ref-label">Booking Reference</div>
                    <div class="ticket-ref-code" id="ticketRefCode">MA-2026-XXXX</div>
                  </div>
                </div>

                <div class="ticket-body">
                  <div class="ticket-grid">
                    <div class="ticket-field">
                      <span class="ticket-field-label">Service</span>
                      <span class="ticket-field-val" id="ticketService">E-Foil / E-Surf</span>
                    </div>
                    <div class="ticket-field">
                      <span class="ticket-field-label">Date</span>
                      <span class="ticket-field-val" id="ticketDate">November 22, 2026</span>
                    </div>
                    <div class="ticket-field">
                      <span class="ticket-field-label">Time Slot</span>
                      <span class="ticket-field-val" id="ticketTime">09:30 AM</span>
                    </div>
                    <div class="ticket-field">
                      <span class="ticket-field-label">Duration</span>
                      <span class="ticket-field-val">2 Hours</span>
                    </div>
                    <div class="ticket-field">
                      <span class="ticket-field-label">Party Size</span>
                      <span class="ticket-field-val" id="ticketGuests">1 Guest</span>
                    </div>
                    <div class="ticket-field">
                      <span class="ticket-field-label">Total Paid</span>
                      <span class="ticket-field-val" style="color:#00f0ff;" id="ticketTotal">$350.00</span>
                    </div>
                  </div>

                  <div class="ticket-field">
                    <span class="ticket-field-label">Lead Contact</span>
                    <span class="ticket-field-val" id="ticketPrimaryContact" style="font-size:0.95rem;">-</span>
                  </div>

                  <div class="ticket-roster-box">
                    <h6>Registered Participant Roster</h6>
                    <div class="ticket-roster-list" id="ticketRosterList">
                      <!-- Populated by JS -->
                    </div>
                  </div>

                  <div style="background:rgba(0,240,255,0.05); border:1px solid rgba(0,240,255,0.2); border-radius:8px; padding:16px; font-size:0.85rem; color:#cbd5e1; text-align:left;">
                    <strong style="color:#00f0ff;">Important Arrival Information:</strong>
                    <ul style="margin-top:8px; padding-left:18px; line-height:1.6;">
                      <li>Please arrive 15 minutes before your departure time at the designated Miami marina slip.</li>
                      <li>Bring swimwear, towel, sunglasses with strap, and valid government ID.</li>
                      <li>Helmets, flotation vests, and communication headsets are prepared for your arrival.</li>
                    </ul>
                  </div>
                </div>

                <div class="ticket-footer-strip">
                  <span>Status: <span id="ticketPaymentStatusBadge" style="padding:3px 8px; border-radius:4px; font-weight:bold;">Confirmed</span></span>
                  <span>Miami, Florida</span>
                </div>
              </div>

              <!-- Ticket Actions -->
              <div class="ticket-actions-bar">
                <button type="button" class="btn btn-primary" id="btnPrintTicket">
                  <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                  <span>Print / Save Ticket</span>
                </button>
                <button type="button" class="btn btn-secondary" id="btnResetBooking">
                  <span>Book Another Session</span>
                </button>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================================
       ABOUT SECTION
       ========================================================================= -->
  <section id="about" class="section">
    <div class="container">
      <div class="about-grid">
        <div class="about-content">
          <div class="pill-badge">About Miami Aqua Experience</div>
          <h2>ELEVATING WATER ADVENTURE IN MIAMI</h2>
          <p>
            Miami Aqua Experience is dedicated to providing unforgettable private e-foil and wake surfing adventures in the world's most vibrant coastal playground.
          </p>
          <p>
            From the smooth morning waters of Biscayne Bay to golden afternoon sessions against the Miami skyline, our private charters pair premium electric hydrofoils and specialized tow boats with patient, experienced coaching.
          </p>
          <p>
            Whether you are taking flight on an e-foil for the first time or carving endless waves on a surfboard, each 2-hour experience is exclusively customized to your pace, comfort, and skill level.
          </p>
          <div style="margin-top: 24px;">
            <a href="#booking" class="btn btn-primary">Book Your Session</a>
          </div>
        </div>

        <div class="about-media-box">
          <div class="placeholder-badge">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            Company Media Slot
          </div>
          <svg viewBox="0 0 24 24" width="56" height="56" fill="none" stroke="#00f0ff" stroke-width="1.5" style="margin-bottom:16px; opacity:0.8;">
            <circle cx="12" cy="12" r="10"/>
            <path d="M12 6v6l4 2"/>
          </svg>
          <h4 style="font-size:1.2rem; font-weight:700; margin-bottom:8px;">ABOUT / LIFESTYLE ASSET</h4>
          <p style="font-size:0.85rem; color:#64748b; max-width:320px;">
            Place company photo or coaching video at <code>assets/media/about.jpg</code>
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================================
       WHY CHOOSE US (VERIFIABLE SELLING POINTS)
       ========================================================================= -->
  <section id="why-us" class="section" style="background: rgba(14, 30, 54, 0.4);">
    <div class="container">
      <div class="section-header">
        <div class="pill-badge">The Aqua Difference</div>
        <h2 class="section-title">WHY CHOOSE US</h2>
        <p class="section-subtitle">
          Transparent, verifiable advantages that deliver a safe, personalized, and exhilarating time on Miami's waters.
        </p>
      </div>

      <div class="why-grid">
        <div class="why-card">
          <div class="why-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          </div>
          <h3>2-Hour Dedicated Water Time</h3>
          <p>Every booking includes a full 2 hours on the water, giving you ample time to learn, progress, and enjoy without being rushed.</p>
        </div>

        <div class="why-card">
          <div class="why-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
          <h3>Private Group Charters</h3>
          <p>Your session is reserved exclusively for your party. No strangers, no crowded boats—just you, your guests, and your dedicated instructor.</p>
        </div>

        <div class="why-card">
          <div class="why-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
          </div>
          <h3>Premium Electric & Tow Gear</h3>
          <p>We operate modern, well-maintained electric hydrofoil boards and specialized wake tow boats engineered for stability and performance.</p>
        </div>

        <div class="why-card">
          <div class="why-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          </div>
          <h3>Complete Safety Equipment</h3>
          <p>Flotation life vests, impact helmets, and Bluetooth two-way communication headsets for continuous real-time guidance.</p>
        </div>

        <div class="why-card">
          <div class="why-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
          </div>
          <h3>One-on-One Coaching</h3>
          <p>Beginner-friendly step-by-step coaching designed to help first-time riders feel confident and fly above the water in their first session.</p>
        </div>

        <div class="why-card">
          <div class="why-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          </div>
          <h3>Scenic Miami Waterways</h3>
          <p>Enjoy picturesque rides across Biscayne Bay with spectacular skyline views, crystal blue waters, and prime sheltered riding areas.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================================
       EXPERIENCE GALLERY (GENUINE COMPANY MEDIA SLOTS)
       ========================================================================= -->
  <section id="gallery" class="section">
    <div class="container">
      <div class="section-header">
        <div class="pill-badge">Visual Showcase</div>
        <h2 class="section-title">THE EXPERIENCE GALLERY</h2>
        <p class="section-subtitle">
          Moments captured on the water. Connect verified company photos and Instagram reels to these media slots.
        </p>
      </div>

      <div class="gallery-grid">
        <div class="gallery-item span-2">
          <div class="placeholder-badge">Company Asset #1</div>
          <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="#00f0ff" stroke-width="1.5" style="margin-bottom:12px;">
            <rect x="2" y="2" width="20" height="20" rx="4"/>
            <circle cx="12" cy="12" r="3"/>
          </svg>
          <strong style="color:#ffffff;">E-Foil Flight Over Biscayne Bay</strong>
          <span style="font-size:0.75rem; color:#64748b; margin-top:4px;"><code>assets/media/gallery-1.jpg</code></span>
        </div>

        <div class="gallery-item">
          <div class="placeholder-badge">Company Asset #2</div>
          <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="#00f0ff" stroke-width="1.5" style="margin-bottom:12px;">
            <path d="M3 15C5 12 8 12 10 15C12 18 15 18 17 15"/>
          </svg>
          <strong style="color:#ffffff;">Wake Surfing Carve</strong>
          <span style="font-size:0.75rem; color:#64748b; margin-top:4px;"><code>assets/media/gallery-2.jpg</code></span>
        </div>

        <div class="gallery-item">
          <div class="placeholder-badge">Company Asset #3</div>
          <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="#00f0ff" stroke-width="1.5" style="margin-bottom:12px;">
            <circle cx="12" cy="12" r="8"/>
          </svg>
          <strong style="color:#ffffff;">Golden Hour Session</strong>
          <span style="font-size:0.75rem; color:#64748b; margin-top:4px;"><code>assets/media/gallery-3.jpg</code></span>
        </div>

        <div class="gallery-item">
          <div class="placeholder-badge">Company Asset #4</div>
          <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="#00f0ff" stroke-width="1.5" style="margin-bottom:12px;">
            <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
          </svg>
          <strong style="color:#ffffff;">Coaching & Flight Training</strong>
          <span style="font-size:0.75rem; color:#64748b; margin-top:4px;"><code>assets/media/gallery-4.jpg</code></span>
        </div>

        <div class="gallery-item span-2">
          <div class="placeholder-badge">Company Asset #5</div>
          <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="#00f0ff" stroke-width="1.5" style="margin-bottom:12px;">
            <rect x="2" y="2" width="20" height="20" rx="4"/>
          </svg>
          <strong style="color:#ffffff;">Miami Skyline Water Backdrop</strong>
          <span style="font-size:0.75rem; color:#64748b; margin-top:4px;"><code>assets/media/gallery-5.jpg</code></span>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================================
       FAQ SECTION
       ========================================================================= -->
  <section id="faq" class="section">
    <div class="container">
      <div class="section-header">
        <div class="pill-badge">Practical Information</div>
        <h2 class="section-title">FREQUENTLY ASKED QUESTIONS</h2>
        <p class="section-subtitle">
          Everything you need to know about booking, requirements, and what to expect on the water.
        </p>
      </div>

      <div class="faq-wrap">
        <div class="faq-item active">
          <button class="faq-question">
            <span>What should I bring to my water sports session?</span>
            <svg class="faq-icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="faq-answer" style="max-height: 200px;">
            <p>
              Please bring comfortable swimwear, sunscreen, a towel, sunglasses with a retention strap, and a valid government-issued ID. We provide flotation safety vests, impact helmets, and two-way Bluetooth communication headsets.
            </p>
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-question">
            <span>Do I need previous experience to ride an E-Foil or Wake Surf?</span>
            <svg class="faq-icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="faq-answer">
            <p>
              No prior surfing or foiling experience is necessary. Our experienced coaches provide step-by-step guidance starting on your stomach, moving to knees, and progressing to standing. Most riders are flying above the water within their first 20 to 30 minutes!
            </p>
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-question">
            <span>What are the daily departure times?</span>
            <svg class="faq-icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="faq-answer">
            <p>
              We run exactly three dedicated 2-hour daily sessions: <strong>9:30 AM</strong> (calm morning glass), <strong>12:30 PM</strong> (bright midday sun), and <strong>3:30 PM</strong> (afternoon golden cruise). Choose your preferred slot during booking.
            </p>
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-question">
            <span>What happens in case of bad weather?</span>
            <svg class="faq-icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="faq-answer">
            <p>
              Guest safety is our highest priority. In the event of heavy lightning, storms, or unsafe marine conditions as determined by our captain, you will be offered immediate rescheduling to an available date or a 100% refund.
            </p>
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-question">
            <span>Where is the departure marina located?</span>
            <svg class="faq-icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="faq-answer">
            <p>
              Our charters launch from Miami marina docks with convenient parking and direct access to Biscayne Bay. Exact slip instructions and GPS coordinates are delivered with your verified booking confirmation pass.
            </p>
          </div>
        </div>

        <div class="faq-item">
          <button class="faq-question">
            <span>What is your cancellation and rescheduling policy?</span>
            <svg class="faq-icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
          </button>
          <div class="faq-answer">
            <p>
              Reservations canceled at least 48 hours in advance receive a full refund or free rescheduling. Rescheduling requests within 48 hours are accommodated based on calendar availability.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- =========================================================================
       FINAL CTA SECTION
       ========================================================================= -->
  <section class="final-cta-section">
    <div class="container">
      <div class="pill-badge" style="background:rgba(0,240,255,0.15); border-color:var(--accent-cyan);">Ready for the Water?</div>
      <h2 class="final-cta-title">YOUR MIAMI ADVENTURE STARTS HERE.</h2>
      <p class="final-cta-subtitle">
        Book your private 2-hour e-foil or wake surfing session now. Limited daily slots available for focused personal coaching.
      </p>
      <a href="#booking" class="btn btn-primary" style="font-size:1.05rem; padding:16px 36px;">
        <span>Book Your Experience</span>
        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      </a>
    </div>
  </section>

  <!-- =========================================================================
       FOOTER
       ========================================================================= -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-top">
        <div class="footer-brand">
          <a href="#hero" class="brand-logo">
            <svg class="logo-icon" viewBox="0 0 40 40" fill="none">
              <circle cx="20" cy="20" r="18" stroke="currentColor" stroke-width="2" stroke-opacity="0.3"/>
              <path d="M10 24C14 20 17 21 21 24C25 27 28 26 31 22" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
              <circle cx="27" cy="13" r="2.5" fill="currentColor"/>
            </svg>
            <span>MIAMI AQUA <span class="accent">EXPERIENCE</span></span>
          </a>
          <p>
            Miami's premier water sports experience company. Private 2-hour e-foil and wake surfing sessions with dedicated coaching and safety equipment.
          </p>
        </div>

        <div class="footer-col">
          <h4>Experiences</h4>
          <ul class="footer-links">
            <li><a href="#booking" class="footer-link" data-book-experience="efoil">E-Foil / E-Surf ($350)</a></li>
            <li><a href="#booking" class="footer-link" data-book-experience="wakesurf">Wake Surfing ($350)</a></li>
            <li><a href="#about" class="footer-link">Private Charters</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Navigation</h4>
          <ul class="footer-links">
            <li><a href="#hero" class="footer-link">Home</a></li>
            <li><a href="#experiences" class="footer-link">Experiences</a></li>
            <li><a href="#about" class="footer-link">About Us</a></li>
            <li><a href="#why-us" class="footer-link">Why Choose Us</a></li>
            <li><a href="#faq" class="footer-link">FAQ & Policy</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4>Official Social</h4>
          <p style="font-size:0.85rem; color:#94a3b8; margin-bottom:16px;">
            Follow our riders and Miami water sessions on Instagram:
          </p>
          <!-- Verified Instagram Link opening in new tab -->
          <a href="https://www.instagram.com/miami.aquaexperience/" target="_blank" rel="noopener noreferrer" class="instagram-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
            <span>@miami.aquaexperience</span>
          </a>
        </div>
      </div>

      <div class="footer-bottom">
        <div>
          &copy; <?php echo date('Y'); ?> MIAMI AQUA EXPERIENCE. All rights reserved. Miami, FL.
        </div>

        <div style="display:flex; align-items:center; gap:20px;">
          <button type="button" class="admin-inspect-link open-media-guide-btn">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
            Media Asset Guide
          </button>

          <button type="button" class="admin-inspect-link" id="openAdminInspectorBtn">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="8" rx="2" ry="2"/><rect x="2" y="14" width="20" height="8" rx="2" ry="2"/><line x1="6" y1="6" x2="6.01" y2="6"/><line x1="6" y1="18" x2="6.01" y2="18"/></svg>
            DB & Reservation Inspector
          </button>
        </div>
      </div>
    </div>
  </footer>

  <!-- =========================================================================
       MODAL: MEDIA ASSET INSERTION GUIDE
       ========================================================================= -->
  <div id="mediaGuideModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); backdrop-filter:blur(10px); z-index:10000; align-items:center; justify-content:center; padding:20px;">
    <div style="background:#091629; border:1px solid #00f0ff; border-radius:20px; max-width:680px; width:100%; padding:32px; max-height:90vh; overflow-y:auto; box-shadow:0 0 40px rgba(0,240,255,0.25);">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <h3 style="font-size:1.5rem; color:#ffffff;">Genuine Media Asset Insertion Guide</h3>
        <button type="button" class="close-media-guide-btn" style="background:none; border:none; color:#94a3b8; font-size:1.5rem; cursor:pointer;">&times;</button>
      </div>
      <p style="color:#94a3b8; font-size:0.9rem; margin-bottom:20px; line-height:1.6;">
        In accordance with the strict content policy (no AI imagery, no unrelated stock, genuine company media only), this site provides designated high-resolution media slots. Simply place your genuine company assets into the following folder paths:
      </p>

      <div style="display:flex; flex-direction:column; gap:12px; font-size:0.85rem; font-family:monospace; margin-bottom:24px;">
        <div style="background:#060d17; padding:12px; border-radius:8px; border:1px solid rgba(255,255,255,0.1);">
          <strong style="color:#00f0ff;">Hero Video / Drone Reel:</strong><br>
          <code>assets/media/hero-video.mp4</code> (MP4 format, 1080p/4K, 16:9 ratio)
        </div>
        <div style="background:#060d17; padding:12px; border-radius:8px; border:1px solid rgba(255,255,255,0.1);">
          <strong style="color:#00f0ff;">E-Foil Experience Card:</strong><br>
          <code>assets/media/efoil.jpg</code> (JPG/WEBP, min 1200x800px)
        </div>
        <div style="background:#060d17; padding:12px; border-radius:8px; border:1px solid rgba(255,255,255,0.1);">
          <strong style="color:#00f0ff;">Wake Surfing Card:</strong><br>
          <code>assets/media/wakesurf.jpg</code> (JPG/WEBP, min 1200x800px)
        </div>
        <div style="background:#060d17; padding:12px; border-radius:8px; border:1px solid rgba(255,255,255,0.1);">
          <strong style="color:#00f0ff;">Gallery Shots (1 to 5):</strong><br>
          <code>assets/media/gallery-1.jpg</code> through <code>gallery-5.jpg</code>
        </div>
      </div>

      <div style="text-align:right;">
        <button type="button" class="btn btn-primary btn-sm close-media-guide-btn">Got It</button>
      </div>
    </div>
  </div>

  <!-- =========================================================================
       MODAL: DATABASE & RESERVATIONS INSPECTOR
       ========================================================================= -->
  <div id="adminInspectorModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.85); backdrop-filter:blur(10px); z-index:10000; align-items:center; justify-content:center; padding:20px;">
    <div style="background:#081324; border:1px solid rgba(0,240,255,0.4); border-radius:20px; max-width:980px; width:100%; padding:32px; max-height:90vh; overflow-y:auto; box-shadow:0 0 50px rgba(0,0,0,0.8);">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <div style="display:flex; align-items:center; gap:12px;">
          <h3 style="font-size:1.4rem; color:#ffffff;">Backend Reservations & DB Inspector</h3>
          <span style="background:rgba(0,240,255,0.15); color:#00f0ff; padding:3px 8px; border-radius:4px; font-size:0.75rem; font-weight:bold;" id="adminDriverBadge">SQLITE / MYSQL</span>
        </div>
        <button type="button" id="closeAdminInspectorBtn" style="background:none; border:none; color:#94a3b8; font-size:1.5rem; cursor:pointer;">&times;</button>
      </div>

      <p style="font-size:0.85rem; color:#94a3b8; margin-bottom:20px;">
        This panel proves persistent database storage and allows testing double-booking prevention. When a slot is booked, subsequent attempts to book the same slot on that date are blocked on both client and server.
      </p>

      <!-- Stats row -->
      <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:16px; margin-bottom:24px;">
        <div style="background:#0e1e36; padding:16px; border-radius:10px; border:1px solid rgba(255,255,255,0.06);">
          <div style="font-size:0.75rem; color:#94a3b8;">Total Bookings</div>
          <div style="font-size:1.8rem; font-weight:bold; color:#ffffff;" id="adminTotalBookings">0</div>
        </div>
        <div style="background:#0e1e36; padding:16px; border-radius:10px; border:1px solid rgba(255,255,255,0.06);">
          <div style="font-size:0.75rem; color:#94a3b8;">Confirmed / Paid</div>
          <div style="font-size:1.8rem; font-weight:bold; color:#10b981;" id="adminConfirmedBookings">0</div>
        </div>
        <div style="background:#0e1e36; padding:16px; border-radius:10px; border:1px solid rgba(255,255,255,0.06);">
          <div style="font-size:0.75rem; color:#94a3b8;">Gross Revenue</div>
          <div style="font-size:1.8rem; font-weight:bold; color:#00f0ff;" id="adminTotalRevenue">$0.00</div>
        </div>
      </div>

      <!-- Action buttons -->
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
        <span style="font-weight:700; font-size:0.95rem;">Database Entries Table</span>
        <div style="display:flex; gap:10px;">
          <button type="button" class="btn btn-secondary btn-sm" id="refreshAdminDataBtn">Refresh Data</button>
          <button type="button" class="btn btn-secondary btn-sm" style="color:#ef4444; border-color:rgba(239,68,68,0.4);" id="clearTestBookingsBtn">Clear Test Bookings</button>
        </div>
      </div>

      <!-- Records Table -->
      <div style="overflow-x:auto; background:#050c18; border-radius:10px; border:1px solid rgba(255,255,255,0.08);">
        <table style="width:100%; border-collapse:collapse; font-size:0.85rem; text-align:left;">
          <thead>
            <tr style="border-bottom:1px solid rgba(255,255,255,0.12); color:#94a3b8; background:rgba(255,255,255,0.02);">
              <th style="padding:12px;">Reference</th>
              <th style="padding:12px;">Experience</th>
              <th style="padding:12px;">Date & Slot</th>
              <th style="padding:12px;">Guests</th>
              <th style="padding:12px;">Total</th>
              <th style="padding:12px;">Status</th>
            </tr>
          </thead>
          <tbody id="adminTableBody">
            <!-- Populated via fetch -->
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- JavaScript Modules -->
  <script src="assets/js/app.js"></script>
  <script src="assets/js/booking.js"></script>
</body>
</html>
