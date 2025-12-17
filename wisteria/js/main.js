'use strict';

/* =========================
   HELPERS
========================= */
function setCurrentYear() {
  const yearEl = document.querySelector('[data-current-year]');
  if (!yearEl) return;
  yearEl.textContent = String(new Date().getFullYear());
}

function isMobile768() {
  return window.matchMedia('(max-width: 768px)').matches;
}

/* =========================
   i18n init + switch
========================= */
function initLangSwitch() {
  const buttons = Array.from(document.querySelectorAll('.lang-switch__btn[data-lang], [data-lang].lang-switch__btn'));
  if (!buttons.length) return;

  const hasFns = (typeof window.applyTranslations === 'function' && typeof window.setLanguage === 'function');

  const getSavedLang = () => {
    const saved = localStorage.getItem('wisteria_lang');
    return (saved === 'en' || saved === 'ua') ? saved : (window.currentLang || 'ua');
  };

  const setActiveBtn = (lang) => {
    buttons.forEach((btn) => {
      const isActive = btn.getAttribute('data-lang') === lang;
      btn.classList.toggle('lang-switch__btn--active', isActive);
      btn.setAttribute('aria-pressed', String(isActive));
    });
  };

  const applyLangSafely = (lang) => {
    localStorage.setItem('wisteria_lang', lang);
    window.currentLang = lang;

    if (hasFns) {
      window.setLanguage(lang);
    } else if (typeof window.applyTranslations === 'function') {
      window.applyTranslations(lang);
    }
    setActiveBtn(lang);
  };

  applyLangSafely(getSavedLang());

  buttons.forEach((btn) => {
    btn.addEventListener('click', () => {
      const lang = btn.getAttribute('data-lang');
      if (lang !== 'ua' && lang !== 'en') return;
      applyLangSafely(lang);
    });
  });

  window.addEventListener('load', () => {
    applyLangSafely(getSavedLang());
  });
}

/* =========================
   Burger menu (mobile + desktop)
========================= */
function initBurger() {
  const header = document.getElementById('siteHeader');
  if (!header) return;

  const burgerButtons = header.querySelectorAll('.header-burger');
  const nav = header.querySelector('#headerNav');

  if (!burgerButtons.length) return;

  const setExpanded = (isOpen) => {
    burgerButtons.forEach((btn) => btn.setAttribute('aria-expanded', String(isOpen)));
    if (nav) nav.setAttribute('aria-hidden', String(!isOpen));
  };

  const closeMenu = () => {
    header.classList.remove('is-menu-open');
    setExpanded(false);
  };

  const toggleMenu = () => {
    header.classList.toggle('is-menu-open');
    setExpanded(header.classList.contains('is-menu-open'));
  };

  burgerButtons.forEach((btn) => btn.addEventListener('click', toggleMenu));

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeMenu();
  });

  if (nav) {
    nav.addEventListener('click', (e) => {
      const a = e.target.closest('a');
      if (!a) return;
      if (isMobile768()) closeMenu();
    });
  }

  setExpanded(header.classList.contains('is-menu-open'));
}

/* =========================
   HERO SLIDER (если есть)
========================= */
function initHeroSlider() {
  const heroSlides = document.querySelectorAll('.hero-slide');
  const heroDots = document.querySelectorAll('.hero__dot');
  if (!heroSlides.length || !heroDots.length) return;

  let currentHeroIndex = 0;
  let heroTimer = null;

  function showHeroSlide(index) {
    heroSlides.forEach((slide, i) => slide.classList.toggle('hero-slide--active', i === index));
    heroDots.forEach((dot, i) => dot.classList.toggle('hero__dot--active', i === index));
    currentHeroIndex = index;
  }

  function nextHeroSlide() {
    showHeroSlide((currentHeroIndex + 1) % heroSlides.length);
  }

  function startHeroAuto() {
    clearInterval(heroTimer);
    heroTimer = setInterval(nextHeroSlide, 5000);
  }

  heroDots.forEach((dot) => {
    dot.addEventListener('click', () => {
      const index = Number(dot.getAttribute('data-slide-to'));
      if (Number.isNaN(index)) return;
      showHeroSlide(index);
      startHeroAuto();
    });
  });

  showHeroSlide(0);
  startHeroAuto();
}

