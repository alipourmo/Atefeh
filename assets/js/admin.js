/* Admin dashboard behaviour (progressive enhancement). */
(function () {
  'use strict';

  /* Mobile sidebar toggle */
  var toggle = document.getElementById('admin-menu-toggle');
  var sidebar = document.getElementById('admin-sidebar');
  if (toggle && sidebar) {
    toggle.addEventListener('click', function () {
      sidebar.classList.toggle('is-open');
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { sidebar.classList.remove('is-open'); }
    });
  }

  /* Auto-generate slug from Persian/English title */
  var titleInput = document.querySelector('input[name="title"]');
  var slugInput = document.querySelector('input[name="slug"]');
  if (titleInput && slugInput && !slugInput.dataset.touched) {
    slugInput.addEventListener('input', function () { slugInput.dataset.touched = '1'; });
    titleInput.addEventListener('input', function () {
      if (slugInput.dataset.touched) { return; }
      // Persian-safe slug: keep letters/numbers, spaces to dash
      var slug = titleInput.value
        .trim()
        .toLowerCase()
        .replace(/[^\p{L}\p{N}]+/gu, '-')
        .replace(/^-+|-+$/g, '')
        .replace(/-+/g, '-');
      slugInput.value = slug;
    });
  }

  /* Image upload previews */
  document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
    input.addEventListener('change', function () {
      var target = document.getElementById(input.dataset.preview);
      if (!target) { return; }
      var file = input.files && input.files[0];
      if (!file) { return; }
      if (!/^image\//.test(file.type)) { return; }
      var url = URL.createObjectURL(file);
      target.src = url;
      target.hidden = false;
    });
  });

  /* Stats editor: add/remove rows */
  document.querySelectorAll('[data-add-row]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var template = document.getElementById(btn.dataset.addRow);
      var container = document.getElementById(btn.dataset.addRow + '-list');
      if (!template || !container) { return; }
      var html = template.innerHTML.replace(/__INDEX__/g, String(container.children.length));
      var wrap = document.createElement('div');
      wrap.innerHTML = html.trim();
      var node = wrap.firstElementChild;
      container.appendChild(node);
      var first = node.querySelector('input, textarea');
      if (first) { first.focus(); }
    });
  });
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('[data-remove-row]');
    if (!btn) { return; }
    var row = btn.closest('[data-row]');
    if (row) { row.remove(); }
  });

  /* ---------- Rich text editor (textarea.rich → simple WYSIWYG) ---
     Progressive enhancement: without JS the plain textarea still works.
     The hidden textarea stays the source of truth for form submit. */
  function initRichEditor(ta) {
    var id = ta.id || '';
    var label = id ? document.querySelector('label[for="' + id + '"]') : null;
    var labelText = label ? label.textContent.trim() : 'متن';

    var editor = document.createElement('div');
    editor.className = 'rich-editor';

    var toolbar = document.createElement('div');
    toolbar.className = 'rich-toolbar';
    toolbar.setAttribute('role', 'toolbar');
    toolbar.setAttribute('aria-label', 'ابزارهای ویرایش متن');

    var surface = document.createElement('div');
    surface.className = 'rich-surface';
    surface.contentEditable = 'true';
    surface.setAttribute('role', 'textbox');
    surface.setAttribute('aria-multiline', 'true');
    surface.setAttribute('aria-label', labelText);
    surface.innerHTML = ta.value;

    var buttons = [
      { icon: 'bold', label: 'بولد', run: function () { document.execCommand('bold'); }, state: 'bold' },
      { icon: 'italic', label: 'ایتالیک', run: function () { document.execCommand('italic'); }, state: 'italic' },
      { icon: 'underline', label: 'زیرخط', run: function () { document.execCommand('underline'); }, state: 'underline' },
      { icon: 'heading-2', label: 'عنوان بزرگ', run: function () { document.execCommand('formatBlock', false, '<h2>'); } },
      { icon: 'heading-3', label: 'عنوان متوسط', run: function () { document.execCommand('formatBlock', false, '<h3>'); } },
      { icon: 'list', label: 'فهرست', run: function () { document.execCommand('insertUnorderedList'); } },
      { icon: 'quote', label: 'نقل‌قول', run: function () { document.execCommand('formatBlock', false, '<blockquote>'); } },
      { icon: 'link', label: 'درج لینک', run: function () {
          var sel = window.getSelection();
          if (!sel || sel.isCollapsed) { return; }
          var url = prompt('آدرس لینک را وارد کنید (با https://):', 'https://');
          if (url && /^https?:\/\//i.test(url)) {
            document.execCommand('createLink', false, url);
          }
        } },
      { icon: 'remove-formatting', label: 'حذف فرمت', run: function () {
          document.execCommand('removeFormat');
          document.execCommand('formatBlock', false, '<p>');
        } }
    ];

    buttons.forEach(function (def) {
      var b = document.createElement('button');
      b.type = 'button';
      b.title = def.label;
      b.setAttribute('aria-label', def.label);
      if (def.state) { b.dataset.state = def.state; }
      b.innerHTML = '<i data-lucide="' + def.icon + '" aria-hidden="true"></i>';
      // Keep the text selection alive when the toolbar is clicked.
      b.addEventListener('mousedown', function (e) { e.preventDefault(); });
      b.addEventListener('click', function () {
        surface.focus();
        try { def.run(); } catch (e) { /* unsupported command — ignore */ }
        sync();
        updateStates();
      });
      toolbar.appendChild(b);
    });

    function sync() { ta.value = surface.innerHTML; }
    function updateStates() {
      buttons.forEach(function (def) {
        if (!def.state) { return; }
        var b = toolbar.querySelector('[data-state="' + def.state + '"]');
        if (!b) { return; }
        var on = false;
        try { on = document.queryCommandState(def.state); } catch (e) { /* ignore */ }
        b.classList.toggle('is-active', on);
        b.setAttribute('aria-pressed', on ? 'true' : 'false');
      });
    }

    surface.addEventListener('input', sync);
    surface.addEventListener('blur', sync);
    document.addEventListener('selectionchange', function () {
      if (document.activeElement === surface) { updateStates(); }
    });

    ta.classList.remove('form-control', 'rich');
    ta.classList.add('rich-source');
    ta.tabIndex = -1;
    ta.setAttribute('aria-hidden', 'true');

    ta.parentNode.insertBefore(editor, ta);
    editor.appendChild(toolbar);
    editor.appendChild(surface);
    editor.appendChild(ta);
  }

  document.querySelectorAll('textarea.rich').forEach(initRichEditor);

  // The editor changes the DOM after lucide's first pass — render new icons.
  if (window.lucide && typeof window.lucide.createIcons === 'function') {
    window.lucide.createIcons();
  }
})();
