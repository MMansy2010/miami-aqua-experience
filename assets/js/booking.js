/**
 * MIAMI AQUA EXPERIENCE - Multi-Step Booking Funnel Logic
 * Manages steps 1 through 6, dynamic participants, calendar, availability, and checkout.
 */

class BookingFunnel {
  constructor() {
    this.currentStep = 1;
    this.totalSteps = 6;

    this.state = {
      experience: 'efoil',
      participantsCount: 1,
      participants: [{ name: '', phone: '' }],
      bookingDate: this.getDefaultDateString(),
      timeSlot: '09:30 AM',
      calendarViewMonth: new Date(),
      primaryContact: {
        name: '',
        email: '',
        phone: '',
        notes: ''
      },
      confirmedBooking: null,
      isDemoMode: true
    };

    this.experiencesConfig = {
      efoil: {
        id: 'efoil',
        title: 'E-Foil / E-Surf',
        duration: 2,
        price: 350,
        description: 'Experience the excitement of riding above the water with an electric hydrofoil.'
      },
      wakesurf: {
        id: 'wakesurf',
        title: 'Wake Surfing',
        duration: 2,
        price: 350,
        description: 'Enjoy an exciting wake surfing experience behind a boat in Miami.'
      }
    };

    this.dailySlots = ['09:30 AM', '12:30 PM', '03:30 PM'];

    this.init();
  }

  getDefaultDateString() {
    // Tomorrow as default
    const d = new Date();
    d.setDate(d.getDate() + 1);
    return d.toISOString().split('T')[0];
  }

  init() {
    this.bindEvents();
    this.renderParticipantInputs();
    this.renderCalendar();
    this.fetchAvailabilityForCurrentDate();
    this.checkUrlForCompletedSession();
    this.updateStepperUI();
  }