/* =========================
   BESTSELLERS SLIDER
========================= */
function initBestsellersSlider() {
  const slides = document.querySelectorAll('[data-bestseller-slide]');
  const dots = document.querySelectorAll('[data-bestseller-dot]');
  const prev = document.querySelector('.bestsellers-slider__arrow--prev');
  const next = document.querySelector('.bestsellers-slider__arrow--next');
  if (!slides.length || !dots.length || !prev || !next) return;

  let index = 0;

  function setSlide(i) {
    if (i < 0) i = slides.length - 1;
    if (i >= slides.length) i = 0;
    index = i;

    slides.forEach((s, k) => s.classList.toggle('bestsellers-slide--active', k === index));
    dots.forEach((d, k) => d.classList.toggle('bestsellers-dot--active', k === index));
  }

  prev.addEventListener('click', () => setSlide(index - 1));
  next.addEventListener('click', () => setSlide(index + 1));
  dots.forEach((dot, i) => dot.addEventListener('click', () => setSlide(i)));

  setSlide(0);
}

/* =========================
   NEW ITEMS SLIDER
========================= */
function initNewItemsSlider() {
  const slides = document.querySelectorAll('.newitems-slide');
  const dots = document.querySelectorAll('.newitems-dot');
  const next = document.querySelector('.newitems-slider__arrow--next');
  const prev = document.querySelector('.newitems-slider__arrow--prev');
  if (!slides.length || !dots.length || !next || !prev) return;

  let index = 0;

  function show(n) {
    slides.forEach((s) => s.classList.remove('newitems-slide--active'));
    dots.forEach((d) => d.classList.remove('newitems-dot--active'));
    slides[n].classList.add('newitems-slide--active');
    dots[n].classList.add('newitems-dot--active');
  }

  next.addEventListener('click', () => {
    index = (index + 1) % slides.length;
    show(index);
  });

  prev.addEventListener('click', () => {
    index = (index - 1 + slides.length) % slides.length;
    show(index);
  });

  dots.forEach((dot) => {
    dot.addEventListener('click', () => {
      const i = Number(dot.dataset.newitemsDot);
      if (Number.isNaN(i)) return;
      index = i;
      show(index);
    });
  });

  show(0);
}

/* =========================
   NEWSLETTER FORM (если есть)
========================= */
function initNewsletterForm() {
  const form = document.getElementById('newsletter-form');
  if (!form) return;

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    const email = (form.email?.value || '').trim();

    if (!email) {
      alert('Введіть, будь ласка, email.');
      return;
    }

    alert('Дякуємо за підписку: ' + email);
    form.reset();
  });
}

/* =========================
   FAQ ACCORDION (smooth)
========================= */
function initFaqAccordion() {
  const items = document.querySelectorAll('.faq-item');
  if (!items.length) return;

  const closeItem = (item) => {
    item.classList.remove('open');
    const body = item.querySelector('.faq-answer');
    if (!body) return;
    body.style.maxHeight = '0px';
    body.style.opacity = '0';
  };

  const openItem = (item) => {
    item.classList.add('open');
    const body = item.querySelector('.faq-answer');
    if (!body) return;
    body.style.maxHeight = body.scrollHeight + 'px';
    body.style.opacity = '1';
  };

  items.forEach((item) => {
    const body = item.querySelector('.faq-answer');
    if (!body) return;

    body.style.overflow = 'hidden';
    body.style.transition = 'max-height 280ms ease, opacity 200ms ease';
    body.style.willChange = 'max-height, opacity';

    if (item.classList.contains('open')) {
      body.style.maxHeight = body.scrollHeight + 'px';
      body.style.opacity = '1';
    } else {
      body.style.maxHeight = '0px';
      body.style.opacity = '0';
    }

    const btn = item.querySelector('.faq-question');
    if (!btn) return;

    btn.addEventListener('click', () => {
      const isOpen = item.classList.contains('open');
      items.forEach((i) => {
        if (i !== item) closeItem(i);
      });
      isOpen ? closeItem(item) : openItem(item);
    });
  });

  window.addEventListener('resize', () => {
    items.forEach((item) => {
      if (!item.classList.contains('open')) return;
      const body = item.querySelector('.faq-answer');
      if (body) body.style.maxHeight = body.scrollHeight + 'px';
    });
  });
}

