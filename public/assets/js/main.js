/* James Tech — frontend behaviours */

(function () {
  'use strict';

  // --- Initialise AOS -----------------------------------------------------
  if (window.AOS) {
    window.AOS.init({
      duration: 700,
      easing:   'ease-out-cubic',
      once:     true,
      offset:   60,
    });
  }

  // --- Sticky nav shadow --------------------------------------------------
  const header = document.getElementById('site-header');
  if (header) {
    const onScroll = () => header.classList.toggle('scrolled', window.scrollY > 8);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  // --- Mobile menu toggle -------------------------------------------------
  const menuToggle = document.getElementById('menu-toggle');
  const mobileMenu = document.getElementById('mobile-menu');
  if (menuToggle && mobileMenu) {
    menuToggle.addEventListener('click', () => {
      const expanded = menuToggle.getAttribute('aria-expanded') === 'true';
      menuToggle.setAttribute('aria-expanded', String(!expanded));
      mobileMenu.classList.toggle('hidden');
    });
  }

  // --- Theme toggle -------------------------------------------------------
  const themeToggle = document.getElementById('theme-toggle');
  if (themeToggle) {
    themeToggle.addEventListener('click', () => {
      const isDark = document.documentElement.classList.toggle('dark');
      document.documentElement.dataset.theme = isDark ? 'dark' : 'light';
      document.cookie = 'theme=' + (isDark ? 'dark' : 'light') +
        '; Max-Age=' + (60 * 60 * 24 * 365) + '; Path=/; SameSite=Lax';
    });
  }

  // --- Animated stats counter --------------------------------------------
  const animateCount = (el) => {
    const target = parseFloat(el.dataset.target || '0');
    const suffix = el.dataset.suffix || '';
    const dur    = parseInt(el.dataset.duration || '1500', 10);
    const start  = performance.now();
    const step   = (now) => {
      const t = Math.min(1, (now - start) / dur);
      const v = Math.floor(target * (1 - Math.pow(1 - t, 3)));
      el.textContent = v.toLocaleString() + suffix;
      if (t < 1) requestAnimationFrame(step);
      else el.textContent = target.toLocaleString() + suffix;
    };
    requestAnimationFrame(step);
  };

  const stats = document.querySelectorAll('[data-counter]');
  if (stats.length && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((ent) => {
        if (ent.isIntersecting) {
          animateCount(ent.target);
          io.unobserve(ent.target);
        }
      });
    }, { threshold: 0.4 });
    stats.forEach((el) => io.observe(el));
  } else {
    stats.forEach(animateCount);
  }

  // --- Project filters ----------------------------------------------------
  const chips = document.querySelectorAll('[data-filter]');
  const items = document.querySelectorAll('[data-project]');
  if (chips.length && items.length) {
    chips.forEach((chip) => {
      chip.addEventListener('click', () => {
        chips.forEach((c) => c.classList.remove('is-active'));
        chip.classList.add('is-active');
        const f = chip.dataset.filter || 'all';
        items.forEach((item) => {
          const tag = item.dataset.project || '';
          const show = f === 'all' || tag === f;
          item.style.display = show ? '' : 'none';
          if (show) {
            item.style.animation = 'none';
            void item.offsetWidth;
            item.style.animation = 'slideUp .5s ease-out both';
          }
        });
      });
    });
  }

  // --- Testimonials: auto-advance slider ---------------------------------
  const track = document.querySelector('.testimonial-track');
  if (track) {
    let idx = 0;
    const scrollNext = () => {
      const cards = track.querySelectorAll('.testimonial-card');
      if (!cards.length) return;
      idx = (idx + 1) % cards.length;
      cards[idx].scrollIntoView({ behavior: 'smooth', inline: 'start', block: 'nearest' });
    };
    let timer = setInterval(scrollNext, 6000);
    track.addEventListener('pointerdown', () => {
      clearInterval(timer);
      timer = setInterval(scrollNext, 9000);
    });
  }

  // --- Smooth anchors -----------------------------------------------------
  document.querySelectorAll('a[href^="#"]').forEach((a) => {
    a.addEventListener('click', (e) => {
      const id = a.getAttribute('href');
      if (!id || id === '#') return;
      const target = document.querySelector(id);
      if (!target) return;
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  });

  // --- Year (if present) --------------------------------------------------
  document.querySelectorAll('[data-year]').forEach((el) => {
    el.textContent = String(new Date().getFullYear());
  });
})();
