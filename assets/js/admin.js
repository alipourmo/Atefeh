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
})();