/* =========================
   MATERIALS SLIDER
========================= */
function initMaterialsSlider() {
  const slides = document.querySelectorAll('.materials-slide');
  const dots = document.querySelectorAll('.materials-dot');
  const next = document.querySelector('.materials-slider__arrow--next');
  const prev = document.querySelector('.materials-slider__arrow--prev');
  if (!slides.length || !dots.length || !next || !prev) return;

  let index = 0;

  function show(n) {
    slides.forEach((s) => s.classList.remove('materials-slide--active'));
    dots.forEach((d) => d.classList.remove('materials-dot--active'));
    slides[n].classList.add('materials-slide--active');
    dots[n].classList.add('materials-dot--active');
  }

  next.addEventListener('click', () => {
    index = (index + 1) % slides.length;
    show(index);
  });

  prev.addEventListener('click', () => {
    index = (index - 1 + slides.length) % slides.length;
    show(index);
  });

  dots.forEach((dot) => {
    dot.addEventListener('click', () => {
      const i = Number(dot.dataset.materialsDot);
      if (Number.isNaN(i)) return;
      index = i;
      show(index);
    });
  });

  show(0);
}

/* =========================
   TESTIMONIAL SLIDER
========================= */
function initTestimonialSlider() {
  const slides = document.querySelectorAll('.testimonial-slide');
  const dots = document.querySelectorAll('.testimonial-dot');
  const prev = document.querySelector('.testimonial-arrow--prev');
  const next = document.querySelector('.testimonial-arrow--next');

  if (!slides.length || !dots.length || !prev || !next) return;

  let index = 0;

  function show(n) {
    slides.forEach((s) => s.classList.remove('testimonial-slide--active'));
    dots.forEach((d) => d.classList.remove('testimonial-dot--active'));
    slides[n].classList.add('testimonial-slide--active');
    dots[n].classList.add('testimonial-dot--active');
  }

  next.addEventListener('click', () => {
    index = (index + 1) % slides.length;
    show(index);
  });

  prev.addEventListener('click', () => {
    index = (index - 1 + slides.length) % slides.length;
    show(index);
  });

  dots.forEach((dot) => {
    dot.addEventListener('click', () => {
      const i = Number(dot.dataset.testimonialDot);
      if (Number.isNaN(i)) return;
      index = i;
      show(index);
    });
  });

  show(0);
}

/* =========================
   INSTAGRAM DRAG SCROLL
========================= */
function enableInstagramDragScroll() {
  const list = document.querySelector('.footer-instagram__list');
  if (!list) return;

  let isDown = false;
  let startX = 0;
  let scrollLeft = 0;

  list.addEventListener('pointerdown', (e) => {
    isDown = true;
    list.setPointerCapture(e.pointerId);
    startX = e.clientX;
    scrollLeft = list.scrollLeft;
  });

  list.addEventListener('pointermove', (e) => {
    if (!isDown) return;
    const walk = e.clientX - startX;
    list.scrollLeft = scrollLeft - walk;
  });

  list.addEventListener('pointerup', (e) => {
    isDown = false;
    list.releasePointerCapture(e.pointerId);
  });

  list.addEventListener('pointercancel', () => {
    isDown = false;
  });

  list.addEventListener(
    'wheel',
    (e) => {
      if (Math.abs(e.deltaX) > Math.abs(e.deltaY)) return;
      e.preventDefault();
      list.scrollLeft += e.deltaY * 0.8;
    },
    { passive: false }
  );
}

