/**
 * MIAMI AQUA EXPERIENCE - Main Application Script
 */

document.addEventListener('DOMContentLoaded', () => {
  initHeader();
  initMobileNav();
  initFaqAccordion();
  initMediaGuide();
  initAdminInspector();
});

// Toast notification helper
window.showToast = function(message, type = 'info') {
  let container = document.getElementById('toastContainer');
  if (!container) {
    container = document.createElement('div');
    container.id = 'toastContainer';
    container.className = 'toast-container';
    document.body.appendChild(container);
  }

  const toast = document.createElement('div');
  toast.className = `toast toast-${type}`;

  const iconSvg = type === 'error'
    ? '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#ef4444" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>'
    : (type === 'success'
      ? '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#10b981" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>'
      : '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#00f0ff" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>');

  toast.innerHTML = `
    ${iconSvg}
    <div style="flex-grow:1; line-height: 1.4;">${message}</div>
    <button style="background:none; border:none; color:#94a3b8; cursor:pointer; font-size:1.1rem; line-height:1;" onclick="this.parentElement.remove()">&times;</button>
  `;

  container.appendChild(toast);
  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transform = 'translateX(40px)';
    toast.style.transition = 'all 0.3s ease';
    setTimeout(() => toast.remove(), 300);
  }, 4500);
};

// 1. Header Scroll
function initHeader() {
  const header = document.querySelector('.site-header');
  if (!header) return;

  const handleScroll = () => {
    if (window.scrollY > 40) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  };

  window.addEventListener('scroll', handleScroll, { passive: true });
  handleScroll();
}

// 2. Mobile Nav Toggle
function initMobileNav() {
  const toggleBtn = document.querySelector('.mobile-nav-toggle');
  const navLinks = document.querySelector('.nav-links');
  if (!toggleBtn || !navLinks) return;

  toggleBtn.addEventListener('click', () => {
    navLinks.classList.toggle('open');
    const isOpen = navLinks.classList.contains('open');
    toggleBtn.setAttribute('aria-expanded', isOpen);
  });

  // Close nav on click of link
  navLinks.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => {
      navLinks.classList.remove('open');
      toggleBtn.setAttribute('aria-expanded', 'false');
    });
  });
}

// 3. FAQ Accordion
function initFaqAccordion() {
  const faqItems = document.querySelectorAll('.faq-item');
  faqItems.forEach(item => {
    const question = item.querySelector('.faq-question');
    const answer = item.querySelector('.faq-answer');
    if (!question || !answer) return;

    question.addEventListener('click', () => {
      const isActive = item.classList.contains('active');

      // Close all others
      faqItems.forEach(other => {
        other.classList.remove('active');
        const otherAnswer = other.querySelector('.faq-answer');
        if (otherAnswer) otherAnswer.style.maxHeight = null;
      });

      if (!isActive) {
        item.classList.add('active');
        answer.style.maxHeight = answer.scrollHeight + 'px';
      }
    });
  });
}

// 4. Media Asset Insertion Helper (Guidance Modal)
function initMediaGuide() {
  const guideModal = document.getElementById('mediaGuideModal');
  const openButtons = document.querySelectorAll('.open-media-guide-btn');
  const closeButtons = document.querySelectorAll('.close-media-guide-btn');

  if (!guideModal) return;

  openButtons.forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      guideModal.style.display = 'flex';
    });
  });

  closeButtons.forEach(btn => {
    btn.addEventListener('click', () => {
      guideModal.style.display = 'none';
    });
  });

  guideModal.addEventListener('click', (e) => {
    if (e.target === guideModal) {
      guideModal.style.display = 'none';
    }
  });
}

// 5. Admin DB Inspector Modal
function initAdminInspector() {
  const modal = document.getElementById('adminInspectorModal');
  const openBtn = document.getElementById('openAdminInspectorBtn');
  const closeBtn = document.getElementById('closeAdminInspectorBtn');
  const refreshBtn = document.getElementById('refreshAdminDataBtn');
  const clearTestBtn = document.getElementById('clearTestBookingsBtn');
  const contentArea = document.getElementById('adminTableBody');

  if (!modal || !openBtn) return;

  const loadData = async () => {
    if (!contentArea) return;
    contentArea.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:20px; color:#94a3b8;">Loading records from database...</td></tr>';
    try {
      const res = await fetch('api/admin-bookings.php');
      const data = await res.json();
      if (!data.success) {
        contentArea.innerHTML = `<tr><td colspan="6" style="color:#ef4444; padding:20px;">Error: ${data.error}</td></tr>`;
        return;
      }

      document.getElementById('adminDriverBadge').textContent = data.driver.toUpperCase();
      document.getElementById('adminTotalBookings').textContent = data.stats.total_bookings;
      document.getElementById('adminConfirmedBookings').textContent = data.stats.confirmed;
      document.getElementById('adminTotalRevenue').textContent = '$' + Number(data.stats.total_revenue).toLocaleString();

      if (data.bookings.length === 0) {
        contentArea.innerHTML = '<tr><td colspan="6" style="text-align:center; padding:20px; color:#94a3b8;">No bookings recorded yet in persistent database.</td></tr>';
        return;
      }

      contentArea.innerHTML = data.bookings.map(b => `
        <tr style="border-bottom: 1px solid rgba(255,255,255,0.06);">
          <td style="padding: 12px; font-family: monospace; color: #00f0ff; font-weight: bold;">${b.booking_ref}</td>
          <td style="padding: 12px;">${b.experience_title}</td>
          <td style="padding: 12px;">${b.booking_date} (${b.time_slot})</td>
          <td style="padding: 12px;">${b.participants_count} guest(s)</td>
          <td style="padding: 12px; font-weight: bold;">$${Number(b.total_price).toFixed(2)}</td>
          <td style="padding: 12px;">
            <span style="display:inline-block; padding: 3px 8px; border-radius: 4px; font-size: 0.75rem; text-transform: uppercase; font-weight: bold; background: ${b.status === 'confirmed' ? 'rgba(16,185,129,0.2); color:#10b981;' : 'rgba(245,158,11,0.2); color:#f59e0b;'}">
              ${b.status} (${b.payment_status})
            </span>
          </td>
        </tr>
      `).join('');
    } catch (err) {
      contentArea.innerHTML = `<tr><td colspan="6" style="color:#ef4444; padding:20px;">Fetch error: ${err.message}</td></tr>`;
    }
  };

  openBtn.addEventListener('click', (e) => {
    e.preventDefault();
    modal.style.display = 'flex';
    loadData();
  });

  if (closeBtn) {
    closeBtn.addEventListener('click', () => { modal.style.display = 'none'; });
  }

  if (refreshBtn) {
    refreshBtn.addEventListener('click', loadData);
  }

  if (clearTestBtn) {
    clearTestBtn.addEventListener('click', async () => {
      if (confirm('Clear all demo test bookings from the database?')) {
        try {
          const res = await fetch('api/admin-bookings.php?action=clear_test');
          const data = await res.json();
          if (data.success) {
            window.showToast('Test bookings cleared', 'success');
            loadData();
            // Refresh calendar slots if booking flow is open
            if (window.bookingApp) {
              window.bookingApp.fetchAvailabilityForCurrentDate();
            }
          }
        } catch (e) {
          window.showToast('Failed to clear: ' + e.message, 'error');
        }
      }
    });
  }

  modal.addEventListener('click', (e) => {
    if (e.target === modal) modal.style.display = 'none';
  });
}
