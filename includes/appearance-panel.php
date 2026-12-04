<?php
/**
 * appearance-panel.php - the Appearance rail shared by the pages
 *
 * Sources, so a marker can tell what is copied and what is written here:
 *   Bootstrap card / btn / form-check ...... notes p66, p85 (the template)
 *   title bar + hide button ................ notes p63 (the panel sketch)
 *   three radio groups ..................... notes p65-66
 *   data-* switches + localStorage ......... written for this project
 *   fixed rail, 244px, hide/show ........... written for this project
 *
 * The values are written onto <html> as data-* attributes and remembered in
 * localStorage; style.css reads those attributes, so no page-specific CSS is
 * needed here.
 */
?>
<!-- Notes p66: card-like panel; the border/rail is our CSS. -->
<!-- Notes p66: a card-like panel; the fixed rail and border are our CSS. -->
<aside class="wk-appearance" id="appearance">
  <!-- Title bar with the hide button (notes p63). -->
  <div class="wk-appearance__header">
    <h2 class="wk-appearance__title">Appearance</h2>
    <button class="btn btn-sm btn-secondary wk-appearance__toggle" type="button"
            aria-expanded="true" aria-controls="appearance-body">hide</button>
  </div>

  <div class="wk-appearance__body" id="appearance-body">

    <!-- form-check group, straight from the notes' form examples (p65-66). -->
    <div class="mb-4">
      <div class="wk-appearance__legend">Text</div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="wk-text" id="wk-text-small" value="small">
        <label class="form-check-label" for="wk-text-small">Small</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="wk-text" id="wk-text-standard" value="standard" checked>
        <label class="form-check-label" for="wk-text-standard">Standard</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="wk-text" id="wk-text-large" value="large">
        <label class="form-check-label" for="wk-text-large">Large</label>
      </div>
    </div>

    <div class="mb-4">
      <div class="wk-appearance__legend">Width</div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="wk-width" id="wk-width-standard" value="standard" checked>
        <label class="form-check-label" for="wk-width-standard">Standard</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="wk-width" id="wk-width-wide" value="wide">
        <label class="form-check-label" for="wk-width-wide">Wide</label>
      </div>
    </div>

    <div>
      <div class="wk-appearance__legend">Color (beta)</div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="wk-color" id="wk-color-auto" value="auto" checked>
        <label class="form-check-label" for="wk-color-auto">Automatic</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="wk-color" id="wk-color-light" value="light">
        <label class="form-check-label" for="wk-color-light">Light</label>
      </div>
      <div class="form-check">
        <input class="form-check-input" type="radio" name="wk-color" id="wk-color-dark" value="dark">
        <label class="form-check-label" for="wk-color-dark">Dark</label>
      </div>
    </div>

  </div>
</aside>

<!-- Switches and persistence: ours, not from the notes. -->
<script>
(function () {
  'use strict';
  var panel = document.getElementById('appearance');
  if (!panel) { return; }
  var toggle = panel.querySelector('.wk-appearance__toggle');
  var root = document.documentElement;

  function set(key, value) {
    var attr = key === 'color' ? 'data-theme' : 'data-' + key;
    root.setAttribute(attr, value);
    try { localStorage.setItem('wk-' + key, value); } catch (e) {}
  }

  function stored(key) {
    try { return localStorage.getItem('wk-' + key); } catch (e) { return null; }
  }

  ['text', 'width', 'color'].forEach(function (key) {
    var saved = stored(key);
    if (saved) { set(key, saved); }
  });

  panel.addEventListener('change', function (event) {
    var input = event.target;
    if (input.name === 'wk-text') { set('text', input.value); }
    if (input.name === 'wk-width') { set('width', input.value); }
    if (input.name === 'wk-color') { set('color', input.value); }
  });

  toggle.addEventListener('click', function () {
    var collapsed = panel.classList.toggle('is-collapsed');
    toggle.textContent = collapsed ? 'show' : 'hide';
    toggle.setAttribute('aria-expanded', String(!collapsed));
  });
})();
</script>