/* =========================
   PRODUCT CART
========================= */
function initProductCart() {
  const tabs = document.querySelectorAll('.product-cart__tab');
  const panels = document.querySelectorAll('.product-cart__panel');

  if (tabs.length && panels.length) {
    tabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const target = tab.getAttribute('data-tab');

        tabs.forEach((t) => t.classList.remove('is-active'));
        tab.classList.add('is-active');

        panels.forEach((p) => p.classList.remove('is-active'));
        const panel = document.querySelector(`.product-cart__panel[data-panel="${target}"]`);
        if (panel) panel.classList.add('is-active');
      });
    });
  }

  const minus = document.querySelector('[data-qty-minus]');
  const plus = document.querySelector('[data-qty-plus]');
  const input = document.querySelector('.product-cart__qty-input');

  if (minus && plus && input) {
    minus.addEventListener('click', () => {
      const v = Math.max(1, parseInt(input.value || '1', 10) - 1);
      input.value = v;
    });

    plus.addEventListener('click', () => {
      const v = Math.max(1, parseInt(input.value || '1', 10) + 1);
      input.value = v;
    });

    input.addEventListener('input', () => {
      let v = parseInt(input.value || '1', 10);
      if (Number.isNaN(v) || v < 1) v = 1;
      input.value = v;
    });
  }

  const volumeBtns = document.querySelectorAll('.product-cart__volume-btn');
  const specVolume = document.querySelector('[data-spec-volume]');

  if (volumeBtns.length) {
    volumeBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        volumeBtns.forEach((b) => b.classList.remove('is-active'));
        btn.classList.add('is-active');

        const v = btn.getAttribute('data-volume');
        if (specVolume && v) specVolume.textContent = `${v} ml`;
      });
    });
  }

  const mainImg = document.getElementById('productCartMainImage');
  const thumbs = document.querySelectorAll('.product-cart__thumb');

  if (mainImg && thumbs.length) {
    thumbs.forEach((thumb) => {
      thumb.addEventListener('click', () => {
        const src = thumb.getAttribute('data-img');
        if (src) mainImg.src = src;

        thumbs.forEach((t) => t.classList.remove('is-active'));
        thumb.classList.add('is-active');
      });
    });
  }

  const ratingWrap = document.querySelector('[data-rating]');
  if (ratingWrap) {
    const stars = ratingWrap.querySelectorAll('.product-cart__star');
    const hidden = ratingWrap.querySelector('[data-rating-value]');
    let lockedValue = parseInt(hidden?.value || '0', 10);

    const paint = (n) => {
      stars.forEach((s) => {
        const v = parseInt(s.getAttribute('data-star'), 10);
        s.classList.toggle('is-on', v <= n);
      });
    };

    paint(lockedValue);

    stars.forEach((star) => {
      star.addEventListener('mouseenter', () => {
        const v = parseInt(star.getAttribute('data-star'), 10);
        paint(v);
      });

      star.addEventListener('click', () => {
        const v = parseInt(star.getAttribute('data-star'), 10);
        lockedValue = v;
        if (hidden) hidden.value = String(v);
        paint(v);
      });
    });

    ratingWrap.addEventListener('mouseleave', () => {
      paint(lockedValue);
    });
  }
}

