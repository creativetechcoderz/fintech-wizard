/**
 * FintechPro Theme – main.js
 * Handles all interactive behaviour.
 */
(function () {
  'use strict';

  /* ── STICKY HEADER ── */
  const header = document.getElementById('fw-header');
  if (header) {
    window.addEventListener('scroll', () => {
      header.classList.toggle('scrolled', window.scrollY > 20);
    }, { passive: true });
  }

  /* ── MOBILE MENU TOGGLE ── */
  const mobBtn  = document.getElementById('fw-mob-btn');
  const mobMenu = document.getElementById('fw-mobile-menu');
  if (mobBtn && mobMenu) {
    mobBtn.addEventListener('click', () => {
      const isOpen = mobMenu.classList.toggle('open');
      mobBtn.classList.toggle('open', isOpen);
      mobBtn.setAttribute('aria-expanded', String(isOpen));
      document.body.style.overflow = isOpen ? 'hidden' : '';
    });
    // Close on outside click
    document.addEventListener('click', (e) => {
      if (mobMenu.classList.contains('open') && !mobMenu.contains(e.target) && !mobBtn.contains(e.target)) {
        mobMenu.classList.remove('open');
        mobBtn.classList.remove('open');
        mobBtn.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
      }
    });
    // Close on ESC
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && mobMenu.classList.contains('open')) {
        mobMenu.classList.remove('open');
        mobBtn.classList.remove('open');
        mobBtn.setAttribute('aria-expanded', 'false');
        document.body.style.overflow = '';
      }
    });
  }

  /* ── SCROLL REVEAL ── */
  const revealEls = document.querySelectorAll('[data-reveal]');
  if (revealEls.length) {
    if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver(entries => {
        entries.forEach(e => {
          if (e.isIntersecting) {
            // Apply transition-delay from CSS custom prop if set
            const d = e.target.style.getPropertyValue('--d');
            if (d) e.target.style.transitionDelay = d;
            e.target.classList.add('on');
            io.unobserve(e.target);
          }
        });
      }, { threshold: 0.08, rootMargin: '0px 0px -28px 0px' });
      revealEls.forEach(el => io.observe(el));
    } else {
      revealEls.forEach(el => el.classList.add('on'));
    }
  }

  /* ── FAQ ACCORDION ── */
  document.querySelectorAll('.fw-faq-q').forEach(q => {
    q.addEventListener('click', () => {
      const item = q.closest('.fw-faq-item');
      const was  = item.classList.contains('open');
      document.querySelectorAll('.fw-faq-item.open').forEach(i => i.classList.remove('open'));
      if (!was) item.classList.add('open');
    });
  });

  /* ── TOPIC STRIP ACTIVE STATE ── */
  document.querySelectorAll('.fw-topic').forEach(t => {
    t.addEventListener('click', () => {
      document.querySelectorAll('.fw-topic').forEach(x => x.classList.remove('active'));
      t.classList.add('active');
    });
  });

  /* ── NEWSLETTER AJAX ── */
  document.querySelectorAll('[data-fw-newsletter]').forEach(form => {
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const input  = form.querySelector('input[type="email"]');
      const btn    = form.querySelector('button[type="submit"]');
      const email  = input ? input.value.trim() : '';
      const nonce  = form.querySelector('[name="fw_nl_nonce"]');

      if (!email) { showToast('Please enter your email address.', 'error'); return; }

      const origText = btn ? btn.textContent : '';
      if (btn) { btn.textContent = 'Subscribing…'; btn.disabled = true; }

      try {
        const data = new FormData();
        data.append('action', 'fw_newsletter');
        data.append('email',  email);
        if (nonce) data.append('nonce', nonce.value);

        const res  = await fetch(window.FW?.ajaxUrl || '/wp-admin/admin-ajax.php', { method: 'POST', body: data });
        const json = await res.json();

        if (json.success) {
          showToast(json.data?.message || "You're subscribed! Check your inbox.", 'success');
          if (input) input.value = '';
        } else {
          showToast(json.data?.message || 'Something went wrong. Please try again.', 'error');
        }
      } catch {
        showToast('Network error. Please try again.', 'error');
      } finally {
        if (btn) { btn.textContent = origText; btn.disabled = false; }
      }
    });
  });

  /* ── TOAST NOTIFICATION ── */
  function showToast(msg, type = 'success') {
    const existing = document.getElementById('fw-toast');
    if (existing) existing.remove();

    const toast = document.createElement('div');
    toast.id = 'fw-toast';
    toast.textContent = msg;
    Object.assign(toast.style, {
      position:      'fixed',
      bottom:        '24px',
      right:         '24px',
      zIndex:        '9999',
      padding:       '12px 20px',
      borderRadius:  '6px',
      fontFamily:    'var(--ff-b, sans-serif)',
      fontSize:      '.82rem',
      fontWeight:    '500',
      color:         type === 'success' ? '#07111e' : '#fff',
      background:    type === 'success' ? '#c9a84c' : '#e04e4e',
      boxShadow:     '0 8px 32px rgba(0,0,0,.5)',
      transform:     'translateY(16px)',
      opacity:       '0',
      transition:    'all .3s ease',
      maxWidth:      '320px',
    });
    document.body.appendChild(toast);
    requestAnimationFrame(() => {
      toast.style.opacity   = '1';
      toast.style.transform = 'translateY(0)';
    });
    setTimeout(() => {
      toast.style.opacity   = '0';
      toast.style.transform = 'translateY(16px)';
      setTimeout(() => toast.remove(), 300);
    }, 4000);
  }

  /* ── SEARCH BUTTON (opens WP search) ── */
  const searchBtn = document.getElementById('fw-search-btn');
  if (searchBtn) {
    searchBtn.addEventListener('click', () => {
      const overlay = document.getElementById('fw-search-overlay');
      if (overlay) {
        overlay.style.display = 'flex';
        const input = overlay.querySelector('input');
        if (input) input.focus();
      } else {
        // Fallback: navigate to search page
        window.location.href = (window.FW?.homeUrl || '/') + '?s=';
      }
    });
  }

  /* ── SMOOTH SCROLL (anchor links) ── */
  document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
      const target = document.querySelector(a.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  /* ── DROPDOWN KEYBOARD ACCESSIBILITY ── */
  document.querySelectorAll('.fw-nav-item').forEach(item => {
    const trigger = item.querySelector('.fw-nav-a');
    const dropdown = item.querySelector('.fw-dropdown');
    if (!trigger || !dropdown) return;

    trigger.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        const isOpen = dropdown.style.opacity === '1';
        dropdown.style.opacity     = isOpen ? '0' : '1';
        dropdown.style.visibility  = isOpen ? 'hidden' : 'visible';
        dropdown.style.transform   = isOpen
          ? 'translateX(-50%) translateY(-4px)'
          : 'translateX(-50%) translateY(0)';
      }
      if (e.key === 'Escape') {
        dropdown.style.opacity    = '0';
        dropdown.style.visibility = 'hidden';
      }
    });
  });

})();
