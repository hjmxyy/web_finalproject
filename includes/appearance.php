<?php
/**
 * =============================================================================
 * appearance.php - the Appearance panel that every article page carries
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 4 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * The reference keeps three reader settings in a small panel above the contents
 * box: text size, page width and colour. The panel itself lives here once, so
 * the Item page, the Item Detail page and the help page print it from the same
 * markup; js/appearance.js remembers the reader's choices between pages.
 * =============================================================================
 */

/**
 * wk_appearance() - print the panel, with one radio group per setting.
 *
 * Input : none; the radio values are the ones js/appearance.js and style.css
 *         both know: small/standard/large, standard/wide, auto/light/dark.
 * Output: nothing; the markup goes into the contents column of the page frame.
 */
function wk_appearance(): void
{
    ?>
    <!-- Appearance: a <details> so the panel folds away like the contents box;
         it starts open, and the script closes it on a phone-sized screen. -->
    <details class="wk-appearance" id="appearance" open>
      <summary class="wk-appearance__summary">
        <span class="wk-appearance__title">Appearance</span>
        <!-- Fold control: "hide" while open, "show" once folded (see style.css). -->
        <span class="wk-appearance__toggle" aria-hidden="true"></span>
      </summary>

      <fieldset class="wk-appearance__group">
        <legend class="wk-appearance__legend">Text</legend>
        <label class="wk-appearance__row">
          <input class="wk-appearance__radio" type="radio"
                 name="wk-appearance-text" value="small"> Small
        </label>
        <label class="wk-appearance__row">
          <input class="wk-appearance__radio" type="radio"
                 name="wk-appearance-text" value="standard" checked> Standard
        </label>
        <label class="wk-appearance__row">
          <input class="wk-appearance__radio" type="radio"
                 name="wk-appearance-text" value="large"> Large
        </label>
      </fieldset>

      <fieldset class="wk-appearance__group">
        <legend class="wk-appearance__legend">Width</legend>
        <label class="wk-appearance__row">
          <input class="wk-appearance__radio" type="radio"
                 name="wk-appearance-width" value="standard" checked> Standard
        </label>
        <label class="wk-appearance__row">
          <input class="wk-appearance__radio" type="radio"
                 name="wk-appearance-width" value="wide"> Wide
        </label>
      </fieldset>

      <fieldset class="wk-appearance__group">
        <legend class="wk-appearance__legend">Color (beta)</legend>
        <label class="wk-appearance__row">
          <input class="wk-appearance__radio" type="radio"
                 name="wk-appearance-color" value="auto" checked> Automatic
        </label>
        <label class="wk-appearance__row">
          <input class="wk-appearance__radio" type="radio"
                 name="wk-appearance-color" value="light"> Light
        </label>
        <label class="wk-appearance__row">
          <input class="wk-appearance__radio" type="radio"
                 name="wk-appearance-color" value="dark"> Dark
        </label>
      </fieldset>
    </details>
    <?php
}

/* Home and Contact appearance settings and renderer */

/**
 * =============================================================================
 * appearance.php - the right-hand "Appearance" panel (shared partial)
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * What it does / why:
 *   The reference site (en.wiktionary.org) shows an "Appearance" box in the
 *   right-hand column of every article page: Text (Small / Standard / Large),
 *   Width (Standard / Wide) and Color (Automatic / Light / Dark). This file
 *   draws that box and stores the reader's choice in $_SESSION plus a 30-day
 *   cookie, so the setting survives a page change and a browser restart.
 *
 *   It is a shared partial (Part II: common code goes in includes/, not copied
 *   into every page). The markup is the plain form pattern:
 *       - form-field / input.radio / label[for]      (radio button row)
 *       - foreach (...) : ... endforeach;            (build the 8 radios)
 *       - if (...) echo 'checked';                   (mark the saved choice)
 *       - <form method="POST">  +  header('Location: ...')
 *
 * How to use it (two lines per page):
 *
 *     // item.php - at the very top, BEFORE any HTML output
 *     require __DIR__ . '/includes/appearance.php';
 *     wk_appearance_handle_post('item.php');
 *
 *     // item.php - where the panel should appear (right column)
 *     wk_appearance_render('item.php');
 *
 *   The <html> tag then reads:
 *     <html data-text="<?= wk_appearance_current()['text'] ?>"
 *           data-width="<?= ... ?>" data-theme="<?= ... ?>">
 *   so style.css can react with attribute selectors. A helper is provided:
 *     wk_appearance_attributes()
 *
 * Input  : $_POST (csrf_token, text, width, color, action) for the save form.
 * Output : wk_appearance_render() prints the panel; handle_post() may redirect.
 * =============================================================================
 */