/* =========================
   Auth modal 
========================= */
function authModalInit() {
  const modal = document.getElementById('authModal');
  if (!modal) return;

  const dialog = modal.querySelector('.modal__dialog');
  const title = modal.querySelector('#authModalTitle');
  const tabButtons = modal.querySelectorAll('[data-auth-tab]');
  const panels = {
    login: modal.querySelector('#authPanelLogin'),
    register: modal.querySelector('#authPanelRegister'),
    reset: modal.querySelector('#authPanelReset'),
  };
  const titles = {
    login: 'Вхід',
    register: 'Реєстрація',
    reset: 'Відновлення паролю',
  };

  function lockScroll(lock) {
    document.documentElement.style.overflow = lock ? 'hidden' : '';
  }

  function setTab(nextTab) {
    const activeTab = titles[nextTab] ? nextTab : 'login';

    tabButtons.forEach((btn) => {
      const active = btn.getAttribute('data-auth-tab') === activeTab;
      btn.setAttribute('aria-selected', active ? 'true' : 'false');
    });

    Object.entries(panels).forEach(([key, panel]) => {
      if (!panel) return;
      panel.hidden = key !== activeTab;
    });

    if (title) title.textContent = titles[activeTab];
  }

  function openModal(initialTab) {
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    lockScroll(true);
    setTab(titles[initialTab] ? initialTab : 'login');
    if (dialog) setTimeout(() => dialog.focus(), 0);
  }

  function closeModal() {
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    lockScroll(false);
  }

  document.querySelectorAll('[data-open-auth]').forEach((btn) => {
    btn.addEventListener('click', () => {
      openModal(btn.getAttribute('data-open-auth'));
    });
  });

  modal.querySelectorAll('[data-close-modal]').forEach((el) => {
    el.addEventListener('click', closeModal);
  });

  document.addEventListener('keydown', (e) => {
    if (!modal.classList.contains('is-open')) return;
    if (e.key === 'Escape') closeModal();
  });

  tabButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      setTab(btn.getAttribute('data-auth-tab'));
    });
  });

  modal.querySelectorAll('[data-auth-switch]').forEach((a) => {
    a.addEventListener('click', (e) => {
      e.preventDefault();
      setTab(a.getAttribute('data-auth-switch'));
    });
  });
}


function authModalinit() {
  authModalInit();
}

/* =========================
   SIMPLE SLIDERS (gallery/reviews)
========================= */
function makeDots(container, count, cls, onClick) {
  container.innerHTML = '';
  const dots = [];
  for (let i = 0; i < count; i++) {
    const b = document.createElement('button');
    b.type = 'button';
    b.className = cls;
    b.addEventListener('click', () => onClick(i));
    container.appendChild(b);
    dots.push(b);
  }
  return dots;
}

function setActive(dots, idx) {
  dots.forEach((d, i) => d.classList.toggle('is-active', i === idx));
}

function initSimpleSlider(root, opts) {
  const track = root.querySelector(opts.trackSel);
  const pages = Array.from(root.querySelectorAll(opts.pageSel));
  const dotsWrap = root.querySelector(opts.dotsSel);
  const prev = opts.prevSel ? root.querySelector(opts.prevSel) : null;
  const next = opts.nextSel ? root.querySelector(opts.nextSel) : null;

  if (!track || pages.length === 0 || !dotsWrap) return;

  let idx = 0;
  const dots = makeDots(dotsWrap, pages.length, opts.dotClass, (i) => {
    idx = i;
    render();
  });

  function render() {
    if (idx < 0) idx = 0;
    if (idx > pages.length - 1) idx = pages.length - 1;
    track.style.transform = `translateX(${-idx * 100}%)`;
    setActive(dots, idx);
    if (prev) prev.disabled = idx === 0;
    if (next) next.disabled = idx === pages.length - 1;
  }

  if (prev) prev.addEventListener('click', () => { idx--; render(); });
  if (next) next.addEventListener('click', () => { idx++; render(); });

  render();
}