  bindEvents() {
    // 1. External CTAs in Experience cards ("BOOK E-FOIL", "BOOK WAKE SURFING")
    document.querySelectorAll('[data-book-experience]').forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        const exp = btn.getAttribute('data-book-experience');
        this.selectExperience(exp);
        this.goToStep(1);
        const bookingElem = document.getElementById('booking');
        if (bookingElem) {
          bookingElem.scrollIntoView({ behavior: 'smooth' });
        }
      });
    });

    // 2. Step 1: Experience Selection Cards
    document.querySelectorAll('.exp-select-card').forEach(card => {
      card.addEventListener('click', () => {
        const exp = card.getAttribute('data-exp-type');
        this.selectExperience(exp);
      });
    });

    // 3. Step 2: Participants Counter Buttons
    const btnDec = document.getElementById('btnDecParticipants');
    const btnInc = document.getElementById('btnIncParticipants');
    if (btnDec && btnInc) {
      btnDec.addEventListener('click', () => this.changeParticipantsCount(-1));
      btnInc.addEventListener('click', () => this.changeParticipantsCount(1));
    }

    // 4. Step 3: Calendar Navigation
    const calPrev = document.getElementById('calPrevMonth');
    const calNext = document.getElementById('calNextMonth');
    if (calPrev && calNext) {
      calPrev.addEventListener('click', () => this.navigateCalendarMonth(-1));
      calNext.addEventListener('click', () => this.navigateCalendarMonth(1));
    }

    // 5. Stepper Navigation Buttons
    document.querySelectorAll('[data-step-nav]').forEach(btn => {
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        const direction = btn.getAttribute('data-step-nav');
        if (direction === 'next') {
          this.handleNextStep();
        } else if (direction === 'prev') {
          this.goToStep(this.currentStep - 1);
        }
      });
    });

    // 6. Direct click on stepper circles
    document.querySelectorAll('.step-indicator').forEach(ind => {
      ind.addEventListener('click', () => {
        const targetStep = parseInt(ind.getAttribute('data-step'), 10);
        // Only allow clicking completed or current steps
        if (targetStep < this.currentStep) {
          this.goToStep(targetStep);
        }
      });
    });

    // 7. Checkout Form Submission
    const checkoutForm = document.getElementById('bookingCheckoutForm');
    if (checkoutForm) {
      checkoutForm.addEventListener('submit', (e) => {
        e.preventDefault();
        this.submitCheckout(false);
      });
    }

    const demoPayBtn = document.getElementById('btnDemoCheckoutSubmit');
    if (demoPayBtn) {
      demoPayBtn.addEventListener('click', (e) => {
        e.preventDefault();
        this.submitCheckout(true);
      });
    }

    // 8. Print Ticket
    const printBtn = document.getElementById('btnPrintTicket');
    if (printBtn) {
      printBtn.addEventListener('click', () => window.print());
    }

    // 9. Reset Funnel
    const resetBtn = document.getElementById('btnResetBooking');
    if (resetBtn) {
      resetBtn.addEventListener('click', () => this.resetBooking());
    }
  }

  // Check URL parameters (e.g., returned from Stripe Checkout)
  async checkUrlForCompletedSession() {
    const urlParams = new URLSearchParams(window.location.search);
    const hash = window.location.hash;
    const ref = urlParams.get('ref') || (hash.includes('ref=') ? hash.split('ref=')[1].split('&')[0] : null);
    const sessionId = urlParams.get('session_id');

    if (ref || sessionId) {
      try {
        const query = ref ? `ref=${encodeURIComponent(ref)}` : `session_id=${encodeURIComponent(sessionId)}`;
        const res = await fetch(`api/booking-status.php?${query}`);
        const data = await res.json();
        if (data.success && data.booking) {
          this.state.confirmedBooking = data.booking;
          this.renderConfirmation(data.booking);
          this.goToStep(6);
          const bookingElem = document.getElementById('booking');
          if (bookingElem) {
            bookingElem.scrollIntoView({ behavior: 'smooth' });
          }
        }
      } catch (err) {
        console.error('Failed to load session booking:', err);
      }
    }
  }

  selectExperience(expId) {
    if (!this.experiencesConfig[expId]) return;
    this.state.experience = expId;

    document.querySelectorAll('.exp-select-card').forEach(c => {
      if (c.getAttribute('data-exp-type') === expId) {
        c.classList.add('selected');
      } else {
        c.classList.remove('selected');
      }
    });

    this.updateOrderSummary();
  }

  changeParticipantsCount(delta) {
    let count = this.state.participantsCount + delta;
    if (count < 1) count = 1;
    if (count > 8) count = 8; // standard boat/charter group capacity

    if (count === this.state.participantsCount) return;
    this.state.participantsCount = count;

    // Adjust participants array while preserving existing inputs
    while (this.state.participants.length < count) {
      this.state.participants.push({ name: '', phone: '' });
    }
    while (this.state.participants.length > count) {
      this.state.participants.pop();
    }

    const countDisplay = document.getElementById('participantsCountDisplay');
    if (countDisplay) countDisplay.textContent = count;

    const btnDec = document.getElementById('btnDecParticipants');
    const btnInc = document.getElementById('btnIncParticipants');
    if (btnDec) btnDec.disabled = (count <= 1);
    if (btnInc) btnInc.disabled = (count >= 8);

    this.renderParticipantInputs();
    this.updateOrderSummary();
  }

  renderParticipantInputs() {
    const roster = document.getElementById('participantsRoster');
    if (!roster) return;

    roster.innerHTML = '';
    this.state.participants.forEach((p, idx) => {
      const num = idx + 1;
      const isLead = (num === 1);
      const card = document.createElement('div');
      card.className = 'participant-entry-card';

      card.innerHTML = `
        <div class="entry-card-header">
          <span class="guest-badge">Guest #${num}</span>
          <h5>${isLead ? 'Lead Rider (Primary Contact)' : `Rider #${num}`}</h5>
        </div>
        <div class="inputs-row">
          <div class="form-group">
            <label class="form-label">Full Name *</label>
            <input type="text" class="form-input participant-name-input" data-idx="${idx}"
              placeholder="e.g. Alex Morgan" value="${this.escapeHtml(p.name)}" required>
            <span class="error-hint">Please enter full name (at least 2 letters)</span>
          </div>
          <div class="form-group">
            <label class="form-label">Mobile Phone Number *</label>
            <input type="tel" class="form-input participant-phone-input" data-idx="${idx}"
              placeholder="e.g. +1 (305) 555-0199" value="${this.escapeHtml(p.phone)}" required>
            <span class="error-hint">Please enter a valid phone number</span>
          </div>
        </div>
      `;

      roster.appendChild(card);
    });

    // Attach input listeners
    roster.querySelectorAll('.participant-name-input').forEach(input => {
      input.addEventListener('input', (e) => {
        const idx = parseInt(e.target.getAttribute('data-idx'), 10);
        this.state.participants[idx].name = e.target.value.trim();
        e.target.classList.remove('input-error');

        // Auto-sync lead guest with checkout form
        if (idx === 0) {
          const leadInput = document.getElementById('checkoutPrimaryName');
          if (leadInput && !leadInput.value) {
            leadInput.value = e.target.value.trim();
          }
        }
      });
    });

    roster.querySelectorAll('.participant-phone-input').forEach(input => {
      input.addEventListener('input', (e) => {
        const idx = parseInt(e.target.getAttribute('data-idx'), 10);
        this.state.participants[idx].phone = e.target.value.trim();
        e.target.classList.remove('input-error');

        if (idx === 0) {
          const leadPhoneInput = document.getElementById('checkoutPrimaryPhone');
          if (leadPhoneInput && !leadPhoneInput.value) {
            leadPhoneInput.value = e.target.value.trim();
          }
        }
      });
    });
  }

  navigateCalendarMonth(delta) {
    const cur = this.state.calendarViewMonth;
    this.state.calendarViewMonth = new Date(cur.getFullYear(), cur.getMonth() + delta, 1);
    this.renderCalendar();
  }

  renderCalendar() {
    const grid = document.getElementById('calendarDaysGrid');
    const label = document.getElementById('calendarMonthLabel');
    if (!grid || !label) return;

    const viewDate = this.state.calendarViewMonth;
    const year = viewDate.getFullYear();
    const month = viewDate.getMonth();

    const monthNames = [
      'January', 'February', 'March', 'April', 'May', 'June',
      'July', 'August', 'September', 'October', 'November', 'December'
    ];
    label.textContent = `${monthNames[month]} ${year}`;

    // Compute first day and number of days
    const firstDayIndex = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();

    const today = new Date();
    today.setHours(0, 0, 0, 0);

    grid.innerHTML = '';

    // Empty lead cells
    for (let i = 0; i < firstDayIndex; i++) {
      const emptyCell = document.createElement('div');
      emptyCell.className = 'cal-day-cell disabled';
      emptyCell.style.visibility = 'hidden';
      grid.appendChild(emptyCell);
    }

    // Day cells
    for (let day = 1; day <= daysInMonth; day++) {
      const cellDate = new Date(year, month, day);
      cellDate.setHours(0, 0, 0, 0);

      const cell = document.createElement('button');
      cell.type = 'button';
      cell.className = 'cal-day-cell';
      cell.textContent = day;

      const dateStr = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
      cell.setAttribute('data-date', dateStr);

      if (cellDate < today) {
        cell.classList.add('disabled');
        cell.disabled = true;
      } else {
        if (cellDate.getTime() === today.getTime()) {
          cell.classList.add('today');
        }
        if (dateStr === this.state.bookingDate) {
          cell.classList.add('selected');
        }

        cell.addEventListener('click', () => {
          this.selectDate(dateStr);
        });
      }

      grid.appendChild(cell);
    }
  }

  selectDate(dateStr) {
    this.state.bookingDate = dateStr;

    document.querySelectorAll('.cal-day-cell').forEach(c => {
      if (c.getAttribute('data-date') === dateStr) {
        c.classList.add('selected');
      } else {
        c.classList.remove('selected');
      }
    });

    this.fetchAvailabilityForCurrentDate();
    this.updateOrderSummary();
  }

  async fetchAvailabilityForCurrentDate() {
    const slotsContainer = document.getElementById('timeSlotsList');
    const previewDateElem = document.getElementById('selectedDatePreview');
    const modeBadge = document.getElementById('availabilityModeBadge');

    if (previewDateElem) {
      const d = new Date(this.state.bookingDate + 'T00:00:00');
      previewDateElem.textContent = d.toLocaleDateString('en-US', {
        weekday: 'long',
        month: 'long',
        day: 'numeric',
        year: 'numeric'
      });
    }

    if (!slotsContainer) return;
    slotsContainer.innerHTML = '<div style="text-align:center; padding:16px; color:#94a3b8;">Checking live slot availability...</div>';

    try {
      const res = await fetch(`api/availability.php?date=${this.state.bookingDate}`);
      const data = await res.json();

      if (modeBadge) {
        modeBadge.textContent = data.mode === 'live' ? 'Live System Active' : 'Demo Availability Active';
        modeBadge.style.color = data.mode === 'live' ? '#10b981' : '#00f0ff';
      }

      if (data.success && Array.isArray(data.slots)) {
        slotsContainer.innerHTML = '';
        data.slots.forEach(slot => {
          const btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'slot-btn';
          btn.setAttribute('data-slot-time', slot.time);

          if (!slot.available) {
            btn.disabled = true;
          }

          if (slot.time === this.state.timeSlot && slot.available) {
            btn.classList.add('selected');
          }

          btn.innerHTML = `
            <span>${slot.time}</span>
            <span class="slot-status-pill ${slot.available ? 'avail' : 'booked'}">${slot.label}</span>
          `;

          if (slot.available) {
            btn.addEventListener('click', () => {
              this.selectTimeSlot(slot.time);
            });
          }

          slotsContainer.appendChild(btn);
        });

        // If currently chosen time slot is unavailable on this date, pick first available
        const currentSlotObj = data.slots.find(s => s.time === this.state.timeSlot);
        if (!currentSlotObj || !currentSlotObj.available) {
          const firstAvail = data.slots.find(s => s.available);
          if (firstAvail) {
            this.selectTimeSlot(firstAvail.time);
          } else {
            this.state.timeSlot = null;
          }
        }
      }
    } catch (err) {
      console.warn('API availability fetch failed, activating fallback demo slots:', err);
      if (modeBadge) {
        modeBadge.textContent = 'Demo Mode (Local)';
        modeBadge.style.color = '#f59e0b';
      }
      slotsContainer.innerHTML = '';
      this.dailySlots.forEach(slot => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'slot-btn' + (slot === this.state.timeSlot ? ' selected' : '');
        btn.setAttribute('data-slot-time', slot);
        btn.innerHTML = `<span>${slot}</span><span class="slot-status-pill avail">Available</span>`;
        btn.addEventListener('click', () => this.selectTimeSlot(slot));
        slotsContainer.appendChild(btn);
      });
    }
  }

  selectTimeSlot(timeStr) {
    this.state.timeSlot = timeStr;
    document.querySelectorAll('.slot-btn').forEach(b => {
      if (b.getAttribute('data-slot-time') === timeStr) {
        b.classList.add('selected');
      } else {
        b.classList.remove('selected');
      }
    });
    this.updateOrderSummary();
  }

  updateOrderSummary() {
    const exp = this.experiencesConfig[this.state.experience];
    const count = this.state.participantsCount;
    const total = exp.price * count;

    // Elements
    const titleElem = document.getElementById('summaryExpTitle');
    const durationElem = document.getElementById('summaryDuration');
    const dateElem = document.getElementById('summaryDate');
    const slotElem = document.getElementById('summarySlot');
    const guestsCountElem = document.getElementById('summaryGuestsCount');
    const guestsListElem = document.getElementById('summaryGuestsChips');
    const rateElem = document.getElementById('summaryRate');
    const totalElem = document.getElementById('summaryTotalAmount');
    const checkoutTotalElem = document.getElementById('checkoutTotalDisplay');

    if (titleElem) titleElem.textContent = exp.title;
    if (durationElem) durationElem.textContent = `${exp.duration} Hours Private Session`;

    if (dateElem) {
      const d = new Date(this.state.bookingDate + 'T00:00:00');
      dateElem.textContent = d.toLocaleDateString('en-US', {
        weekday: 'short', month: 'short', day: 'numeric', year: 'numeric'
      });
    }

    if (slotElem) slotElem.textContent = this.state.timeSlot || 'Select slot';
    if (guestsCountElem) guestsCountElem.textContent = `${count} Participant${count > 1 ? 's' : ''}`;
    if (rateElem) rateElem.textContent = `$${exp.price.toFixed(2)}`;
    if (totalElem) totalElem.textContent = `$${total.toFixed(2)}`;
    if (checkoutTotalElem) checkoutTotalElem.textContent = `$${total.toFixed(2)}`;

    if (guestsListElem) {
      guestsListElem.innerHTML = this.state.participants.map((p, i) => `
        <div class="guest-chip">
          <span class="guest-chip-num">#${i + 1}</span>
          <span>${this.escapeHtml(p.name || 'Guest ' + (i + 1))}</span>
          ${p.phone ? `<span style="color:#64748b; font-size:0.75rem;">(${this.escapeHtml(p.phone)})</span>` : ''}
        </div>
      `).join('');
    }
  }

  handleNextStep() {
    if (this.currentStep === 1) {
      if (!this.state.experience) {
        window.showToast('Please select an experience to continue.', 'error');
        return;
      }
      this.goToStep(2);
    } else if (this.currentStep === 2) {
      // Validate all participant fields
      let isValid = true;
      const inputs = document.querySelectorAll('#participantsRoster .participant-entry-card');

      inputs.forEach((card, idx) => {
        const nameInput = card.querySelector('.participant-name-input');
        const phoneInput = card.querySelector('.participant-phone-input');

        const nameVal = nameInput.value.trim();
        const phoneVal = phoneInput.value.trim();

        if (nameVal.length < 2) {
          nameInput.classList.add('input-error');
          isValid = false;
        } else {
          nameInput.classList.remove('input-error');
        }

        if (phoneVal.length < 6) {
          phoneInput.classList.add('input-error');
          isValid = false;
        } else {
          phoneInput.classList.remove('input-error');
        }

        this.state.participants[idx].name = nameVal;
        this.state.participants[idx].phone = phoneVal;
      });

      if (!isValid) {
        window.showToast('Please provide full name and phone number for all participants.', 'error');
        return;
      }

      this.goToStep(3);
    } else if (this.currentStep === 3) {
      if (!this.state.bookingDate) {
        window.showToast('Please choose a date from the calendar.', 'error');
        return;
      }
      if (!this.state.timeSlot) {
        window.showToast('Please select one of the available daily time slots.', 'error');
        return;
      }
      this.updateOrderSummary();
      this.goToStep(4);
    } else if (this.currentStep === 4) {
      // Populate lead guest in checkout if empty
      const leadNameInput = document.getElementById('checkoutPrimaryName');
      const leadPhoneInput = document.getElementById('checkoutPrimaryPhone');

      if (leadNameInput && !leadNameInput.value && this.state.participants[0]) {
        leadNameInput.value = this.state.participants[0].name;
      }
      if (leadPhoneInput && !leadPhoneInput.value && this.state.participants[0]) {
        leadPhoneInput.value = this.state.participants[0].phone;
      }

      this.goToStep(5);
    }
  }

  goToStep(stepNumber) {
    if (stepNumber < 1 || stepNumber > this.totalSteps) return;

    this.currentStep = stepNumber;

    // Show panel
    document.querySelectorAll('.booking-step-panel').forEach(panel => {
      const panelStep = parseInt(panel.getAttribute('data-step-panel'), 10);
      if (panelStep === stepNumber) {
        panel.classList.add('active');
      } else {
        panel.classList.remove('active');
      }
    });

    this.updateStepperUI();
  }

  updateStepperUI() {
    document.querySelectorAll('.step-indicator').forEach(ind => {
      const step = parseInt(ind.getAttribute('data-step'), 10);
      ind.classList.remove('active', 'completed');

      if (step === this.currentStep) {
        ind.classList.add('active');
      } else if (step < this.currentStep) {
        ind.classList.add('completed');
        const circle = ind.querySelector('.step-circle');
        if (circle) circle.innerHTML = '&#10003;';
      } else {
        const circle = ind.querySelector('.step-circle');
        if (circle) circle.textContent = step;
      }
    });

    const fill = document.getElementById('stepperProgressFill');
    if (fill) {
      const pct = ((this.currentStep - 1) / (this.totalSteps - 1)) * 100;
      fill.style.width = `${pct}%`;
    }
  }

  async submitCheckout(isDemoCheckout) {
    const leadName = document.getElementById('checkoutPrimaryName')?.value.trim();
    const leadEmail = document.getElementById('checkoutPrimaryEmail')?.value.trim();
    const leadPhone = document.getElementById('checkoutPrimaryPhone')?.value.trim();
    const notes = document.getElementById('checkoutNotes')?.value.trim() || '';

    if (!leadName || leadName.length < 2) {
      window.showToast('Please enter your primary contact full name.', 'error');
      return;
    }
    if (!leadEmail || !leadEmail.includes('@')) {
      window.showToast('Please enter a valid contact email for booking confirmations.', 'error');
      return;
    }
    if (!leadPhone || leadPhone.length < 6) {
      window.showToast('Please enter a valid phone number.', 'error');
      return;
    }

    const payload = {
      experience: this.state.experience,
      participants_count: this.state.participantsCount,
      participants: this.state.participants,
      booking_date: this.state.bookingDate,
      time_slot: this.state.timeSlot,
      primary_name: leadName,
      primary_email: leadEmail,
      primary_phone: leadPhone,
      notes: notes,
      demo_checkout: isDemoCheckout
    };

    const submitBtn = document.getElementById('btnSubmitStripeCheckout');
    const demoBtn = document.getElementById('btnDemoCheckoutSubmit');
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = 'Connecting to Secure Server...';
    }
    if (demoBtn) {
      demoBtn.disabled = true;
    }

    try {
      const res = await fetch('api/create-checkout.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });

      const data = await res.json();

      if (!res.ok || !data.success) {
        throw new Error(data.error || 'Booking request failed.');
      }

      if (data.mode === 'stripe' && data.checkout_url) {
        // Redirect to verified Stripe Checkout session
        window.location.href = data.checkout_url;
      } else {
        // Demo mode or direct verified response
        window.showToast('Booking successfully confirmed in database!', 'success');
        this.fetchBookingAndShowConfirmation(data.booking_ref);
      }
    } catch (err) {
      console.warn('Booking request failed or running in static mode:', err);
      // If server could not be reached (e.g. running on file:// or static server), provide fallback confirmation
      if (err.message.includes('fetch') || err.message.includes('Failed to fetch') || err.message.includes('NetworkError') || err.message.includes('Booking request failed.')) {
        window.showToast('Note: Server not detected. Confirming in Local Simulation Mode.', 'info');
        const fallbackRef = 'MA-2026-DEMO' + Math.floor(1000 + Math.random() * 9000);
        const exp = this.experiencesConfig[this.state.experience];
        const count = this.state.participantsCount;
        const fallbackBooking = {
          booking_ref: fallbackRef,
          experience_title: exp.title,
          experience_type: this.state.experience,
          duration_hours: exp.duration,
          booking_date: this.state.bookingDate,
          formatted_date: new Date(this.state.bookingDate + 'T00:00:00').toLocaleDateString('en-US', {
            weekday: 'long', month: 'long', day: 'numeric', year: 'numeric'
          }),
          time_slot: this.state.timeSlot,
          participants_count: count,
          price_per_person: exp.price,
          total_price: exp.price * count,
          primary_name: leadName,
          primary_email: leadEmail,
          primary_phone: leadPhone,
          payment_status: 'test_paid',
          payment_method: 'demo_fallback',
          participants: this.state.participants.map(p => ({ full_name: p.name, phone: p.phone }))
        };
        this.state.confirmedBooking = fallbackBooking;
        this.renderConfirmation(fallbackBooking);
        this.goToStep(6);
        return;
      }

      window.showToast(err.message, 'error');
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = `Pay with Stripe Checkout`;
      }
      if (demoBtn) {
        demoBtn.disabled = false;
      }
    }
  }

  async fetchBookingAndShowConfirmation(bookingRef) {
    try {
      const res = await fetch(`api/booking-status.php?ref=${encodeURIComponent(bookingRef)}`);
      const data = await res.json();
      if (data.success && data.booking) {
        this.state.confirmedBooking = data.booking;
        this.renderConfirmation(data.booking);
        this.goToStep(6);
      }
    } catch (err) {
      window.showToast('Confirmed, but error loading ticket: ' + err.message, 'error');
    }
  }

  renderConfirmation(booking) {
    const refElem = document.getElementById('ticketRefCode');
    const serviceElem = document.getElementById('ticketService');
    const dateElem = document.getElementById('ticketDate');
    const timeElem = document.getElementById('ticketTime');
    const guestsElem = document.getElementById('ticketGuests');
    const totalElem = document.getElementById('ticketTotal');
    const primaryElem = document.getElementById('ticketPrimaryContact');
    const rosterList = document.getElementById('ticketRosterList');
    const payStatusElem = document.getElementById('ticketPaymentStatusBadge');

    if (refElem) refElem.textContent = booking.booking_ref;
    if (serviceElem) serviceElem.textContent = booking.experience_title;
    if (dateElem) dateElem.textContent = booking.formatted_date || booking.booking_date;
    if (timeElem) timeElem.textContent = booking.time_slot;
    if (guestsElem) guestsElem.textContent = `${booking.participants_count} Guest${booking.participants_count > 1 ? 's' : ''}`;
    if (totalElem) totalElem.textContent = `$${Number(booking.total_price).toFixed(2)}`;
    if (primaryElem) primaryElem.textContent = `${booking.primary_name} (${booking.primary_email} | ${booking.primary_phone})`;

    if (payStatusElem) {
      if (booking.payment_status === 'paid') {
        payStatusElem.textContent = 'Paid (Verified Stripe)';
        payStatusElem.style.background = 'rgba(16, 185, 129, 0.2)';
        payStatusElem.style.color = '#10b981';
      } else {
        payStatusElem.textContent = 'Confirmed (Test/Demo Mode)';
        payStatusElem.style.background = 'rgba(245, 158, 11, 0.2)';
        payStatusElem.style.color = '#f59e0b';
      }
    }

    if (rosterList && Array.isArray(booking.participants)) {
      rosterList.innerHTML = booking.participants.map(p => `
        <div>• <strong>${this.escapeHtml(p.full_name)}</strong> <span style="color:#94a3b8;">(${this.escapeHtml(p.phone)})</span></div>
      `).join('');
    }
  }

  resetBooking() {
    this.state.participantsCount = 1;
    this.state.participants = [{ name: '', phone: '' }];
    this.state.bookingDate = this.getDefaultDateString();
    this.state.timeSlot = '09:30 AM';
    this.renderParticipantInputs();
    this.renderCalendar();
    this.fetchAvailabilityForCurrentDate();
    this.updateOrderSummary();
    this.goToStep(1);
    const bookingElem = document.getElementById('booking');
    if (bookingElem) {
      bookingElem.scrollIntoView({ behavior: 'smooth' });
    }
  }

  escapeHtml(str) {
    if (!str) return '';
    return str
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }
}

document.addEventListener('DOMContentLoaded', () => {
  window.bookingApp = new BookingFunnel();
});