/* -----------------------------------------------------------------------------
 * Storage settings. The cookie only mirrors the session so a reader who closes
 * the browser does not lose the choice.
 * -------------------------------------------------------------------------- */
const WK_APPEARANCE_COOKIE      = 'wk_appearance';
const WK_APPEARANCE_COOKIE_DAYS = 30;

if (session_status() !== PHP_SESSION_ACTIVE) {
    // On a normal XAMPP install the temp folder is writable and this block does
    // nothing. On some Windows machines PHP cannot write there, and then
    // session_start() prints a warning and the panel cannot remember anything,
    // so we fall back to a folder inside the project.
    $sessionDir = session_save_path();
    if ($sessionDir === '' || strpbrk($sessionDir, ';') !== false) {
        $sessionDir = sys_get_temp_dir();
    }
    if (!is_dir($sessionDir) || !is_writable($sessionDir)) {
        $sessionDir = dirname(__DIR__) . '/storage/sessions';
        if (!is_dir($sessionDir)) {
            @mkdir($sessionDir, 0775, true);
        }
        session_save_path($sessionDir);
    }

    // @ keeps a failed start (e.g. no writable folder) from printing warnings
    // into the page. If sessions are unavailable the panel still works: the
    // choice and the CSRF token are then kept in cookies only.
    $GLOBALS['wk_appearance_session'] = @session_start();
}

// Reuse a session already started by Login, Register or Forget Password
if (session_status() === PHP_SESSION_ACTIVE) {
    $GLOBALS['wk_appearance_session'] = true;
}

/** True when PHP sessions could be started on this machine. */
function wk_appearance_has_session(): bool
{
    return !empty($GLOBALS['wk_appearance_session']);
}

/* No session available: keep the CSRF token in a cookie instead. It has to be
 * created here, before the page prints anything, because setcookie() is a
 * header. */
if (!wk_appearance_has_session() && empty($_COOKIE['wk_appearance_token']) && !headers_sent()) {
    $wkToken = bin2hex(random_bytes(16));
    setcookie('wk_appearance_token', $wkToken, [
        'expires'  => time() + WK_APPEARANCE_COOKIE_DAYS * 86400,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    $_COOKIE['wk_appearance_token'] = $wkToken;
}

/* -----------------------------------------------------------------------------
 * The three groups and their allowed values. Everything else (defaults, loops,
 * validation) is derived from this one array, so adding an option later means
 * editing exactly one place.
 * -------------------------------------------------------------------------- */
function wk_appearance_groups(): array
{
    return [
        'text' => [
            'label'   => 'Text',
            'default' => 'standard',
            'options' => ['small' => 'Small', 'standard' => 'Standard', 'large' => 'Large'],
        ],
        'width' => [
            'label'   => 'Width',
            'default' => 'standard',
            'options' => ['standard' => 'Standard', 'wide' => 'Wide'],
        ],
        'color' => [
            'label'   => 'Color (beta)',
            'default' => 'auto',
            'options' => ['auto' => 'Automatic', 'light' => 'Light', 'dark' => 'Dark'],
        ],
    ];
}

function wk_appearance_defaults(): array
{
    $defaults = [];
    foreach (wk_appearance_groups() as $name => $group) {
        $defaults[$name] = $group['default'];
    }
    return $defaults;
}

/** Is $value one of the allowed values of $name? */
function wk_appearance_valid(string $name, $value): bool
{
    $groups = wk_appearance_groups();
    return is_string($value) && isset($groups[$name]) && array_key_exists($value, $groups[$name]['options']);
}

/* -----------------------------------------------------------------------------
 * Reading the current choice. Priority: session -> cookie -> defaults.
 * A value that is not in the allowed list is ignored (the default is kept), so
 * a hand-edited cookie cannot put the page into an invalid state.
 * -------------------------------------------------------------------------- */
function wk_appearance_current(): array
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }

    $saved = wk_appearance_has_session() ? ($_SESSION['wk_appearance'] ?? null) : null;

    if (!is_array($saved)) {
        $raw   = $_COOKIE[WK_APPEARANCE_COOKIE] ?? '';
        $saved = is_string($raw) && $raw !== '' ? json_decode($raw, true) : null;
    }

    $prefs = wk_appearance_defaults();
    if (is_array($saved)) {
        foreach ($prefs as $name => $fallback) {
            if (isset($saved[$name]) && wk_appearance_valid($name, $saved[$name])) {
                $prefs[$name] = $saved[$name];
            }
        }
    }

    return $cached = $prefs;
}