function initGalleryAndReviewsSliders() {
  const gallery = document.querySelector('[data-slider="gallery"]');
  if (gallery) {
    initSimpleSlider(gallery, {
      trackSel: '.slider__track',
      pageSel: '.slider__page',
      dotsSel: '.slider__dots',
      prevSel: '.slider__arrow--prev',
      nextSel: '.slider__arrow--next',
      dotClass: 'slider__dot'
    });
  }

  const reviews = document.querySelector('[data-slider="reviews"]');
  if (reviews) {
    initSimpleSlider(reviews, {
      trackSel: '.reviews__track',
      pageSel: '.reviews__page',
      dotsSel: '.reviews__dots',
      prevSel: null,
      nextSel: null,
      dotClass: 'reviews__dot'
    });
  }
}

/* =========================
   Cart page logic 
========================= */
function initCartPage() {
  const cartList = document.getElementById('cartList');
  if (!cartList) return; 

  const itemsCountEl = document.querySelector('[data-items-count]');
  const sumProductsEl = document.querySelector('[data-sum-products]');
  const sumDiscountEl = document.querySelector('[data-sum-discount]');
  const sumShippingEl = document.querySelector('[data-sum-shipping]');
  const sumTotalEl = document.querySelector('[data-sum-total]');
  const titleBadgeEl = document.querySelector('[data-cart-badge]');

  function formatUAH(num) {
    const n = Math.round(Number(num) || 0);
    return `${n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ' ')} грн.`;
  }

  function clampQty(val) {
    const n = parseInt(val, 10);
    if (!Number.isFinite(n) || n < 1) return 1;
    return n;
  }

  function recalc() {
    const items = Array.from(cartList.querySelectorAll('.cart-item'));
    let totalSum = 0;

    items.forEach((item) => {
      const unit = Number(item.getAttribute('data-price')) || 0;
      const input = item.querySelector('.qty__input');
      const qty = clampQty(input ? input.value : 1);

      totalSum += unit * qty;

      const linePriceEl = item.querySelector('[data-line-price]');
      if (linePriceEl) linePriceEl.textContent = formatUAH(unit * qty);
    });

    if (itemsCountEl) itemsCountEl.textContent = String(items.length);
    if (titleBadgeEl) titleBadgeEl.textContent = items.length ? `(${items.length})` : '';
    if (sumProductsEl) sumProductsEl.textContent = formatUAH(totalSum);

    const discount = 0;
    const shipping = 0;
    if (sumDiscountEl) sumDiscountEl.textContent = formatUAH(discount);
    if (sumShippingEl) sumShippingEl.textContent = formatUAH(shipping);
    if (sumTotalEl) sumTotalEl.textContent = formatUAH(totalSum - discount + shipping);
  }

  cartList.addEventListener('click', (e) => {
    const btn = e.target.closest('button');
    if (!btn) return;

    const item = btn.closest('.cart-item');
    if (!item) return;

    if (btn.hasAttribute('data-remove')) {
      item.remove();
      recalc();
      return;
    }

    const qtyWrap = btn.closest('[data-qty]');
    if (!qtyWrap) return;

    const input = qtyWrap.querySelector('.qty__input');
    if (!input) return;

    const current = clampQty(input.value);

    if (btn.hasAttribute('data-minus')) {
      input.value = String(Math.max(1, current - 1));
      recalc();
    }

    if (btn.hasAttribute('data-plus')) {
      input.value = String(current + 1);
      recalc();
    }
  });

  cartList.addEventListener('input', (e) => {
    const input = e.target.closest('.qty__input');
    if (!input) return;
    input.value = String(clampQty(input.value));
    recalc();
  });

  recalc();
}

