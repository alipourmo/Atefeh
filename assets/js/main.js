/* =====================================================================
   Atefeh Autism Center — front-end behaviour
   Progressive enhancement only: everything works without JS.
   ===================================================================== */
(function () {
  'use strict';

  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Mobile navigation ---------------------------------- */
  var toggle = document.getElementById('nav-toggle');
  var nav = document.getElementById('main-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      var open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    // Close on Escape
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) {
        nav.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
        toggle.focus();
      }
    });
  }

  /* ---------- Toast helper ---------------------------------------- */
  var toastEl = document.getElementById('toast');
  var toastTimer = null;
  function showToast(message) {
    if (!toastEl) { return; }
    toastEl.textContent = message;
    toastEl.classList.add('is-visible');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () {
      toastEl.classList.remove('is-visible');
    }, 2600);
  }

  /* ---------- Copy to clipboard ----------------------------------- */
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-copy]');
    if (!btn) { return; }
    e.preventDefault();

    var text = btn.getAttribute('data-copy-text');
    if (!text) {
      var sel = btn.getAttribute('data-copy');
      var src = sel ? document.querySelector(sel) : null;
      text = src ? (src.textContent || '') : '';
    }
    text = (text || '').trim();
    if (!text) { return; }

    function done() { showToast('کپی شد ✓'); }
    if (navigator.clipboard && navigator.clipboard.writeText) {
      navigator.clipboard.writeText(text).then(done).catch(function () { fallbackCopy(text, done); });
    } else {
      fallbackCopy(text, done);
    }
  });

  function fallbackCopy(text, done) {
    var ta = document.createElement('textarea');
    ta.value = text;
    ta.setAttribute('readonly', '');
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    try { document.execCommand('copy'); done(); } catch (err) { /* ignore */ }
    document.body.removeChild(ta);
  }

  /* ---------- Lightbox -------------------------------------------- */
  var lightbox = document.getElementById('lightbox');
  var lightboxContent = document.getElementById('lightbox-content');
  var lastFocused = null;

  function openLightbox(src, type, caption) {
    if (!lightbox || !lightboxContent) { return; }
    lastFocused = document.activeElement;
    lightboxContent.innerHTML = '';

    var media;
    if (type === 'video') {
      if (/\.(mp4|webm|ogg)$/i.test(src)) {
        media = document.createElement('video');
        media.src = src;
        media.controls = true;
        media.preload = 'metadata';
        media.setAttribute('playsinline', '');
      } else {
        // External video URL (e.g. YouTube) — embed
        media = document.createElement('iframe');
        media.src = src;
        media.title = caption || 'ویدیو';
        media.allow = 'accelerometer; encrypted-media; picture-in-picture; fullscreen';
        media.allowFullscreen = true;
        media.style.width = 'min(900px, 100%)';
        media.style.aspectRatio = '16 / 9';
        media.style.border = '0';
        media.style.background = '#000';
      }
    } else {
      media = document.createElement('img');
      media.src = src;
      media.alt = caption || 'تصویر گالری';
    }
    lightboxContent.appendChild(media);

    if (caption) {
      var cap = document.createElement('p');
      cap.className = 'lightbox-caption';
      cap.textContent = caption;
      lightboxContent.appendChild(cap);
    }

    lightbox.hidden = false;
    lightbox.classList.add('is-open');
    document.body.style.overflow = 'hidden';
    var closeBtn = lightbox.querySelector('.lightbox-close');
    if (closeBtn) { closeBtn.focus(); }
  }

  function closeLightbox() {
    if (!lightbox || !lightboxContent) { return; }
    lightbox.classList.remove('is-open');
    lightbox.hidden = true;
    lightboxContent.innerHTML = ''; // stop video/audio
    document.body.style.overflow = '';
    if (lastFocused && lastFocused.focus) { lastFocused.focus(); }
  }

  document.addEventListener('click', function (e) {
    var item = e.target.closest('[data-lightbox-src]');
    if (item) {
      e.preventDefault();
      openLightbox(item.getAttribute('data-lightbox-src'),
        item.getAttribute('data-lightbox-type') || 'image',
        item.getAttribute('data-lightbox-caption') || '');
      return;
    }
    if (lightbox && lightbox.classList.contains('is-open')) {
      if (e.target === lightbox || e.target.closest('.lightbox-close')) {
        closeLightbox();
      }
    }
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && lightbox && lightbox.classList.contains('is-open')) {
      closeLightbox();
    }
  });

  /* ---------- Delete confirmations (admin) ------------------------ */
  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (form.matches('[data-confirm]')) {
      var msg = form.getAttribute('data-confirm') || 'آیا مطمئن هستید؟';
      if (!window.confirm(msg)) {
        e.preventDefault();
      }
    }
  });

  /* ---------- Auto-dismiss alerts (accessibility-friendly: user can
       also close them manually; no animation if reduced motion) ----- */
  document.querySelectorAll('.alert[data-auto-dismiss]').forEach(function (el) {
    setTimeout(function () {
      el.style.display = 'none';
    }, 8000);
  });

  /* ---------- Hairline figure (hero) ------------------------------
     Pointer parallax for the decorative line field. Fine pointers only,
     never under prefers-reduced-motion; purely visual, aria-hidden. */
  var heroEl = document.querySelector('.hero');
  if (heroEl && !reduceMotion && window.matchMedia('(pointer: fine)').matches) {
    heroEl.addEventListener('pointermove', function (e) {
      var r = heroEl.getBoundingClientRect();
      var x = ((e.clientX - r.left) / r.width - 0.5) * 16;
      var y = ((e.clientY - r.top) / r.height - 0.5) * 12;
      heroEl.style.setProperty('--fig-x', x.toFixed(1) + 'px');
      heroEl.style.setProperty('--fig-y', y.toFixed(1) + 'px');
    });
    heroEl.addEventListener('pointerleave', function () {
      heroEl.style.setProperty('--fig-x', '0px');
      heroEl.style.setProperty('--fig-y', '0px');
    });
  }
})();


// Render consistent Lucide icons used across the public website.
document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
    }
});
