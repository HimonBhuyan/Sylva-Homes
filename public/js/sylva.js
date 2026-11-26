(function () {
  document.documentElement.classList.add('js-motion-ready');

  const config = window.SYLVA_CONFIG || {};
  const CATALOG = config.catalog || {};
  const explorerUrl = config.explorerUrl || '/explorer';
  const showroomsUrl = config.showroomsUrl || '/showrooms';
  const consultationEndpoint = config.consultationEndpoint || '';
  const csrfToken = config.csrfToken || '';
  const initialFilter = config.initialFilter || 'all';
  const isHome = Boolean(config.isHome);
  const prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const STORAGE_KEY = 'sylva_shortlist_v1';

  function loadShortlistFromStorage() {
    const map = new Map();
    try {
      const raw = localStorage.getItem(STORAGE_KEY);
      if (raw) {
        const entries = JSON.parse(raw);
        if (Array.isArray(entries)) {
          entries.forEach(([id, note]) => {
            if (typeof id === 'string') map.set(id, typeof note === 'string' ? note : '');
          });
        }
      }
    } catch {}
    return map;
  }

  function saveShortlistToStorage(map) {
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(Array.from(map.entries())));
    } catch {}
  }

  const state = {
    filter: initialFilter,
    shortlist: loadShortlistFromStorage()
  };

  /* ========================
     0. ARCHITECTURAL PRELOADER / LOADING SCREEN
     ======================== */
  const preloader = document.getElementById('sylvaPreloader');
  const preloaderBarFill = document.getElementById('preloaderBarFill');
  const preloaderPercent = document.getElementById('preloaderPercent');
  const preloaderSkipBtn = document.getElementById('preloaderSkipBtn');
  let preloaderClosed = false;

  function dismissPreloader() {
    if (preloaderClosed) return;
    preloaderClosed = true;
    if (preloaderBarFill) preloaderBarFill.style.width = '100%';
    if (preloaderPercent) preloaderPercent.textContent = '100%';
    document.body.classList.remove('is-preloading');
    if (preloader) {
      preloader.classList.add('is-done');
      preloader.setAttribute('aria-hidden', 'true');
      preloader.inert = true;
    }
    try {
      sessionStorage.setItem('sylva_intro_seen', '1');
    } catch {}
  }

  if (preloader) {
    let introAlreadySeen = false;
    try {
      introAlreadySeen = sessionStorage.getItem('sylva_intro_seen') === '1';
    } catch {}

    if (prefersReducedMotion || introAlreadySeen) {
      dismissPreloader();
    } else {
      let progress = 0;
      const minDuration = 900;
      const startTime = performance.now();
      let domReady = document.readyState !== 'loading';

      if (!domReady) {
        document.addEventListener('DOMContentLoaded', () => {
          domReady = true;
        }, { once: true });
      }

      const stepPreloader = (now) => {
        if (preloaderClosed) return;
        const elapsed = now - startTime;
        const target = domReady && elapsed >= minDuration
          ? 100
          : Math.min(94, Math.round((elapsed / minDuration) * 90));

        progress = Math.max(progress, target);
        if (preloaderBarFill) preloaderBarFill.style.width = `${progress}%`;
        if (preloaderPercent) preloaderPercent.textContent = `${progress}%`;

        if (progress >= 100) {
          setTimeout(dismissPreloader, 140);
        } else {
          requestAnimationFrame(stepPreloader);
        }
      };

      requestAnimationFrame(stepPreloader);
      setTimeout(dismissPreloader, 1500);
      if (preloaderSkipBtn) {
        preloaderSkipBtn.addEventListener('click', dismissPreloader);
      }
    }
  } else {
    document.body.classList.remove('is-preloading');
  }

  /* ========================
     1. SCROLL PROGRESS, SCROLL-SPY, PARALLAX & RING
     ======================== */
  const scrollProgressBar = document.getElementById('scrollProgressBar');
  const siteHeader = document.getElementById('siteHeader');
  const parallaxEls = Array.from(document.querySelectorAll('[data-parallax]'));
  const scrollTopBtn = document.getElementById('scrollTopBtn');
  const scrollRingCircle = document.getElementById('scrollRingCircle');
  const heroScrollCue = document.querySelector('.hero-scroll-cue');
  const navLinks = Array.from(document.querySelectorAll('.main-nav a'));
  const observedSections = isHome
    ? navLinks
        .map((link) => {
          const href = link.getAttribute('href') || '';
          const hashIdx = href.indexOf('#');
          return hashIdx >= 0 ? document.querySelector(href.slice(hashIdx)) : null;
        })
        .filter(Boolean)
    : [];

  const ringCircumference = 2 * Math.PI * 20;
  let rafScheduled = false;

  function updateScrollEffects() {
    rafScheduled = false;
    const scrollY = window.scrollY || window.pageYOffset || 0;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    const ratio = docHeight > 0 ? Math.min(1, Math.max(0, scrollY / docHeight)) : 0;

    if (scrollProgressBar) {
      scrollProgressBar.style.transform = `scaleX(${ratio.toFixed(4)})`;
    }

    if (siteHeader) {
      siteHeader.classList.toggle('is-scrolled', scrollY > 40);
    }

    if (heroScrollCue) {
      heroScrollCue.style.opacity = scrollY > 110 ? '0.25' : '1';
    }

    if (scrollTopBtn) {
      scrollTopBtn.classList.toggle('is-visible', scrollY > 480);
      if (scrollRingCircle) {
        const offset = ringCircumference * (1 - ratio);
        scrollRingCircle.style.strokeDashoffset = offset.toFixed(2);
      }
    }

    if (isHome && observedSections.length > 0) {
      let currentId = '';
      const probe = scrollY + 180;
      observedSections.forEach((section) => {
        if (section.offsetTop <= probe) {
          currentId = section.id;
        }
      });
      if (currentId) {
        navLinks.forEach((link) => {
          const href = link.getAttribute('href') || '';
          link.classList.toggle('is-active', href.endsWith(`#${currentId}`));
        });
      }
    }

    if (!prefersReducedMotion) {
      const vh = window.innerHeight;
      const maxShift = window.innerWidth > 768 ? 26 : 12;
      parallaxEls.forEach((el) => {
        const speed = parseFloat(el.dataset.parallax || '0.05');
        const rect = el.getBoundingClientRect();
        if (rect.bottom < -120 || rect.top > vh + 120) return;
        const centerOffset = (rect.top + rect.height / 2) - vh / 2;
        const shift = Math.max(-maxShift, Math.min(maxShift, -centerOffset * speed));
        el.style.transform = `translate3d(0, ${shift.toFixed(2)}px, 0)`;
      });
    }
  }

  window.addEventListener('scroll', () => {
    if (!rafScheduled) {
      rafScheduled = true;
      window.requestAnimationFrame(updateScrollEffects);
    }
  }, { passive: true });
  updateScrollEffects();

  if (scrollTopBtn) {
    scrollTopBtn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
    });
  }

  /* ========================
     1B. CINEMATIC HERO VIGNETTE SWITCHER
     ======================== */
  const heroSlides = Array.from(document.querySelectorAll('[data-hero-slide]'));
  const heroSwitchBtns = Array.from(document.querySelectorAll('[data-hero-switch]'));
  const heroVignetteTitle = document.getElementById('heroVignetteTitle');
  const heroVignetteLocation = document.getElementById('heroVignetteLocation');
  const heroVignetteSpecs = document.getElementById('heroVignetteSpecs');
  let activeHeroIdx = 0;
  let heroTimer = null;

  function setHeroVignette(idx) {
    if (!heroSwitchBtns.length) return;
    activeHeroIdx = idx;
    heroSlides.forEach((img, i) => img.classList.toggle('is-active', i === idx));
    heroSwitchBtns.forEach((btn, i) => {
      const isCurrent = i === idx;
      btn.classList.toggle('is-active', isCurrent);
      btn.setAttribute('aria-selected', String(isCurrent));
      if (isCurrent) {
        if (heroVignetteTitle) heroVignetteTitle.textContent = btn.dataset.title || '';
        if (heroVignetteLocation) heroVignetteLocation.textContent = btn.dataset.location || '';
        if (heroVignetteSpecs) {
          const parts = (btn.dataset.specs || '').split('|').filter(Boolean);
          heroVignetteSpecs.innerHTML = parts.map((s) => `<span>${s}</span>`).join('');
        }
      }
    });
  }

  if (heroSwitchBtns.length > 0) {
    heroSwitchBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        if (heroTimer) {
          clearInterval(heroTimer);
          heroTimer = null;
        }
        setHeroVignette(parseInt(btn.dataset.heroSwitch || '0', 10));
      });
    });

    if (!prefersReducedMotion) {
      heroTimer = setInterval(() => {
        setHeroVignette((activeHeroIdx + 1) % heroSwitchBtns.length);
      }, 5200);
    }
  }

  /* ========================
     2. INTERSECTION OBSERVER REVEALS & COUNTERS
     ======================== */
  function animateCounter(el) {
    if (el.dataset.counted) return;
    el.dataset.counted = 'true';
    const target = parseFloat(el.dataset.countTo || '0');
    const decimals = parseInt(el.dataset.decimals || '0', 10);
    const suffix = el.dataset.suffix || '';
    if (prefersReducedMotion) {
      el.textContent = target.toFixed(decimals) + suffix;
      return;
    }

    const duration = 1100;
    const start = performance.now();
    function tick(now) {
      const t = Math.min(1, (now - start) / duration);
      const eased = 1 - Math.pow(1 - t, 3);
      const current = target * eased;
      el.textContent = current.toFixed(decimals) + suffix;
      if (t < 1) {
        requestAnimationFrame(tick);
      } else {
        el.textContent = target.toFixed(decimals) + suffix;
      }
    }
    requestAnimationFrame(tick);
  }

  if ('IntersectionObserver' in window) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        if (el.hasAttribute('data-reveal-stagger')) {
          const items = el.querySelectorAll('[data-reveal-item]');
          items.forEach((item, idx) => {
            item.style.transitionDelay = `${Math.min(idx * 75, 450)}ms`;
            item.classList.add('is-revealed');
          });
        } else {
          el.classList.add('is-revealed');
        }
        observer.unobserve(el);
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });

    document.querySelectorAll('[data-reveal], [data-reveal-stagger], [data-curtain]').forEach((el) => {
      revealObserver.observe(el);
    });

    const counterObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        animateCounter(entry.target);
        observer.unobserve(entry.target);
      });
    }, { threshold: 0.5 });

    document.querySelectorAll('[data-count-to]').forEach((el) => counterObserver.observe(el));
  } else {
    document.querySelectorAll('[data-reveal], [data-reveal-item], [data-curtain]').forEach((el) => el.classList.add('is-revealed'));
  }

  /* ========================
     3. POINTER 3D MAGNETIC TILT & FLIP CARDS
     ======================== */
  if (!prefersReducedMotion && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    document.querySelectorAll('[data-tilt]').forEach((card) => {
      card.addEventListener('pointermove', (e) => {
        const rect = card.getBoundingClientRect();
        const x = (e.clientX - rect.left) / rect.width - 0.5;
        const y = (e.clientY - rect.top) / rect.height - 0.5;
        const rotX = (-y * 4.5).toFixed(2);
        const rotY = (x * 4.5).toFixed(2);
        card.style.transform = `perspective(900px) rotateX(${rotX}deg) rotateY(${rotY}deg) translateY(-3px)`;
      });
      card.addEventListener('pointerleave', () => {
        card.style.transform = '';
      });
    });
  }

  function navigateOrFilterExplorer(category) {
    const grid = document.getElementById('materialsGrid');
    if (grid) {
      applyFilter(category);
      const target = document.getElementById('explorer');
      if (target) target.scrollIntoView({ behavior: 'smooth' });
    } else {
      window.location.href = `${explorerUrl}?category=${encodeURIComponent(category)}`;
    }
  }

  // Brand 3D flip cards (tap/click toggle + jump to explorer on back CTA)
  document.querySelectorAll('.brand-flip-inner').forEach((btn) => {
    btn.addEventListener('click', (e) => {
      const jumpEl = e.target.closest('[data-brand-jump]');
      if (jumpEl && btn.classList.contains('is-flipped')) {
        navigateOrFilterExplorer(jumpEl.dataset.brandJump || 'all');
        return;
      }
      const flipped = btn.classList.toggle('is-flipped');
      btn.setAttribute('aria-expanded', String(flipped));
    });
  });

  // Material Explorer 3D Spec Flip Cards
  function syncMaterialCardFlipAccessibility(card, flipped) {
    const front = card.querySelector('.material-face--front');
    const back = card.querySelector('.material-face--back');
    if (front) {
      front.setAttribute('aria-hidden', String(flipped));
      front.inert = flipped;
    }
    if (back) {
      back.setAttribute('aria-hidden', String(!flipped));
      back.inert = !flipped;
    }
  }

  document.querySelectorAll('.material-card').forEach((card) => {
    syncMaterialCardFlipAccessibility(card, false);
    card.querySelectorAll('[data-flip-toggle]').forEach((toggleBtn) => {
      toggleBtn.addEventListener('click', () => {
        const flipped = card.classList.toggle('is-flipped');
        syncMaterialCardFlipAccessibility(card, flipped);
        const nextBtn = card.querySelector(
          flipped ? '.material-face--back [data-flip-toggle]' : '.material-face--front [data-flip-toggle]'
        );
        if (nextBtn) nextBtn.focus();
      });
    });
  });

  /* ========================
     4. MATERIAL EXPLORER & SHORTLIST DRAWER
     ======================== */
  const filterTabs = document.querySelectorAll('.filter-tab');
  const materialCards = document.querySelectorAll('.material-card');
  const explorerCount = document.getElementById('explorerCount');
  const headerShortlistBtn = document.getElementById('headerShortlistBtn');
  const headerShortlistCount = document.getElementById('headerShortlistCount');
  const barCount = document.getElementById('barCount');
  const openDrawerFromBar = document.getElementById('openDrawerFromBar');

  const drawerBackdrop = document.getElementById('drawerBackdrop');
  const shortlistDrawer = document.getElementById('shortlistDrawer');
  const drawerCloseBtn = document.getElementById('drawerCloseBtn');
  const drawerBody = document.getElementById('drawerBody');
  const drawerBranchSelect = document.getElementById('drawerBranchSelect');
  const drawerWhatsappBtn = document.getElementById('drawerWhatsappBtn');
  const drawerCopyBtn = document.getElementById('drawerCopyBtn');

  const mobileMenuBtn = document.getElementById('mobileMenuBtn');
  const mobileNavBackdrop = document.getElementById('mobileNavBackdrop');
  const mobileNavDrawer = document.getElementById('mobileNavDrawer');
  const mobileNavClose = document.getElementById('mobileNavClose');

  function applyFilter(category) {
    state.filter = category;
    filterTabs.forEach((tab) => {
      const active = tab.dataset.filter === category;
      tab.classList.toggle('active', active);
      tab.setAttribute('aria-selected', String(active));
    });

    let visible = 0;
    materialCards.forEach((card) => {
      const match = category === 'all' || card.dataset.category === category;
      card.classList.toggle('is-hidden', !match);
      if (match) {
        card.classList.add('is-revealed');
        visible++;
      }
    });

    if (explorerCount && materialCards.length > 0) {
      explorerCount.textContent = `Showing ${visible} of ${materialCards.length} curated pieces`;
    }
  }

  filterTabs.forEach((tab) => {
    tab.addEventListener('click', () => applyFilter(tab.dataset.filter));
  });

  document.querySelectorAll('[data-filter-jump]').forEach((btn) => {
    btn.addEventListener('click', () => {
      navigateOrFilterExplorer(btn.dataset.filterJump || 'all');
    });
  });

  if (materialCards.length > 0 && initialFilter !== 'all') {
    applyFilter(initialFilter);
  }

  function buildSpecMessage() {
    const branchLabel = drawerBranchSelect.options[drawerBranchSelect.selectedIndex].text;
    if (state.shortlist.size === 0) {
      return `Hello Sylva Home HTMS (${branchLabel}), I would like to inquire about 10.5x5.5 ft Italian slabs, Spanish tiles, granites, sanitaryware, and uPVC options.`;
    }
    const lines = [
      `Hello Sylva Home HTMS (${branchLabel}),`,
      `Here is my material shortlist from your website:`,
      ``
    ];
    let idx = 1;
    state.shortlist.forEach((note, id) => {
      const item = CATALOG[id];
      if (!item) return;
      const roomNote = note.trim() ? ` — Note: ${note.trim()}` : '';
      lines.push(`${idx}. ${item.title} (${item.brand} | ${item.spec})${roomNote}`);
      idx++;
    });
    lines.push(``);
    lines.push(`Please share availability, showroom sample viewing, and pricing guidance.`);
    return lines.join('\n');
  }

  function updateShortlistUI() {
    saveShortlistToStorage(state.shortlist);
    const count = state.shortlist.size;
    if (headerShortlistCount) headerShortlistCount.textContent = String(count);
    if (headerShortlistBtn) headerShortlistBtn.classList.toggle('has-items', count > 0);
    if (barCount) barCount.textContent = `${count} ${count === 1 ? 'material' : 'materials'}`;

    document.querySelectorAll('[data-add-id]').forEach((btn) => {
      const id = btn.dataset.addId;
      const added = state.shortlist.has(id);
      btn.classList.toggle('added', added);
      btn.textContent = added ? '✓ Shortlisted' : '+ Shortlist';
    });

    renderDrawerItems();
    if (drawerBranchSelect && drawerWhatsappBtn) {
      const phone = drawerBranchSelect.value;
      drawerWhatsappBtn.href = `https://wa.me/${phone}?text=${encodeURIComponent(buildSpecMessage())}`;
    }
  }

  function renderDrawerItems() {
    if (!drawerBody) return;

    if (state.shortlist.size === 0) {
      drawerBody.innerHTML = `
        <div class="drawer-empty">
          <span class="eyebrow" style="font-size:0.65rem;">Empty Shortlist</span>
          <p>Select tiles, natural stone, bath fixtures, or uPVC systems from the Material Explorer to assemble your project specification.</p>
          <button type="button" class="btn btn-primary" id="emptyBrowseBtn">Browse Materials</button>
        </div>
      `;
      const emptyBtn = document.getElementById('emptyBrowseBtn');
      if (emptyBtn) {
        emptyBtn.addEventListener('click', () => {
          closeDrawer();
          const explorer = document.getElementById('explorer');
          if (explorer) {
            explorer.scrollIntoView({ behavior: 'smooth' });
          } else {
            window.location.href = explorerUrl;
          }
        });
      }
      return;
    }

    drawerBody.innerHTML = '';
    state.shortlist.forEach((note, id) => {
      const item = CATALOG[id];
      if (!item) return;
      const row = document.createElement('div');
      row.className = 'shortlist-item';
      row.innerHTML = `
        <img src="${item.img}" alt="${item.title}" />
        <div>
          <div class="shortlist-item-top">
            <div class="shortlist-item-title">${item.title}</div>
            <button type="button" class="shortlist-remove" data-remove-id="${id}" aria-label="Remove ${item.title}">Remove</button>
          </div>
          <div class="shortlist-item-spec">${item.brand} · ${item.spec}</div>
          <input type="text" class="shortlist-note-input" data-note-id="${id}" value="${note.replace(/"/g, '&quot;')}" placeholder="Room note (e.g., Bath · 180 sf)" aria-label="Quantity or room note for ${item.title}" />
        </div>
      `;
      drawerBody.appendChild(row);
    });

    drawerBody.querySelectorAll('[data-remove-id]').forEach((btn) => {
      btn.addEventListener('click', () => {
        state.shortlist.delete(btn.dataset.removeId);
        updateShortlistUI();
      });
    });

    drawerBody.querySelectorAll('[data-note-id]').forEach((input) => {
      input.addEventListener('input', () => {
        state.shortlist.set(input.dataset.noteId, input.value);
        saveShortlistToStorage(state.shortlist);
        const phone = drawerBranchSelect.value;
        drawerWhatsappBtn.href = `https://wa.me/${phone}?text=${encodeURIComponent(buildSpecMessage())}`;
      });
    });
  }

  document.querySelectorAll('[data-add-id]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.addId;
      if (state.shortlist.has(id)) {
        state.shortlist.delete(id);
      } else {
        state.shortlist.set(id, '');
      }
      updateShortlistUI();
    });
  });

  function openDrawer() {
    shortlistDrawer.inert = false;
    shortlistDrawer.classList.add('open');
    drawerBackdrop.classList.add('open');
    shortlistDrawer.setAttribute('aria-hidden', 'false');
    headerShortlistBtn.setAttribute('aria-expanded', 'true');
    drawerCloseBtn.focus();
  }

  function closeDrawer() {
    if (document.activeElement && shortlistDrawer.contains(document.activeElement) && headerShortlistBtn) {
      headerShortlistBtn.focus();
    }
    shortlistDrawer.classList.remove('open');
    drawerBackdrop.classList.remove('open');
    shortlistDrawer.setAttribute('aria-hidden', 'true');
    shortlistDrawer.inert = true;
    headerShortlistBtn.setAttribute('aria-expanded', 'false');
  }

  if (headerShortlistBtn) headerShortlistBtn.addEventListener('click', openDrawer);
  if (openDrawerFromBar) openDrawerFromBar.addEventListener('click', openDrawer);
  if (drawerCloseBtn) drawerCloseBtn.addEventListener('click', closeDrawer);
  if (drawerBackdrop) drawerBackdrop.addEventListener('click', closeDrawer);
  if (drawerBranchSelect) drawerBranchSelect.addEventListener('change', updateShortlistUI);

  if (drawerCopyBtn) {
    drawerCopyBtn.addEventListener('click', async () => {
      const text = buildSpecMessage();
      let copied = false;
      try {
        if (navigator.clipboard && navigator.clipboard.writeText) {
          await navigator.clipboard.writeText(text);
          copied = true;
        }
      } catch {}

      if (!copied) {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.setAttribute('readonly', '');
        ta.style.position = 'fixed';
        ta.style.left = '-9999px';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        try {
          copied = document.execCommand('copy');
        } catch {
          copied = false;
        }
        document.body.removeChild(ta);
      }

      drawerCopyBtn.textContent = copied ? 'Copied!' : 'Ready on WhatsApp';
      setTimeout(() => { drawerCopyBtn.textContent = 'Copy Spec List'; }, 2000);
    });
  }

  /* ========================
     5. TILE & SLAB AREA ESTIMATOR
     ======================== */
  const calcLength = document.getElementById('calcLength');
  const calcWidth = document.getElementById('calcWidth');
  const calcFormat = document.getElementById('calcFormat');
  const calcWastage = document.getElementById('calcWastage');
  const calcNetArea = document.getElementById('calcNetArea');
  const calcTotalArea = document.getElementById('calcTotalArea');
  const calcPieces = document.getElementById('calcPieces');
  const calcApplyConsultBtn = document.getElementById('calcApplyConsultBtn');

  function updateCalculator() {
    if (!calcLength || !calcWidth || !calcFormat) return null;
    const len = Math.max(0, parseFloat(calcLength.value) || 0);
    const wid = Math.max(0, parseFloat(calcWidth.value) || 0);
    const unitSqFt = Math.max(0.1, parseFloat(calcFormat.value) || 1);
    const addWastage = calcWastage && calcWastage.checked;

    const net = len * wid;
    const total = addWastage ? net * 1.1 : net;
    const pieces = total > 0 ? Math.ceil(total / unitSqFt) : 0;
    const unitLabel = unitSqFt >= 20 ? 'slabs' : 'tiles';

    if (calcNetArea) calcNetArea.textContent = `${net.toFixed(1).replace(/\.0$/, '')} sq.ft`;
    if (calcTotalArea) calcTotalArea.textContent = `${total.toFixed(1).replace(/\.0$/, '')} sq.ft`;
    if (calcPieces) calcPieces.textContent = `${pieces} ${pieces === 1 ? unitLabel.slice(0, -1) : unitLabel}`;

    return {
      len,
      wid,
      addWastage,
      total: total.toFixed(1).replace(/\.0$/, ''),
      pieces,
      unitLabel,
      formatLabel: calcFormat.options[calcFormat.selectedIndex].dataset.label || ''
    };
  }

  [calcLength, calcWidth, calcFormat, calcWastage].forEach((el) => {
    if (el) el.addEventListener('input', updateCalculator);
    if (el) el.addEventListener('change', updateCalculator);
  });

  document.querySelectorAll('.calc-preset-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      if (calcLength) calcLength.value = btn.dataset.len || '12';
      if (calcWidth) calcWidth.value = btn.dataset.wid || '10';
      updateCalculator();
    });
  });

  if (calcApplyConsultBtn) {
    calcApplyConsultBtn.addEventListener('click', (e) => {
      const est = updateCalculator();
      if (!est) return;
      const allowanceText = est.addWastage ? 'incl. 10% allowance' : 'net area';
      const line = `Tile Estimate: ${est.len}×${est.wid} ft (${est.total} sq.ft ${allowanceText}) · ${est.pieces} ${est.unitLabel} of ${est.formatLabel}.`;
      const notesField = document.getElementById('consultNotes');
      if (notesField) {
        notesField.value = notesField.value.trim() ? `${notesField.value.trim()}\n${line}` : line;
      } else {
        e.preventDefault();
        window.location.href = `${showroomsUrl}?estimate=${encodeURIComponent(line)}#consultation`;
      }
    });
  }
  updateCalculator();

  // Pre-fill consultation notes if navigated from /calculator
  try {
    const params = new URLSearchParams(window.location.search);
    const estimateParam = params.get('estimate');
    const notesField = document.getElementById('consultNotes');
    if (estimateParam && notesField && !notesField.value.includes(estimateParam)) {
      notesField.value = notesField.value.trim() ? `${notesField.value.trim()}\n${estimateParam}` : estimateParam;
    }
  } catch {}

  /* ========================
     6. MOBILE NAV & CONSULTATION FORM
     ======================== */
  function openMobileNav() {
    mobileNavDrawer.inert = false;
    mobileNavDrawer.classList.add('open');
    mobileNavBackdrop.classList.add('open');
    mobileNavDrawer.setAttribute('aria-hidden', 'false');
    mobileMenuBtn.setAttribute('aria-expanded', 'true');
  }

  function closeMobileNav() {
    if (document.activeElement && mobileNavDrawer.contains(document.activeElement) && mobileMenuBtn) {
      mobileMenuBtn.focus();
    }
    mobileNavDrawer.classList.remove('open');
    mobileNavBackdrop.classList.remove('open');
    mobileNavDrawer.setAttribute('aria-hidden', 'true');
    mobileNavDrawer.inert = true;
    mobileMenuBtn.setAttribute('aria-expanded', 'false');
  }

  if (mobileMenuBtn) mobileMenuBtn.addEventListener('click', openMobileNav);
  if (mobileNavClose) mobileNavClose.addEventListener('click', closeMobileNav);
  if (mobileNavBackdrop) mobileNavBackdrop.addEventListener('click', closeMobileNav);
  document.querySelectorAll('.mobile-nav-link').forEach((link) => {
    link.addEventListener('click', closeMobileNav);
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      dismissPreloader();
      closeDrawer();
      closeMobileNav();
    }
  });

  const consultationForm = document.getElementById('consultationForm');
  const bookingConfirmation = document.getElementById('bookingConfirmation');
  const bookingSummaryText = document.getElementById('bookingSummaryText');
  const bookingWhatsappLink = document.getElementById('bookingWhatsappLink');

  if (consultationForm) {
    consultationForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const name = document.getElementById('consultName').value.trim();
      const phone = document.getElementById('consultPhone').value.trim();
      const branch = document.getElementById('consultBranch').value;
      const scope = document.getElementById('consultScope').value;
      const notes = document.getElementById('consultNotes').value.trim();

      if (!name || !phone) {
        bookingConfirmation.classList.add('visible');
        bookingConfirmation.querySelector('h4').textContent = 'Please complete required details';
        bookingSummaryText.textContent = 'Enter both your name and phone/WhatsApp number so our showroom desk can confirm your appointment.';
        bookingWhatsappLink.style.display = 'none';
        return;
      }

      const isChiring = branch === 'chiring';
      const branchName = isChiring ? 'Chiring Chapori HTMS (T.R. Phukan Road)' : 'South Amolapatty PMH';
      const branchWa = isChiring ? '917035641127' : '918811096395';
      const branchPhoneDisplay = isChiring ? '+91 70356 41127' : '+91 88110 96395';

      const waMsg = [
        `Hello Sylva Home — ${branchName},`,
        `I would like to book a showroom consultation:`,
        `• Name: ${name}`,
        `• Contact: ${phone}`,
        `• Project Focus: ${scope}`,
        notes ? `• Notes: ${notes}` : ''
      ].filter(Boolean).join('\n');

      let referenceCode = '';
      if (consultationEndpoint) {
        try {
          const response = await fetch(consultationEndpoint, {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'Accept': 'application/json',
              'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ name, phone, branch, scope, notes })
          });
          if (response.ok) {
            const payload = await response.json();
            if (payload && payload.reference) {
              referenceCode = ` (Ref: ${payload.reference})`;
            }
          }
        } catch {}
      }

      bookingConfirmation.querySelector('h4').textContent = `Consultation Request Ready${referenceCode}`;
      bookingSummaryText.textContent = `Thank you, ${name}. Your visit inquiry for ${branchName} (${branchPhoneDisplay}) covering "${scope}" is ready — tap below to send directly on WhatsApp or call the branch desk.`;
      bookingWhatsappLink.style.display = 'inline-flex';
      bookingWhatsappLink.href = `https://wa.me/${branchWa}?text=${encodeURIComponent(waMsg)}`;
      bookingConfirmation.classList.add('visible');
    });
  }

  updateShortlistUI();
})();