/* =========================
   Account page modals
========================= */
(function initAccountPage() {
  const menuModal = document.getElementById('accountMenuModal');
  const passModal = document.getElementById('passwordModal');
  const openMenuBtn = document.querySelector('[data-account-menu-open]');
  const openPassBtn = document.querySelector('[data-pass-open]');

  function lockScroll(lock) {
    document.documentElement.style.overflow = lock ? 'hidden' : '';
  }

  function openModal(modal) {
    if (!modal) return;
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    lockScroll(true);

    const dialog = modal.querySelector('[role="dialog"]');
    if (dialog) setTimeout(() => dialog.focus(), 0);
  }

  function closeModal(modal) {
    if (!modal) return;
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');

    const anyOpen = document.querySelector('.modal.is-open');
    if (!anyOpen) lockScroll(false);
  }

  if (openMenuBtn && menuModal) {
    openMenuBtn.addEventListener('click', () => openModal(menuModal));
  }

  if (menuModal) {
    menuModal.querySelectorAll('[data-acc-close]').forEach((el) => {
      el.addEventListener('click', () => closeModal(menuModal));
    });
  }

  if (openPassBtn && passModal) {
    openPassBtn.addEventListener('click', () => openModal(passModal));
  }

  if (passModal) {
    passModal.querySelectorAll('[data-pass-close]').forEach((el) => {
      el.addEventListener('click', () => closeModal(passModal));
    });
  }

  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;

    if (passModal && passModal.classList.contains('is-open')) {
      closeModal(passModal);
      return;
    }
    if (menuModal && menuModal.classList.contains('is-open')) {
      closeModal(menuModal);
    }
  });
})();

(function initAccountPasswordBehavior() {
  const openPassBtn = document.querySelector('[data-pass-open]');
  const inlineWrap = document.querySelector('[data-pass-inline]');
  const passModal = document.getElementById('passwordModal');

  if (!openPassBtn) return;

  function isMobile() {
    return window.matchMedia('(max-width: 768px)').matches;
  }

  function lockScroll(lock) {
    document.documentElement.style.overflow = lock ? 'hidden' : '';
  }

  function openModal(modal) {
    if (!modal) return;
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    lockScroll(true);
    const dialog = modal.querySelector('[role="dialog"]');
    if (dialog) setTimeout(() => dialog.focus(), 0);
  }

  function closeModal(modal) {
    if (!modal) return;
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    lockScroll(false);
  }

  openPassBtn.addEventListener('click', () => {
    if (isMobile()) {
      openModal(passModal);
      return;
    }

    if (!inlineWrap) return;
    const willShow = inlineWrap.hasAttribute('hidden');
    if (willShow) inlineWrap.removeAttribute('hidden');
    else inlineWrap.setAttribute('hidden', '');
  });

  if (passModal) {
    passModal.querySelectorAll('[data-pass-close]').forEach((el) => {
      el.addEventListener('click', () => closeModal(passModal));
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && passModal.classList.contains('is-open')) {
        closeModal(passModal);
      }
    });
  }

  window.addEventListener('resize', () => {
    if (!isMobile() && passModal && passModal.classList.contains('is-open')) {
      closeModal(passModal);
    }
  });
})();

/* account tabs */
(function () {
  const tabs = document.querySelectorAll('[data-acc-tab]');
  const navLinks = document.querySelectorAll('[data-acc-nav]');
  if (!tabs.length || !navLinks.length) return;

  const menuModal = document.getElementById('accountMenuModal');

  function setActiveTab(name){
    tabs.forEach((t) => t.classList.toggle('is-active', t.getAttribute('data-acc-tab') === name));

    navLinks.forEach((a) => {
      const active = a.getAttribute('data-acc-nav') === name;

      if (a.classList.contains('account-nav__item')) {
        a.classList.toggle('account-nav__item--active', active);
      }
      if (a.classList.contains('acc-menu-item')) {
        a.classList.toggle('acc-menu-item--active', active);
      }
    });
  }

  navLinks.forEach((a) => {
    a.addEventListener('click', (e) => {
      e.preventDefault();
      const name = a.getAttribute('data-acc-nav');
      if (!name) return;

      setActiveTab(name);

      if (menuModal && menuModal.classList.contains('is-open')) {
        menuModal.classList.remove('is-open');
        menuModal.setAttribute('aria-hidden', 'true');
        if (!document.querySelector('.modal.is-open')) document.documentElement.style.overflow = '';
      }
    });
  });

  setActiveTab('profile');
})();

