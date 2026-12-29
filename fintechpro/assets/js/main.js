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
        const hp = form.querySelector('[name="fw_hp_website"]');
        if (hp) data.append('fw_hp_website', hp.value);

        const res  = await fetch(window.FW?.ajaxUrl || '/wp-admin/admin-ajax.php', { method: 'POST', body: data });
        const json = await res.json();

        if (json.success) {
          showToast(json.data?.message || "Thanks! You're on the list.", 'success');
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

  /* ── CRYPTO PRICES (ticker + sidebar widget) ──
     Pages may be served from the page cache, so the prices in the HTML can
     be old. Fetch current ones from the theme's REST endpoint, which caches
     CoinGecko data server-side for a few minutes. If nothing loads, any bar
     that has no prices stays hidden — no made-up numbers are ever shown. */
  const ticker = document.querySelector('[data-fw-ticker]');
  const market = document.querySelector('[data-fw-market]');
  if ((ticker || market) && window.FW?.pricesUrl) {
    const fmtPrice = p => {
      const opts = p >= 1000 ? { maximumFractionDigits: 0 }
                 : p >= 1    ? { minimumFractionDigits: 2, maximumFractionDigits: 2 }
                 :             { minimumFractionDigits: 4, maximumFractionDigits: 4 };
      return '$' + p.toLocaleString('en-US', opts);
    };
    const fmtChange = c => (c === null || c === undefined) ? ['', 'flat']
      : [(c >= 0 ? '▲ ' : '▼ ') + Math.abs(c).toFixed(1) + '%', c >= 0 ? 'up' : 'dn'];
    const el = (tag, cls, text) => {
      const n = document.createElement(tag);
      if (cls) n.className = cls;
      if (text !== undefined) n.textContent = text;
      return n;
    };
    const fmtTime = ts => {
      const d = new Date(ts * 1000);
      return String(d.getUTCHours()).padStart(2, '0') + ':' + String(d.getUTCMinutes()).padStart(2, '0') + ' UTC';
    };

    const render = data => {
      if (!data || !Array.isArray(data.items) || !data.items.length) return;
      if (ticker) {
        const track = ticker.querySelector('[data-fw-ticker-track]');
        track.replaceChildren();
        for (let r = 0; r < 2; r++) {   // two copies for a seamless loop
          data.items.forEach(i => {
            const item = el('div', 'fw-ticker-item');
            const [chg, dir] = fmtChange(i.change);
            item.append(el('span', 'fw-t-sym', i.sym), el('span', 'fw-t-val', fmtPrice(i.price)));
            if (chg) item.append(el('span', 'fw-' + dir, chg));
            track.append(item);
          });
        }
        const upd = ticker.querySelector('[data-fw-ticker-updated]');
        if (upd) upd.textContent = 'CoinGecko · ' + fmtTime(data.updated);
        ticker.hidden = false;
      }
      if (market) {
        const rows = market.querySelector('[data-fw-market-rows]');
        rows.replaceChildren();
        data.items.slice(0, 5).forEach(i => {
          const [chg, dir] = fmtChange(i.change);
          const row = el('div', 'fw-mkt-row');
          const left = el('div'), right = el('div');
          left.append(el('div', 'fw-mkt-sym', i.sym), el('div', 'fw-mkt-name', i.name));
          right.append(el('div', 'fw-mkt-price', fmtPrice(i.price)), el('div', 'fw-mkt-chg ' + dir, chg));
          row.append(left, right);
          rows.append(row);
        });
        const upd = market.querySelector('[data-fw-market-updated]');
        if (upd) upd.textContent = fmtTime(data.updated);
        market.hidden = false;
      }
    };

    const load = () => fetch(window.FW.pricesUrl, { credentials: 'omit' })
      .then(r => r.ok ? r.json() : null)
      .then(render)
      .catch(() => {});
    load();
    setInterval(() => { if (!document.hidden) load(); }, 5 * 60 * 1000);
  }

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