/** Output ready for <html ...>: data-text / data-width / data-theme */
function wk_appearance_attributes(): string
{
    $prefs = wk_appearance_current();
    return sprintf(
        'data-text="%s" data-width="%s" data-theme="%s"',
        htmlspecialchars($prefs['text'], ENT_QUOTES, 'UTF-8'),
        htmlspecialchars($prefs['width'], ENT_QUOTES, 'UTF-8'),
        htmlspecialchars($prefs['color'], ENT_QUOTES, 'UTF-8')
    );
}

/* -----------------------------------------------------------------------------
 * Writing: session + cookie. Only known values are accepted; anything else is
 * silently ignored, so a missing field (e.g. a disabled control) keeps the
 * previous choice instead of resetting the whole panel.
 * -------------------------------------------------------------------------- */
function wk_appearance_save(array $input): array
{
    $prefs = wk_appearance_current();

    foreach ($prefs as $name => $old) {
        if (isset($input[$name]) && wk_appearance_valid($name, $input[$name])) {
            $prefs[$name] = $input[$name];
        }
    }

    if (wk_appearance_has_session()) {
        $_SESSION['wk_appearance'] = $prefs;
    }
    wk_appearance_write_cookie($prefs);

    return $prefs;
}


function wk_appearance_write_cookie(array $prefs, bool $expire = false): void
{
    if (headers_sent()) {
        return;
    }

    $options = [
        'expires'  => $expire ? time() - 3600 : time() + WK_APPEARANCE_COOKIE_DAYS * 86400,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ];

    setcookie(WK_APPEARANCE_COOKIE, $expire ? '' : json_encode($prefs), $options);
}

/* -----------------------------------------------------------------------------
 * CSRF: one token per session, compared with hash_equals() so the check does
 * not leak timing information.
 * -------------------------------------------------------------------------- */
function wk_appearance_csrf(): string
{
    if (wk_appearance_has_session()) {
        if (empty($_SESSION['wk_appearance_token'])) {
            $_SESSION['wk_appearance_token'] = bin2hex(random_bytes(16));
        }
        return $_SESSION['wk_appearance_token'];
    }

    // No session: double-submit cookie. The form carries the token and the same
    // value is also stored in a cookie, so a page from another site cannot know
    // it and cannot forge a valid POST.
    $token = $_COOKIE['wk_appearance_token'] ?? '';
    return is_string($token) ? $token : '';
}

function wk_appearance_csrf_ok($token): bool
{
    if (!is_string($token) || $token === '') {
        return false;
    }

    $expected = wk_appearance_has_session()
        ? ($_SESSION['wk_appearance_token'] ?? '')
        : ($_COOKIE['wk_appearance_token'] ?? '');

    return is_string($expected) && $expected !== '' && hash_equals($expected, $token);
}

