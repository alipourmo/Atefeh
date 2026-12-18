/* =====================================================================
   Atefeh Autism Center — front-end behaviour
   Progressive enhancement only: everything works without JS.
   ===================================================================== */
(function () {
  'use strict';

  document.documentElement.classList.add('js-enabled');
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Hero video (popup) ---------------------------------- */
  var heroPlay = document.querySelector('.hero-play');
  if (heroPlay) {
    heroPlay.addEventListener('click', function () {
      openLightbox(heroPlay.getAttribute('data-video') || '', 'video', 'ویدیوی معرفی مرکز');
    });
  }

  /* ---------- Mobile navigation ---------------------------------- */
  var toggle = document.getElementById('nav-toggle');
  var nav = document.getElementById('main-nav');
  if (toggle && nav) {
    var dropdowns = Array.prototype.slice.call(nav.querySelectorAll('.nav-dropdown'));

    function closeAllDropdowns() {
      dropdowns.forEach(function (item) {
        item.classList.remove('is-open');
        var button = item.querySelector('.nav-dropdown-toggle');
        if (button) { button.setAttribute('aria-expanded', 'false'); }
      });
    }

    function setMenuOpen(open) {
      nav.classList.toggle('is-open', open);
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      toggle.setAttribute('aria-label', open ? 'بستن منو' : 'باز کردن منو');
      document.documentElement.classList.toggle('nav-open', open);
      if (!open) { closeAllDropdowns(); }

      // Lucide replaces its placeholder with SVG, so rebuild it for the X/menu state.
      var icon = document.createElement('i');
      icon.setAttribute('data-lucide', open ? 'x' : 'menu');
      icon.setAttribute('aria-hidden', 'true');
      toggle.replaceChildren(icon);
      if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
      }
    }

    toggle.addEventListener('click', function () {
      setMenuOpen(!nav.classList.contains('is-open'));
    });
    nav.addEventListener('click', function (e) {
      var groupButton = e.target.closest('.nav-dropdown-toggle');
      if (groupButton) {
        e.preventDefault();
        var group = groupButton.closest('.nav-dropdown');
        var open = !group.classList.contains('is-open');
        closeAllDropdowns();
        group.classList.toggle('is-open', open);
        groupButton.setAttribute('aria-expanded', open ? 'true' : 'false');
        return;
      }
      if (e.target.closest('a')) {
        closeAllDropdowns();
        if (nav.classList.contains('is-open')) { setMenuOpen(false); }
      }
    });
    document.addEventListener('click', function (e) {
      if (!e.target.closest('.nav-dropdown')) { closeAllDropdowns(); }
    });
    document.addEventListener('keydown', function (e) {
      if (e.key !== 'Escape') { return; }
      var openGroup = nav.querySelector('.nav-dropdown.is-open');
      if (openGroup) {
        var groupButton = openGroup.querySelector('.nav-dropdown-toggle');
        closeAllDropdowns();
        if (groupButton) { groupButton.focus(); }
      } else if (nav.classList.contains('is-open')) {
        setMenuOpen(false);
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
      var videoPath = src;
      try { videoPath = new URL(src, window.location.href).pathname; } catch (err) { /* keep raw URL */ }
      var videoExt = (videoPath.match(/\.([a-z0-9]+)$/i) || [])[1];
      if (/^(mp4|webm|ogg)$/i.test(videoExt || '')) {
        media = document.createElement('video');
        media.controls = true;
        media.preload = 'metadata';
        media.setAttribute('playsinline', '');
        media.setAttribute('aria-label', caption || 'ویدیو');
        media.addEventListener('error', function () {
          if (!lightboxContent || !lightbox.classList.contains('is-open')) { return; }
          var error = document.createElement('p');
          error.className = 'lightbox-caption';
          error.textContent = 'ویدیو بارگذاری نشد. می‌توانید فایل را در صفحه‌ای جداگانه باز کنید.';
          var directLink = document.createElement('a');
          directLink.href = src;
          directLink.target = '_blank';
          directLink.rel = 'noopener noreferrer';
          directLink.textContent = 'باز کردن فایل ویدیو';
          directLink.className = 'lightbox-caption';
          lightboxContent.appendChild(error);
          lightboxContent.appendChild(directLink);
        }, { once: true });
        var source = document.createElement('source');
        source.src = src;
        source.type = videoExt.toLowerCase() === 'mp4' ? 'video/mp4' :
          (videoExt.toLowerCase() === 'webm' ? 'video/webm' : 'video/ogg');
        media.appendChild(source);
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
    if (type === 'video' && media.tagName === 'VIDEO') {
      media.load();
      var playAttempt = media.play();
      if (playAttempt && typeof playAttempt.catch === 'function') { playAttempt.catch(function () {}); }
    }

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

})();


// Render consistent Lucide icons used across the public website.
document.addEventListener('DOMContentLoaded', () => {
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
        window.lucide.createIcons();
    }
});