/* account mobile title */
(function () {
  const mobileTitles = document.querySelectorAll('[data-acc-mobile-title]');
  const mobileLinks = document.querySelectorAll('.acc-menu-item[data-acc-nav]');
  const menuModal = document.getElementById('accountMenuModal');

  if (!mobileTitles.length || !mobileLinks.length) return;

  function setMobileTitle(title) {
    mobileTitles.forEach(el => {
      el.textContent = title;
    });
  }

  mobileLinks.forEach(link => {
    link.addEventListener('click', (e) => {
      e.preventDefault();

      const title = link.dataset.accTitle;
      if (!title) return;

      setMobileTitle(title);

      if (menuModal?.classList.contains('is-open')) {
        menuModal.classList.remove('is-open');
        menuModal.setAttribute('aria-hidden', 'true');
        document.documentElement.style.overflow = '';
      }
    });
  });
})();

/* account orders */
(function () {
  const root = document.querySelector('[data-acc-tab="orders"]');
  if (!root) return;

  const filterBtns = Array.from(root.querySelectorAll('[data-orders-filter]'));
  const orders = Array.from(root.querySelectorAll('.acc-order'));
  const toggles = Array.from(root.querySelectorAll('[data-order-toggle]'));

  function applyFilter(key) {
    orders.forEach((o) => {
      const st = o.getAttribute('data-order-status');
      const show = (key === 'all') || (st === key);
      o.style.display = show ? '' : 'none';
    });
  }

  filterBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      filterBtns.forEach((b) => b.classList.remove('is-active'));
      btn.classList.add('is-active');
      applyFilter(btn.getAttribute('data-orders-filter'));
    });
  });

  toggles.forEach((btn) => {
    btn.addEventListener('click', () => {
      const card = btn.closest('.acc-order');
      if (!card) return;

      const body = card.querySelector('.acc-order__body');
      if (!body) return;

      const chev = btn.querySelector('.acc-order__chev');
      const isOpen = !body.hasAttribute('hidden');

      if (isOpen) {
        body.setAttribute('hidden', '');
        btn.setAttribute('aria-expanded', 'false');
        if (chev) chev.textContent = '▾';
      } else {
        body.removeAttribute('hidden');
        btn.setAttribute('aria-expanded', 'true');
        if (chev) chev.textContent = '▴';
      }
    });
  });

  applyFilter('all');
})();

/* account address */
(function () {
  const tab = document.querySelector('[data-acc-tab="address"]');
  if (!tab) return;

  const formWrap = tab.querySelector('[data-address-form]');
  const editBtns = Array.from(tab.querySelectorAll('[data-address-edit]'));
  const cancelBtn = tab.querySelector('[data-address-cancel]');

  function openForm() {
    if (!formWrap) return;
    formWrap.removeAttribute('hidden');
  }

  function closeForm() {
    if (!formWrap) return;
    formWrap.setAttribute('hidden', '');
  }

  editBtns.forEach((btn) => {
    btn.addEventListener('click', () => openForm());
  });

  if (cancelBtn) cancelBtn.addEventListener('click', () => closeForm());
})();

/* =========================
   BOOTSTRAP
========================= */
document.addEventListener('DOMContentLoaded', () => {
  initLangSwitch();
  initBurger();

  authModalInit();  
  initCartPage();

  initHeroSlider();
  initBestsellersSlider();
  initNewItemsSlider();
  initNewsletterForm();
  initFaqAccordion();
  initMaterialsSlider();
  initTestimonialSlider();

  enableInstagramDragScroll();
  initProductCart();

  initGalleryAndReviewsSliders();
  setCurrentYear();
});
