<?php
/**
 * =============================================================================
 * appearance.php - the Appearance panel (text size, width, colour)
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 4 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * The three groups of radios use the plain form pattern from the notes
 * (p65-66). JavaScript copies the checked value onto <html> as data-text /
 * data-width / data-theme and keeps the choice in localStorage, so the styles in
 * css/style.css can switch without a page reload.
 * =============================================================================
 */

declare(strict_types=1);

$pageTitle  = 'Appearance - Wiktionary';
$activePage = 'appearance';

require __DIR__ . '/includes/header.php';

$groups = [
    'text' => [
        'legend'  => 'Text',
        'options' => ['small' => 'Small', 'standard' => 'Standard', 'large' => 'Large'],
    ],
    'width' => [
        'legend'  => 'Width',
        'options' => ['standard' => 'Standard', 'wide' => 'Wide'],
    ],
    'color' => [
        'legend'  => 'Color (beta)',
        'options' => ['auto' => 'Automatic', 'light' => 'Light', 'dark' => 'Dark'],
    ],
];
?>
<section class="wk-appearance-page">
  <nav class="wk-breadcrumb" aria-label="Breadcrumb">
    <a href="index.php">Home</a> <span>/</span> <span aria-current="page">Appearance</span>
  </nav>

  <div class="row g-4">
    <div class="col-12 col-lg-6">
      <h1 class="wk-page-title">Appearance</h1>
      <p class="wk-lead">
        These settings change the text size, the page width and the colour theme.
        The choice is remembered in this browser, and the panel on the right of the
        Contact page uses the same values.
      </p>

      <form class="wk-prefs" id="appearance-form" action="appearance.php" method="post">
        <?php foreach ($groups as $name => $group): ?>
          <fieldset class="wk-prefs__group">
            <legend class="wk-prefs__legend"><?php echo wk_escape($group['legend']); ?></legend>
            <?php foreach ($group['options'] as $value => $label): ?>
              <?php $id = 'appearance-' . $name . '-' . $value; ?>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="<?php echo $name; ?>"
                       id="<?php echo $id; ?>" value="<?php echo $value; ?>">
                <label class="form-check-label" for="<?php echo $id; ?>"><?php echo wk_escape($label); ?></label>
              </div>
            <?php endforeach; ?>
          </fieldset>
        <?php endforeach; ?>

        <p class="wk-prefs__hint mb-0">
          Your choice is stored on this device only.
        </p>
      </form>
    </div>

    <div class="col-12 col-lg-6">
      <div class="wk-prefs__preview">
          <h2 class="h5">Preview</h2>
          <p class="mb-2">This paragraph follows the Text setting.</p>
          <p class="mb-0">
            Width controls the page container; Colour switches between light and dark.
          </p>
      </div>
    </div>
  </div>
</section>

<script>
(function () {
    var form = document.getElementById('appearance-form');
    if (!form) { return; }
    var root = document.documentElement;
    var defaults = { text: 'standard', width: 'standard', color: 'auto' };

    function saved() {
        try { return JSON.parse(localStorage.getItem('wk-appearance') || '{}'); }
        catch (e) { return {}; }
    }

    function apply(name, value) {
        if (name === 'color') {
            var dark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            root.setAttribute('data-theme', value === 'auto' ? (dark ? 'dark' : 'light') : value);
            root.setAttribute('data-bs-theme', value === 'dark' ? 'dark' : 'light');
            return;
        }
        root.setAttribute('data-' + name, value);
    }

    var prefs = Object.assign({}, defaults, saved());
    Object.keys(prefs).forEach(function (name) {
        var input = form.querySelector('input[name="' + name + '"][value="' + prefs[name] + '"]');
        if (input) { input.checked = true; }
        apply(name, prefs[name]);
    });

    form.addEventListener('change', function (event) {
        if (!event.target.matches('input[type="radio"]')) { return; }
        var name = event.target.name;
        var value = event.target.value;
        prefs[name] = value;
        localStorage.setItem('wk-appearance', JSON.stringify(prefs));
        apply(name, value);
    });

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function () {
        if (prefs.color === 'auto') { apply('color', 'auto'); }
    });
})();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>
