(function () {
  const data = window.KAVEESHA_DATA || { hairstyles: [], packages: [], services: [], stylists: [], slots: [] };

  const HAIR_COLORS = [
    { name: 'Natural Black', hex: '#171717' },
    { name: 'Espresso Brown', hex: '#3B251A' },
    { name: 'Caramel Brown', hex: '#7A5236' },
    { name: 'Ash Blonde', hex: '#D7B36A' },
    { name: 'Ash Grey', hex: '#8F9399' },
    { name: 'Copper Auburn', hex: '#B4532A' },
    { name: 'Burgundy', hex: '#5D192B' },
  ];

  const FACE_GUIDANCE = {
    oval: 'Balanced proportions suit almost any cut—both structured fades and soft layers.',
    round: 'Styles with top volume, angles, or vertical layers elongate and define facial contours.',
    square: 'Textured crops, side parts, and soft curtain layers soften strong jawlines.',
    heart: 'Chin-length bobs, side-swept bangs, and balanced volume add harmony around the jawline.',
    diamond: 'Fringes, textured tops, and layered silhouettes complement prominent cheekbones.',
    oblong: 'Medium-length layers, crops, and side-swept framing balance facial length.',
  };

  const state = {
    studio: {
      gender: 'men',
      hairstyleId: data.hairstyles[0]?.id || '',
      hairColor: HAIR_COLORS[0],
      faceShape: 'oval',
      preferredLength: 'any',
      lowMaint: false,
    },
    booking: {
      step: 1,
      serviceId: '',
      hairstyleId: '',
      hairColor: 'Natural Black',
      stylistId: data.stylists[0]?.id || '',
      date: new Date(Date.now() + 86400000).toISOString().slice(0, 10),
      timeSlot: '',
      submitting: false,
    },
  };

  function toast(msg) {
    const box = document.getElementById('toast-container');
    if (!box) return;
    const el = document.createElement('div');
    el.className = 'toast';
    el.textContent = msg;
    box.appendChild(el);
    setTimeout(() => el.remove(), 3500);
  }

  function formatLkr(n) {
    return 'LKR ' + Number(n || 0).toLocaleString('en-LK');
  }

  // Transparent-to-Solid Header on Scroll
  const header = document.getElementById('site-header');
  const syncHeader = () => {
    if (!header) return;
    const isHome = window.location.pathname === '/' || window.location.pathname === '/index.php';
    header.classList.toggle('scrolled', !isHome || window.scrollY > 40);
  };
  window.addEventListener('scroll', syncHeader, { passive: true });
  syncHeader();

  // Mobile Menu
  const drawer = document.getElementById('mobile-drawer');
  document.getElementById('mobile-menu-open')?.addEventListener('click', () => drawer?.classList.add('open'));
  document.getElementById('mobile-menu-close')?.addEventListener('click', () => drawer?.classList.remove('open'));
  document.querySelectorAll('.mobile-nav-link').forEach((a) =>
    a.addEventListener('click', () => drawer?.classList.remove('open'))
  );

  // Apple-Style Reversible Scroll Motion + Staggered Grid Cards + Parallax
  const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Automatically tag cards & grids for staggered spring reveal
  document.querySelectorAll('.trending-grid, .services-grid, .colours-grid, .trust-grid, .stylists-grid').forEach((grid) => {
    Array.from(grid.children).forEach((child, idx) => {
      child.classList.add('reveal');
      child.style.setProperty('--stagger-delay', `${(idx % 6) * 70}ms`);
    });
  });

  if (!prefersReduced) {
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((e) => {
          if (e.isIntersecting) {
            e.target.classList.remove('exit-top');
            e.target.classList.add('visible');
          } else {
            e.target.classList.remove('visible');
            if (e.boundingClientRect.top < 0) {
              e.target.classList.add('exit-top');
            } else {
              e.target.classList.remove('exit-top');
            }
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
    );
    document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));

    // Subtle 60fps GPU Parallax on Hero Video & About Image
    const heroVideo = document.querySelector('.hero-bg-video');
    const aboutImg = document.querySelector('.about-image-wrap img');
    let ticking = false;

    window.addEventListener('scroll', () => {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(() => {
        const y = window.scrollY;
        if (heroVideo && y < window.innerHeight * 1.2) {
          heroVideo.style.transform = `translate3d(0, ${Math.round(y * 0.14)}px, 0) scale(1.04)`;
        }
        if (aboutImg) {
          const rect = aboutImg.getBoundingClientRect();
          if (rect.top < window.innerHeight && rect.bottom > 0) {
            const offset = (rect.top - window.innerHeight * 0.5) * 0.06;
            aboutImg.style.transform = `translate3d(0, ${offset.toFixed(1)}px, 0) scale(1.03)`;
          }
        }
        ticking = false;
      });
    }, { passive: true });
  } else {
    document.querySelectorAll('.reveal').forEach((el) => el.classList.add('visible'));
  }

  // Smooth Back-to-Top Button & Calm ScrollSpy
  const scrollTopBtn = document.getElementById('scroll-top-btn');
  const spySections = ['home', 'services']
    .map((id) => document.getElementById(id))
    .filter(Boolean);

  window.addEventListener('scroll', () => {
    if (scrollTopBtn) scrollTopBtn.classList.toggle('show', window.scrollY > 420);
    if (spySections.length) {
      const y = window.scrollY + 140;
      let current = 'home';
      spySections.forEach((sec) => {
        if (y >= sec.offsetTop) current = sec.id;
      });
      document.querySelectorAll('.nav-links .nav-link').forEach((link) => {
        const href = link.getAttribute('href') || '';
        if (href.startsWith('/#')) {
          link.classList.toggle('active', href === `/#${current}`);
        }
      });
    }
  }, { passive: true });

  scrollTopBtn?.addEventListener('click', () => {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });

  // Trending Hairstyles Horizontal Scroll, Filter & Selection
  const trendTrack = document.getElementById('trending-carousel');
  document.getElementById('trend-scroll-left')?.addEventListener('click', () => {
    trendTrack?.scrollBy({ left: -320, behavior: 'smooth' });
  });
  document.getElementById('trend-scroll-right')?.addEventListener('click', () => {
    trendTrack?.scrollBy({ left: 320, behavior: 'smooth' });
  });

  document.querySelectorAll('[data-trend-card]').forEach((card) =>
    card.addEventListener('click', (e) => {
      if (e.target.closest('button')) return;
      document.querySelectorAll('[data-trend-card]').forEach((c) => c.classList.remove('selected'));
      card.classList.add('selected');
      selectStyleInStudio(card.getAttribute('data-trend-card'), false);
    })
  );

  document.querySelectorAll('[data-trend-filter]').forEach((btn) =>
    btn.addEventListener('click', () => {
      document.querySelectorAll('[data-trend-filter]').forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      const g = btn.getAttribute('data-trend-filter');
      document.querySelectorAll('[data-trend-gender]').forEach((card) => {
        card.style.display = g === 'all' || card.getAttribute('data-trend-gender') === g ? '' : 'none';
      });
      if (trendTrack) trendTrack.scrollLeft = 0;
    })
  );

  // Hair Colour Bar Filters, Preview & Book Actions
  document.querySelectorAll('[data-col-filter]').forEach((btn) =>
    btn.addEventListener('click', () => {
      document.querySelectorAll('[data-col-filter]').forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      const f = btn.getAttribute('data-col-filter');
      document.querySelectorAll('[data-col-tone]').forEach((card) => {
        const tone = card.getAttribute('data-col-tone');
        const stock = card.getAttribute('data-col-stock');
        const show = f === 'all' || (f === 'in' && stock === 'in') || tone === f;
        card.style.display = show ? '' : 'none';
      });
    })
  );

  function bookHairColour(name) {
    const apptSection = document.getElementById('appointment');
    if (!apptSection) {
      sessionStorage.setItem('aurelia_prefill_colour', name);
      window.location.href = '/#appointment';
      return;
    }
    state.booking.serviceId = 'srv-hair-colouring';
    state.booking.hairColor = name;
    state.booking.step = 3;
    syncBookingUI();
    apptSection.scrollIntoView({ behavior: 'smooth' });
    toast(`${name} Hair Colouring added to your appointment.`);
  }

  if (window.AureliaColourPreview) {
    window.AureliaColourPreview.onBookShade = (shade) => bookHairColour(shade.name);
  }

  document.querySelectorAll('[data-preview-colour]').forEach((btn) =>
    btn.addEventListener('click', () => {
      const name = btn.getAttribute('data-preview-colour') || 'Espresso Brown';
      if (window.AureliaColourPreview) {
        window.AureliaColourPreview.open(name);
      }
    })
  );

  document.querySelectorAll('[data-book-colour]').forEach((btn) =>
    btn.addEventListener('click', () => bookHairColour(btn.getAttribute('data-book-colour')))
  );

  // Service Category Filters
  document.querySelectorAll('[data-srv-cat]').forEach((btn) =>
    btn.addEventListener('click', () => {
      document.querySelectorAll('[data-srv-cat]').forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      const cat = btn.getAttribute('data-srv-cat');
      document.querySelectorAll('[data-srv-group]').forEach((card) => {
        card.style.display = cat === 'all' || card.getAttribute('data-srv-group') === cat ? '' : 'none';
      });
    })
  );

  // Trending 5-Card Actions
  document.querySelectorAll('[data-try-style]').forEach((btn) =>
    btn.addEventListener('click', () => selectStyleInStudio(btn.getAttribute('data-try-style'), true))
  );

  document.querySelectorAll('[data-book-style]').forEach((btn) =>
    btn.addEventListener('click', () => {
      const id = btn.getAttribute('data-book-style');
      const hs = data.hairstyles.find((x) => x.id === id);
      if (!hs) return;
      state.booking.hairstyleId = hs.id;
      state.booking.serviceId = hs.gender === 'men' ? 'srv-mens-haircut' : 'srv-womens-haircut';
      state.booking.step = 3;
      syncBookingUI();
      document.getElementById('appointment')?.scrollIntoView({ behavior: 'smooth' });
      toast(`${hs.name} added to your appointment.`);
    })
  );

  // Virtual Try-On Studio
  const studio3D = document.getElementById('studio-canvas') ? new window.KaveeshaStudio3D('studio-canvas') : null;

  function selectStyleInStudio(id, scrollToStudio = false) {
    const hs = data.hairstyles.find((h) => h.id === id);
    if (!hs) return;
    state.studio.gender = hs.gender;
    state.studio.hairstyleId = hs.id;

    document.querySelectorAll('[data-studio-gender]').forEach((b) =>
      b.classList.toggle('active', b.getAttribute('data-studio-gender') === hs.gender)
    );

    if (studio3D) {
      studio3D.setState({
        gender: hs.gender,
        preset: hs.preset_3d,
        hairColor: state.studio.hairColor.hex,
        faceShape: state.studio.faceShape,
      });
    }

    renderStudioThumbnails();
    renderStudioDetails();
    if (scrollToStudio) {
      document.getElementById('studio')?.scrollIntoView({ behavior: 'smooth' });
    }
  }

  function renderStudioThumbnails() {
    const wrap = document.getElementById('studio-thumbs');
    if (!wrap) return;
    const filtered = data.hairstyles.filter((h) => h.gender === state.studio.gender);
    wrap.innerHTML = filtered.map((h) => `
      <button type="button" class="studio-thumb ${h.id === state.studio.hairstyleId ? 'active' : ''}" data-st-id="${h.id}">
        <span class="studio-thumb-name">${h.name}</span>
        <span class="studio-thumb-price">${formatLkr(h.price_lkr)} · ${h.duration_min}m</span>
      </button>
    `).join('');
    wrap.querySelectorAll('[data-st-id]').forEach((b) =>
      b.addEventListener('click', () => selectStyleInStudio(b.getAttribute('data-st-id'), false))
    );
  }

  function renderStudioDetails() {
    const hs = data.hairstyles.find((h) => h.id === state.studio.hairstyleId);
    if (!hs) return;
    const box = document.getElementById('studio-selected-info');
    if (!box) return;
    box.innerHTML = `
      <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:0.5rem;">
        <div>
          <span style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.12em;color:var(--gold-hover);font-weight:700;">Selected Style</span>
          <h3 style="font-family:var(--font-serif);font-size:1.4rem;margin:0.15rem 0;">${hs.name}</h3>
        </div>
        <span class="price-tag">${formatLkr(hs.price_lkr)}</span>
      </div>
      <p style="font-size:0.84rem;color:var(--text-muted);margin:0.35rem 0 0.65rem;">${hs.description}</p>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:0.4rem;font-size:0.8rem;color:var(--text-muted);">
        <div><strong style="color:var(--text-primary);">Duration:</strong> ${hs.duration_min} mins</div>
        <div><strong style="color:var(--text-primary);">Upkeep:</strong> ${hs.maintenance}</div>
        <div style="grid-column:1/-1;"><strong style="color:var(--text-primary);">Shade:</strong> ${state.studio.hairColor.name}</div>
      </div>
    `;
  }

  function renderRecommendations() {
    const listEl = document.getElementById('studio-recommendations');
    const guideEl = document.getElementById('face-shape-guidance');
    if (!listEl || !guideEl) return;
    guideEl.textContent = FACE_GUIDANCE[state.studio.faceShape] || '';

    const scored = data.hairstyles
      .filter((h) => h.gender === state.studio.gender)
      .map((h) => {
        let s = 0;
        if (h.face_shapes.includes(state.studio.faceShape)) s += 50;
        if (state.studio.preferredLength === 'any' || h.length === state.studio.preferredLength) s += 25;
        if (state.studio.lowMaint && h.maintenance === 'Low') s += 20;
        return { h, s };
      })
      .sort((a, b) => b.s - a.s)
      .slice(0, 3);

    listEl.innerHTML = scored.map(({ h }) => `
      <button type="button" class="pill-btn" style="font-size:0.76rem;padding:0.35rem 0.75rem;" data-rec-pick="${h.id}">${h.name}</button>
    `).join('');
    listEl.querySelectorAll('[data-rec-pick]').forEach((b) =>
      b.addEventListener('click', () => selectStyleInStudio(b.getAttribute('data-rec-pick'), false))
    );
  }

  const hairSwatchWrap = document.getElementById('hair-color-swatches');
  if (hairSwatchWrap) {
    hairSwatchWrap.innerHTML = HAIR_COLORS.map((c, i) => `
      <button type="button" class="swatch-btn ${i === 0 ? 'active' : ''}" style="background:${c.hex};" title="${c.name}" data-hair-color="${c.name}"></button>
    `).join('');
    hairSwatchWrap.querySelectorAll('[data-hair-color]').forEach((btn) =>
      btn.addEventListener('click', () => {
        hairSwatchWrap.querySelectorAll('.swatch-btn').forEach((b) => b.classList.remove('active'));
        btn.classList.add('active');
        const col = HAIR_COLORS.find((x) => x.name === btn.getAttribute('data-hair-color'));
        if (col) {
          state.studio.hairColor = col;
          studio3D?.setState({ hairColor: col.hex });
          renderStudioDetails();
        }
      })
    );
  }

  document.querySelectorAll('[data-studio-gender]').forEach((btn) =>
    btn.addEventListener('click', () => {
      const g = btn.getAttribute('data-studio-gender');
      state.studio.gender = g;
      const first = data.hairstyles.find((h) => h.gender === g);
      if (first) selectStyleInStudio(first.id, false);
      renderRecommendations();
    })
  );

  document.getElementById('studio-face-shape')?.addEventListener('change', (e) => {
    state.studio.faceShape = e.target.value;
    studio3D?.setState({ faceShape: e.target.value });
    renderRecommendations();
  });
  document.getElementById('studio-pref-length')?.addEventListener('change', (e) => {
    state.studio.preferredLength = e.target.value;
    renderRecommendations();
  });
  document.getElementById('studio-low-maint')?.addEventListener('change', (e) => {
    state.studio.lowMaint = e.target.checked;
    renderRecommendations();
  });

  document.querySelectorAll('[data-camera-view]').forEach((btn) =>
    btn.addEventListener('click', () => studio3D?.setView(btn.getAttribute('data-camera-view')))
  );

  document.getElementById('studio-compare-split')?.addEventListener('input', (e) => {
    studio3D?.setState({ compareSplit: Number(e.target.value) });
  });
  document.getElementById('studio-scale-adj')?.addEventListener('input', (e) => {
    studio3D?.setState({ scaleAdj: Number(e.target.value) });
  });
  document.getElementById('studio-offset-y')?.addEventListener('input', (e) => {
    studio3D?.setState({ offsetY: Number(e.target.value) });
  });
  document.getElementById('studio-angle-adj')?.addEventListener('input', (e) => {
    studio3D?.setState({ angleDeg: Number(e.target.value) });
  });

  document.getElementById('studio-reset')?.addEventListener('click', () => {
    state.studio.hairColor = HAIR_COLORS[0];
    state.studio.faceShape = 'oval';
    const first = data.hairstyles.find((h) => h.gender === state.studio.gender);
    if (first) selectStyleInStudio(first.id, false);
    studio3D?.setState({
      autoRotate: false,
      customPhotoUrl: null,
      compareSplit: 0,
      scaleAdj: 1,
      offsetY: 0,
      angleDeg: 0,
      hairColor: HAIR_COLORS[0].hex,
      faceShape: 'oval',
    });
    ['studio-compare-split', 'studio-offset-y', 'studio-angle-adj'].forEach((id) => {
      const el = document.getElementById(id);
      if (el) el.value = '0';
    });
    const sc = document.getElementById('studio-scale-adj');
    if (sc) sc.value = '1';
    toast('Virtual Try-On Studio reset.');
  });

  document.getElementById('studio-book-look')?.addEventListener('click', () => {
    const hs = data.hairstyles.find((h) => h.id === state.studio.hairstyleId);
    if (!hs) return;
    state.booking.hairstyleId = hs.id;
    state.booking.hairColor = state.studio.hairColor.name;
    state.booking.serviceId = hs.gender === 'men' ? 'srv-mens-haircut' : 'srv-womens-haircut';
    state.booking.step = 3;
    syncBookingUI();
    document.getElementById('appointment')?.scrollIntoView({ behavior: 'smooth' });
    toast(`Transferred ${hs.name} (${state.studio.hairColor.name}) to booking.`);
  });

  // Photo Upload Modal
  document.getElementById('open-photo-upload')?.addEventListener('click', () => {
    document.getElementById('photo-modal')?.classList.add('open');
  });
  document.querySelectorAll('[data-close-modal]').forEach((b) =>
    b.addEventListener('click', () => b.closest('.modal-backdrop')?.classList.remove('open'))
  );

  const photoInput = document.getElementById('customer-photo-input');
  const photoPreview = document.getElementById('customer-photo-preview');
  photoInput?.addEventListener('change', (e) => {
    const file = e.target.files?.[0];
    if (!file) return;
    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
      toast('Please upload JPG, PNG, or WebP.');
      return;
    }
    if (file.size > 5 * 1024 * 1024) {
      toast('File too large (max 5 MB).');
      return;
    }
    const reader = new FileReader();
    reader.onload = () => {
      if (photoPreview) {
        photoPreview.src = reader.result;
        photoPreview.style.display = 'block';
      }
      studio3D?.setState({ customPhotoUrl: reader.result });
      document.getElementById('photo-modal')?.classList.remove('open');
      toast('Your photo is loaded in the Try-On Studio. Adjust Scale & Pos Y to align.');
    };
    reader.readAsDataURL(file);
  });

  // Services & Stylists Actions
  document.querySelectorAll('[data-book-service]').forEach((btn) =>
    btn.addEventListener('click', () => {
      state.booking.serviceId = btn.getAttribute('data-book-service');
      state.booking.step = 2;
      syncBookingUI();
      document.getElementById('appointment')?.scrollIntoView({ behavior: 'smooth' });
      toast('Service added to your booking.');
    })
  );

  document.querySelectorAll('[data-book-stylist]').forEach((btn) =>
    btn.addEventListener('click', () => {
      state.booking.stylistId = btn.getAttribute('data-book-stylist');
      state.booking.step = 4;
      syncBookingUI();
      document.getElementById('appointment')?.scrollIntoView({ behavior: 'smooth' });
      toast('Stylist selected! Choose your date and time slot.');
    })
  );

  // Reviews Carousel
  const reviewsTrack = document.getElementById('reviews-track');
  let reviewIdx = 0;
  function updateReviewCarousel() {
    if (!reviewsTrack) return;
    const cards = reviewsTrack.querySelectorAll('.review-slide');
    cards.forEach((c, i) => {
      c.style.display = i === reviewIdx ? 'block' : 'none';
    });
  }
  document.getElementById('review-prev')?.addEventListener('click', () => {
    const total = reviewsTrack?.querySelectorAll('.review-slide').length || 1;
    reviewIdx = (reviewIdx - 1 + total) % total;
    updateReviewCarousel();
  });
  document.getElementById('review-next')?.addEventListener('click', () => {
    const total = reviewsTrack?.querySelectorAll('.review-slide').length || 1;
    reviewIdx = (reviewIdx + 1) % total;
    updateReviewCarousel();
  });
  updateReviewCarousel();

  // Friendly Upcoming Date Strip + Booked Dates & Time Slots
  async function refreshDateStrip() {
    const strip = document.getElementById('booking-date-strip');
    if (!strip) return;
    let bookedMap = {};
    if (state.booking.stylistId) {
      try {
        const res = await fetch(`/api/booked-dates?stylist_id=${encodeURIComponent(state.booking.stylistId)}`);
        const json = await res.json();
        bookedMap = json.dates || {};
      } catch (_) {}
    }

    const chips = [];
    for (let i = 0; i < 14; i++) {
      const d = new Date(Date.now() + i * 86400000);
      const iso = d.toISOString().slice(0, 10);
      const day = d.toLocaleDateString('en-US', { weekday: 'short' });
      const num = d.toLocaleDateString('en-US', { day: 'numeric', month: 'short' });
      const info = bookedMap[iso];
      const isFull = info && info.booked >= info.total;
      const isPartial = info && info.booked > 0 && !isFull;
      const isSelected = state.booking.date === iso;

      const statusText = isFull ? 'Full' : (isPartial ? `${info.booked} Booked` : 'Open');
      chips.push(`
        <button type="button" class="date-chip ${isSelected ? 'active' : ''} ${isFull ? 'full' : (isPartial ? 'partial' : '')}" ${isFull ? 'disabled' : ''} data-date-pick="${iso}">
          <span class="date-chip-day">${day}</span>
          <span class="date-chip-num">${num}</span>
          <span class="date-chip-status">${statusText}</span>
        </button>
      `);
    }
    strip.innerHTML = chips.join('');
    strip.querySelectorAll('[data-date-pick]').forEach((b) =>
      b.addEventListener('click', () => {
        state.booking.date = b.getAttribute('data-date-pick');
        state.booking.timeSlot = '';
        const dateInp = document.getElementById('bk-date');
        if (dateInp) dateInp.value = state.booking.date;
        refreshDateStrip();
        refreshAvailableSlots();
        renderBookingSummary();
      })
    );
  }

  async function refreshAvailableSlots() {
    const wrap = document.getElementById('booking-slots-grid');
    if (!wrap) return;
    let booked = [];
    if (state.booking.stylistId && state.booking.date) {
      try {
        const res = await fetch(`/api/availability?stylist_id=${encodeURIComponent(state.booking.stylistId)}&date=${encodeURIComponent(state.booking.date)}`);
        const json = await res.json();
        booked = json.booked_slots || [];
      } catch (_) {}
    }

    wrap.innerHTML = data.slots.map((s) => {
      const isBooked = booked.includes(s.slot_label);
      const isSelected = state.booking.timeSlot === s.slot_label;
      return `
        <button type="button" class="slot-card-btn ${isSelected ? 'active' : ''} ${isBooked ? 'booked' : ''}" ${isBooked ? 'disabled' : ''} data-slot-pick="${s.slot_label}">
          <span class="slot-card-time">${s.slot_label}</span>
          <span class="slot-card-badge">${isBooked ? 'Already Booked' : (isSelected ? 'Selected' : 'Available')}</span>
        </button>`;
    }).join('');

    wrap.querySelectorAll('[data-slot-pick]').forEach((b) =>
      b.addEventListener('click', () => {
        state.booking.timeSlot = b.getAttribute('data-slot-pick');
        refreshAvailableSlots();
        renderBookingSummary();
      })
    );
  }

  function computeTotals() {
    const srv = data.services.find((s) => s.id === state.booking.serviceId);
    const hs = data.hairstyles.find((h) => h.id === state.booking.hairstyleId);
    let price = srv ? Number(srv.price_lkr) : (hs ? Number(hs.price_lkr) : 1800);
    let dur = srv ? Number(srv.duration_min) : (hs ? Number(hs.duration_min) : 45);
    return { srv, hs, price, dur };
  }

  function renderBookingSummary() {
    const box = document.getElementById('booking-summary-box');
    if (!box) return;
    const { srv, hs, price, dur } = computeTotals();
    const sty = data.stylists.find((s) => s.id === state.booking.stylistId);
    box.innerHTML = `
      <div style="display:grid;gap:0.5rem;font-size:0.92rem;">
        <div><strong>Service:</strong> ${srv ? srv.name : 'Custom Haircut'}</div>
        <div><strong>Selected Hairstyle:</strong> ${hs ? hs.name : 'Stylist Consultation'} (${state.booking.hairColor})</div>
        <div><strong>Stylist:</strong> ${sty ? sty.name : 'Any Available'}</div>
        <div><strong>Date &amp; Time:</strong> ${state.booking.date} · ${state.booking.timeSlot || 'Not selected yet'}</div>
        <div style="border-top:1px solid var(--border-subtle);padding-top:0.55rem;margin-top:0.25rem;display:flex;justify-content:space-between;">
          <span><strong>Duration:</strong> ${dur} mins</span>
          <span class="price-tag">${formatLkr(price)}</span>
        </div>
      </div>
    `;
  }

  function syncBookingUI() {
    const srvSel = document.getElementById('bk-service');
    const hsSel = document.getElementById('bk-hairstyle');
    const stySel = document.getElementById('bk-stylist');
    const dateInp = document.getElementById('bk-date');
    if (srvSel) srvSel.value = state.booking.serviceId;
    if (hsSel) hsSel.value = state.booking.hairstyleId;
    if (stySel) stySel.value = state.booking.stylistId;
    if (dateInp) dateInp.value = state.booking.date;

    document.querySelectorAll('[data-wizard-panel]').forEach((p) => {
      p.style.display = Number(p.getAttribute('data-wizard-panel')) === state.booking.step ? 'block' : 'none';
    });
    document.querySelectorAll('[data-step-pill]').forEach((pill) => {
      const n = Number(pill.getAttribute('data-step-pill'));
      pill.classList.toggle('active', n === state.booking.step);
      pill.classList.toggle('done', n < state.booking.step);
    });
    refreshDateStrip();
    refreshAvailableSlots();
    renderBookingSummary();
  }

  document.getElementById('bk-service')?.addEventListener('change', (e) => {
    state.booking.serviceId = e.target.value;
    renderBookingSummary();
  });
  document.getElementById('bk-hairstyle')?.addEventListener('change', (e) => {
    state.booking.hairstyleId = e.target.value;
    renderBookingSummary();
  });
  document.getElementById('bk-stylist')?.addEventListener('change', (e) => {
    state.booking.stylistId = e.target.value;
    state.booking.timeSlot = '';
    refreshDateStrip();
    refreshAvailableSlots();
    renderBookingSummary();
  });
  document.getElementById('bk-date')?.addEventListener('change', (e) => {
    state.booking.date = e.target.value;
    state.booking.timeSlot = '';
    refreshDateStrip();
    refreshAvailableSlots();
    renderBookingSummary();
  });

  document.querySelectorAll('[data-wizard-next]').forEach((b) =>
    b.addEventListener('click', () => {
      if (state.booking.step === 4 && !state.booking.timeSlot) {
        toast('Please select an available time slot first.');
        return;
      }
      if (state.booking.step === 5) {
        const name = document.getElementById('bk-name')?.value.trim();
        const phone = document.getElementById('bk-phone')?.value.trim();
        const email = document.getElementById('bk-email')?.value.trim();
        if (!name || !phone || !email || !email.includes('@')) {
          toast('Please enter your full name, phone number, and a valid email.');
          return;
        }
      }
      state.booking.step = Math.min(7, state.booking.step + 1);
      syncBookingUI();
    })
  );

  document.querySelectorAll('[data-wizard-prev]').forEach((b) =>
    b.addEventListener('click', () => {
      state.booking.step = Math.max(1, state.booking.step - 1);
      syncBookingUI();
    })
  );

  document.getElementById('bk-confirm-btn')?.addEventListener('click', async () => {
    if (state.booking.submitting) return;
    state.booking.submitting = true;
    const btn = document.getElementById('bk-confirm-btn');
    if (btn) btn.textContent = 'Confirming...';

    try {
      const res = await fetch('/api/appointments', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          customer_name: document.getElementById('bk-name')?.value.trim(),
          customer_phone: document.getElementById('bk-phone')?.value.trim(),
          customer_email: document.getElementById('bk-email')?.value.trim(),
          special_requests: document.getElementById('bk-requests')?.value.trim(),
          service_id: state.booking.serviceId,
          hairstyle_id: state.booking.hairstyleId,
          hair_color: state.booking.hairColor,
          stylist_id: state.booking.stylistId,
          appointment_date: state.booking.date,
          time_slot: state.booking.timeSlot,
        }),
      });
      const json = await res.json();
      if (!res.ok) {
        toast(json.error || 'Could not confirm appointment.');
      } else {
        const a = json.appointment;
        state.booking.step = 7;
        syncBookingUI();
        const conf = document.getElementById('booking-confirmed-card');
        if (conf) {
          conf.innerHTML = `
            <span class="eyebrow">Booking Confirmed</span>
            <h3 style="font-family:var(--font-serif);font-size:1.85rem;margin:0 0 0.5rem;">Reference: ${a.reference_code}</h3>
            <p style="color:var(--text-muted);">Thank you, ${a.customer_name}. Your appointment is reserved.</p>
            <div style="display:grid;gap:0.4rem;margin-top:1rem;font-size:0.92rem;">
              <div><strong>Stylist:</strong> ${a.stylist_name}</div>
              <div><strong>Date &amp; Time:</strong> ${a.appointment_date} at ${a.time_slot}</div>
              <div><strong>Service:</strong> ${a.service_name || 'Custom Cut'}</div>
              <div><strong>Hairstyle:</strong> ${a.hairstyle_name || 'Consultation'} (${a.hair_color || 'Natural Black'})</div>
              <div><strong>Total:</strong> <span class="price-tag">${formatLkr(a.total_price_lkr)}</span> (${a.estimated_duration_min} mins)</div>
            </div>
          `;
        }
        toast(`Appointment confirmed! Ref: ${a.reference_code}`);
      }
    } catch (_) {
      toast('Network error while booking. Please try again.');
    } finally {
      state.booking.submitting = false;
      if (btn) btn.textContent = 'Confirm Appointment';
    }
  });

  // Feedback Star Picker & Submission
  document.querySelectorAll('[data-fb-star]').forEach((btn) =>
    btn.addEventListener('click', () => {
      const val = btn.getAttribute('data-fb-star');
      document.getElementById('fb-rating').value = val;
      document.querySelectorAll('[data-fb-star]').forEach((b) =>
        b.classList.toggle('active', b.getAttribute('data-fb-star') === val)
      );
    })
  );

  document.getElementById('feedback-form')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.target;
    const payload = Object.fromEntries(new FormData(form).entries());
    const res = await fetch('/api/feedback', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload),
    });
    const json = await res.json();
    if (res.ok && json.feedback) {
      const fb = json.feedback;
      const slide = document.createElement('div');
      slide.className = 'review-slide';
      slide.innerHTML = `
        <div style="color:var(--gold);font-size:1.25rem;margin-bottom:0.65rem;">${'★'.repeat(Number(fb.rating))}</div>
        <p style="font-family:var(--font-serif);font-size:1.35rem;line-height:1.45;margin:0 0 1rem;">“${fb.comment}”</p>
        <div style="font-weight:700;">${fb.customer_name}</div>
        <div style="font-size:0.84rem;color:var(--text-muted);">${fb.service_name}</div>
      `;
      reviewsTrack?.prepend(slide);
      reviewIdx = 0;
      updateReviewCarousel();
      form.reset();
      document.getElementById('fb-rating').value = '5';
      document.querySelectorAll('[data-fb-star]').forEach((b) =>
        b.classList.toggle('active', b.getAttribute('data-fb-star') === '5')
      );
      toast('Thank you! Your feedback has been published.');
    } else {
      toast(json.error || 'Could not submit feedback.');
    }
  });

  // Contact Form
  document.getElementById('contact-form')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = e.target;
    const payload = Object.fromEntries(new FormData(form).entries());
    const res = await fetch('/api/contact', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload),
    });
    const json = await res.json();
    if (res.ok) {
      toast(json.message || 'Message sent!');
      form.reset();
    } else {
      toast(json.error || 'Please check your form details.');
    }
  });

  // Quick Automated Salon Concierge Chat Assistant
  const chatDrawer = document.getElementById('chat-drawer');
  const chatMsgs = document.getElementById('chat-messages');
  const chatInput = document.getElementById('chat-input');

  document.getElementById('chat-launcher')?.addEventListener('click', () => {
    chatDrawer?.classList.toggle('open');
  });
  document.getElementById('chat-close')?.addEventListener('click', () => {
    chatDrawer?.classList.remove('open');
  });

  function replyToQuery(q) {
    const text = q.toLowerCase();
    if (text.includes('price') || text.includes('cost') || text.includes('haircut') || text.includes('lkr')) {
      return `Men's cuts start from <strong>LKR 1,200 – 2,400</strong> (Low Taper Fade LKR 1,800, Curly Fade LKR 2,100) and Women's cuts from <strong>LKR 2,600 – 3,800</strong> (Butterfly Cut LKR 3,800, French Bob LKR 2,900).`;
    }
    if (text.includes('service') || text.includes('bridal') || text.includes('colour') || text.includes('beard')) {
      return `We offer <strong>10 signature services</strong> across Haircuts & Styling, Hair Colour & Texture, Beard & Grooming (from LKR 1,000), Skin & Scalp Care, and Bridal Dressing.`;
    }
    if (text.includes('hour') || text.includes('open') || text.includes('locat') || text.includes('address') || text.includes('where')) {
      return `Sample Branch: <strong>No. 48, Galle Road, Colombo 03</strong>.<br>Hours: Tue–Fri 9:30 AM – 8:00 PM · Sat–Sun 9:00 AM – 8:30 PM · Phone: +94 11 234 5678.`;
    }
    if (text.includes('book') || text.includes('slot') || text.includes('appointment')) {
      return `You can reserve a slot in seconds! <a href="#appointment" style="color:#9A773E;font-weight:700;text-decoration:underline;">Jump to Booking Wizard →</a> or test a look in our <a href="#studio" style="color:#9A773E;font-weight:700;text-decoration:underline;">Virtual Studio</a> first.`;
    }
    if (text.includes('stylist') || text.includes('barber')) {
      return `Our team includes Kavindi Perera (Master Stylist, 9 yrs), Kavindu Silva (Fade Specialist, 7 yrs), Nethmi Fernando (Colour Director, 6 yrs), and Shehan Jayawardena (Grooming & Scalp, 5 yrs).`;
    }
    return `I can help with <strong>haircut prices, services, stylists, hours, or booking</strong>! You can also click <em>Book Appointment</em> in the top bar anytime.`;
  }

  function pushChat(text, who) {
    if (!chatMsgs) return;
    const div = document.createElement('div');
    div.className = `chat-msg ${who}`;
    div.innerHTML = text;
    chatMsgs.appendChild(div);
    chatMsgs.scrollTop = chatMsgs.scrollHeight;
  }

  document.querySelectorAll('[data-chat-q]').forEach((btn) =>
    btn.addEventListener('click', () => {
      const q = btn.getAttribute('data-chat-q');
      pushChat(q, 'user');
      setTimeout(() => pushChat(replyToQuery(q), 'bot'), 220);
    })
  );

  document.getElementById('chat-form')?.addEventListener('submit', (e) => {
    e.preventDefault();
    const q = chatInput?.value.trim();
    if (!q) return;
    pushChat(q, 'user');
    chatInput.value = '';
    setTimeout(() => pushChat(replyToQuery(q), 'bot'), 220);
  });

  if (data.hairstyles.length > 0) {
    selectStyleInStudio(data.hairstyles[0].id, false);
    renderRecommendations();
  }
  const prefillCol = sessionStorage.getItem('aurelia_prefill_colour');
  if (prefillCol && document.getElementById('appointment')) {
    sessionStorage.removeItem('aurelia_prefill_colour');
    bookHairColour(prefillCol);
  } else {
    syncBookingUI();
  }
})();
