<?php
/**
 * =============================================================================
 * login.php - the log-in page
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 4 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * The form is the group's Log in page, moved onto the site's shared shell
 * (includes/header.php and includes/footer.php) so the navigation bar, the
 * stylesheet and the footer are the same objects here as on every other page.
 * Checks the submitted username and password against data/users.xml through
 * includes/user_store.php.
 * =============================================================================
 */

/* Strict types apply to the calls made in this file only. */
declare(strict_types=1);

/* The token and the signed-in user live in the session, and user_store.php
   needs it before the page prints anything. */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/includes/user_store.php';

/* What the form shows back: a message, and the username the reader typed. */
$error    = '';
$success  = '';
$username = '';

/* A log-in is only attempted on a POST; a GET just draws the empty form. */
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $username = isset($_POST['username']) && is_string($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

    if (!validCsrf()) {
        $error = 'Please refresh the page and try again.';
    } elseif ($username === '' || $password === '') {
        $error = 'Enter your username and password.';
    } else {
        try {
            $user = findUser('username', $username);
            /* One message for an unknown name and a wrong password alike, so the
               form never says which usernames exist. */
            if ($user !== null && password_verify($password, $user['passwordHash'])) {
                /* A new session id after signing in closes session fixation. */
                session_regenerate_id(true);
                $_SESSION['user'] = $user['username'];
                $success = 'Logged in as ' . $user['username'] . '.';
            } else {
                $error = 'Invalid username or password.';
            }
        } catch (Throwable $exception) {
            /* The reader gets a plain sentence; the detail goes to the log. */
            error_log($exception->getMessage());
            $error = 'Login is temporarily unavailable.';
        }
    }
}

/* The shared shell: title, stylesheets, navigation bar, and <main>. */
$pageTitle  = 'Log in';
$pageStyles = ['css/auth.css'];
require __DIR__ . '/includes/header.php';
?>

<!-- ============================== LOG IN PAGE ============================== -->
<div class="wk-auth">

  <!-- Heading and the vertical-dots tools button, closed by a hairline, as the
       reference draws them. -->
  <div class="wk-auth__head">
    <h1 class="wk-auth__title">Log in</h1>

    <div class="wk-auth__tools">
      <!-- The tools panel is opened by js/navigation.js, the same script that
           runs the navigation bar's menu; Bootstrap has no menu component. -->
      <button class="wk-auth__tools-button"
              type="button"
              data-wk-nav-toggle
              aria-expanded="false"
              aria-controls="wk-auth-tools"
              aria-label="Tools menu">
        <img src="img/menu-dots-vertical.png" alt="" width="24" height="24">
      </button>

      <div class="wk-auth__menu" id="wk-auth-tools">
        <p class="wk-auth__menu-heading">Tools</p>
        <hr class="wk-auth__rule">
        <p class="wk-auth__menu-text">General</p>
        <hr class="wk-auth__rule">
        <button class="wk-auth__menu-item" type="button">Upload file</button>
        <button class="wk-auth__menu-item" type="button">Printable version</button>
        <button class="wk-auth__menu-item" type="button">Get shortened URL</button>
      </div>
    </div>
  </div>

  <hr class="wk-auth__rule">

  <!-- The reference lists the other languages of its log-in form; the links go
       to the real multilingual form on the Wikimedia auth server. -->
  <p class="wk-auth__languages">
    <span>Language:</span>
    <a href="https://auth.wikimedia.org/enwiktionary/wiki/Special:UserLogin?useformat=desktop&amp;uselang=de">Deutsch</a>
    <span>| English |</span>
    <a href="https://auth.wikimedia.org/enwiktionary/wiki/Special:UserLogin?useformat=desktop&amp;uselang=fr">Français</a>
    <span>|</span>
    <a href="https://auth.wikimedia.org/enwiktionary/wiki/Special:UserLogin?useformat=desktop&amp;uselang=es">Español</a>
    <span>|</span>
    <a href="https://auth.wikimedia.org/enwiktionary/wiki/Special:UserLogin?useformat=desktop&amp;uselang=it">Italiano</a>
    <span>|</span>
    <a href="https://auth.wikimedia.org/enwiktionary/wiki/Special:UserLogin?useformat=desktop&amp;uselang=nl">Nederlands</a>
    <span>|</span>
    <a href="https://auth.wikimedia.org/enwiktionary/wiki/Special:UserLogin?useformat=desktop&amp;uselang=ru">Русский</a>
  </p>

  <form class="wk-auth__form" method="post" action="login.php">
    <!-- The per-session token every POST from this browser carries. -->
    <input type="hidden" name="csrf_token" value="<?php echo escapeHtml(csrfToken()); ?>">

    <?php if ($error !== '') { ?>
      <p class="wk-auth__warning" role="alert"><?php echo escapeHtml($error); ?></p>
    <?php } ?>
    <?php if ($success !== '') { ?>
      <p class="wk-auth__success" role="status"><?php echo escapeHtml($success); ?></p>
    <?php } ?>

    <div class="wk-auth__field">
      <label class="wk-auth__label" for="loginUsername">Username</label>
      <input class="form-control wk-auth__input"
             type="text"
             id="loginUsername"
             name="username"
             value="<?php echo escapeHtml($username); ?>"
             placeholder="Enter your username"
             autocomplete="username"
             required>
    </div>

    <div class="wk-auth__field">
      <label class="wk-auth__label" for="loginPassword">Password</label>
      <input class="form-control wk-auth__input"
             type="password"
             id="loginPassword"
             name="password"
             placeholder="Enter your password"
             autocomplete="current-password"
             required>
    </div>

    <!-- The reference shows this box, but a session here always ends with the
         browser, so the box is drawn and not yet acted on. -->
    <div class="wk-auth__field wk-auth__field--check">
      <input class="wk-auth__check"
             type="checkbox"
             id="keepLoggedIn"
             name="remember">
      <label for="keepLoggedIn">Keep me logged in</label>
    </div>

    <button class="wk-auth__submit" type="submit">Log in</button>
  </form>

  <p class="wk-auth__links">
    <a href="https://www.mediawiki.org/wiki/Special:MyLanguage/Help:Logging_in">Help with logging in</a>
    <a href="https://en.wiktionary.org/wiki/Special:PasswordReset">Forgot your password?</a>
  </p>

  <!-- The block the reference puts under its form, inviting a new reader. -->
  <div class="wk-auth__join">
    <p>Don't have an account?</p>
    <a href="register.php">Join Wiktionary</a>
  </div>

</div>
<!-- ============================= /LOG IN PAGE ============================= -->

<?php require __DIR__ . '/includes/footer.php'; ?>