/* -----------------------------------------------------------------------------
 * POST handler. Call it once, before any HTML is printed (it may redirect):
 *
 *     wk_appearance_handle_post('item.php');
 * -------------------------------------------------------------------------- */
function wk_appearance_handle_post(string $returnTo = 'index.php'): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        return;
    }

    // Only react to this panel's form, not to other forms on the page.
    if (!isset($_POST['appearance_submit'])) {
        return;
    }

    if (!wk_appearance_csrf_ok($_POST['csrf_token'] ?? null)) {
        http_response_code(419);
        exit('Invalid CSRF token. Please reload the page and try again.');
    }

    wk_appearance_save($_POST);

    // The panel saves itself with fetch() and updates the page instantly, so a
    // background save only needs an empty "ok" answer. A plain form post (JS
    // disabled or fetch failed) keeps Post/Redirect/Get.
    if (strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'fetch') {
        http_response_code(204);
        exit;
    }

    // Post/Redirect/Get: the browser reloads the page with GET, so a refresh
    // does not re-submit the form.
    header('Location: ' . $returnTo, true, 303);
    exit;
}

/* -----------------------------------------------------------------------------
 * The panel itself: .form-field wrapping a radio + its label, built with
 * foreach, checked printed by if.
 * -------------------------------------------------------------------------- */
function wk_appearance_render(string $returnTo = 'index.php'): void
{
    $prefs  = wk_appearance_current();
    $token  = wk_appearance_csrf();
    $action = htmlspecialchars($returnTo, ENT_QUOTES, 'UTF-8');
    ?>
    <aside class="wk-appearance" id="appearance" aria-labelledby="appearance-title">
        <div class="wk-appearance__header">
            <h2 class="wk-appearance__title" id="appearance-title">Appearance</h2>
            <button class="wk-appearance__toggle" type="button" id="appearance-toggle"
                    aria-expanded="true" aria-controls="appearance-body">hide</button>
        </div>

        <div class="wk-appearance__body" id="appearance-body">
        <form class="wk-appearance__form" id="appearance-form" method="POST" action="<?= $action ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="appearance_submit" value="1">

            <?php foreach (wk_appearance_groups() as $name => $group): ?>
                <fieldset class="wk-appearance__group">
                    <legend class="wk-appearance__legend"><?= $group['label'] ?></legend>

                    <?php foreach ($group['options'] as $value => $label): ?>
                        <div class="form-field">
                            <input class="radio"
                                   type="radio"
                                   name="<?= $name ?>"
                                   id="<?= $name ?>-<?= $value ?>"
                                   value="<?= $value ?>"
                                   <?php if ($prefs[$name] === $value) echo 'checked'; ?>>
                            <label for="<?= $name ?>-<?= $value ?>"><?= $label ?></label>
                        </div>
                    <?php endforeach; ?>
                </fieldset>
            <?php endforeach; ?>

            <noscript>
                <p class="wk-appearance__hint">Enable JavaScript to save this choice.</p>
            </noscript>
        </form>
        </div>

        <script>
        (function () {
            var form = document.getElementById('appearance-form');
            if (!form) return;
            var root = document.documentElement;
            var panel = document.getElementById('appearance');
            var toggle = document.getElementById('appearance-toggle');

            if (toggle && panel) {
                toggle.addEventListener('click', function () {
                    var collapsed = panel.classList.toggle('is-collapsed');
                    toggle.textContent = collapsed ? 'show' : 'hide';
                    toggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
                });
            }

            form.addEventListener('change', function (event) {
                var input = event.target;
                if (!input || input.type !== 'radio') return;

                // text / width / color -> data-text / data-width / data-theme
                var attr = input.name === 'color' ? 'data-theme' : 'data-' + input.name;
                root.setAttribute(attr, input.value);

                fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: { 'X-Requested-With': 'fetch' },
                    credentials: 'same-origin'
                }).then(function (response) {
                    if (!response.ok) throw new Error(response.status);
                }).catch(function () {
                    form.submit();
                });
            });
        })();
        </script>
    </aside>
    <?php
}
