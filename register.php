<?php
/**
 * =============================================================================
 * register.php - the "Create account" page
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 4 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * The form is the group's Create account page, moved onto the site's shared
 * shell (includes/header.php and includes/footer.php). Each rule is checked
 * again here after the browser has had its say, because a check in JavaScript
 * can be skipped; the account itself goes into data/users.xml through
 * includes/user_store.php.
 * =============================================================================
 */

/* Strict types apply to the calls made in this file only. */
declare(strict_types=1);

/* user_store.php reads and writes the session, so it starts first. */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/includes/user_store.php';

/* One slot per field, so the form can print a warning beside the field it
   belongs to; $errors holds a message about the form as a whole. */
$errors       = [];
$fieldErrors  = ['username' => '', 'password' => '', 'confirmPassword' => '', 'email' => ''];
$success      = '';
$username     = '';
$email        = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $username     = isset($_POST['username']) && is_string($_POST['username']) ? trim($_POST['username']) : '';
    $email        = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
    $password     = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    $confirmation = isset($_POST['confirmPassword']) && is_string($_POST['confirmPassword']) ? $_POST['confirmPassword'] : '';

    if (!validCsrf()) {
        $errors[] = 'Please refresh the page and try again.';
    }

    /* 1-40 letters, numbers or underscores, which is what the reference allows. */
    if ($username === '' || strlen($username) > 40 || !preg_match('/^[A-Za-z0-9_]+$/', $username)) {
        $fieldErrors['username'] = 'Username must contain 1–40 letters, numbers or underscores.';
    }

    /* The length and character rules the reference states on its own form. */
    if ($password === '') {
        $fieldErrors['password'] = 'Please enter a password.';
    } elseif (strlen($password) < 8) {
        $fieldErrors['password'] = 'Passwords must be at least 8 characters.';
    } elseif (strlen($password) > 128) {
        $fieldErrors['password'] = 'Passwords must be no more than 128 characters.';
    } elseif (!preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password)
        || !preg_match('/[0-9]/', $password)) {
        $fieldErrors['password'] = 'Choose a password with uppercase and lowercase letters, and a number.';
    }

    if ($confirmation === '') {
        $fieldErrors['confirmPassword'] = 'Please confirm your password.';
    } elseif ($password !== $confirmation) {
        $fieldErrors['confirmPassword'] = 'The passwords you entered do not match.';
    }

    /* The group's form asks for a Gmail address, as its e-mail step will send
       the verification code there. */
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/@gmail\.com$/i', $email)) {
        $fieldErrors['email'] = 'Enter a valid Gmail address.';
    }

    if ($errors === [] && !array_filter($fieldErrors)) {
        try {
            if (!createUser($username, strtolower($email), $password)) {
                /* createUser() refuses a duplicate, so ask which one it was. */
                if (findUser('username', $username) !== null) {
                    $fieldErrors['username'] = 'Username entered already in use. Please choose a different name.';
                }
                if (findUser('email', $email) !== null) {
                    $fieldErrors['email'] = 'Email address is already registered.';
                }
                if (!array_filter($fieldErrors)) {
                    $errors[] = 'Username or email is already registered.';
                }
            } else {
                $success  = 'Account created. You can now log in.';
                $username = '';
                $email    = '';
            }
        } catch (Throwable $exception) {
            error_log($exception->getMessage());
            $errors[] = 'The account could not be saved. Please try again later.';
        }
    }
}

/* The shared shell: title, stylesheets, navigation bar, and <main>. */
$pageTitle  = 'Create account';
$pageStyles = ['css/auth.css'];
require __DIR__ . '/includes/header.php';
?>

<!-- ============================ CREATE ACCOUNT ============================ -->
<div class="wk-auth">

  <div class="wk-auth__head">
    <h1 class="wk-auth__title">Create account</h1>

    <div class="wk-auth__tools">
      <!-- Opened by js/navigation.js through data-wk-nav-toggle. -->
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

  <p class="wk-auth__languages">
    <span>Language:</span>
    <a href="https://auth.wikimedia.org/enwiktionary/wiki/Special:CreateAccount?useformat=desktop&amp;uselang=de">Deutsch</a>
    <span>| English |</span>
    <a href="https://auth.wikimedia.org/enwiktionary/wiki/Special:CreateAccount?useformat=desktop&amp;uselang=fr">Français</a>
    <span>|</span>
    <a href="https://auth.wikimedia.org/enwiktionary/wiki/Special:CreateAccount?useformat=desktop&amp;uselang=es">Español</a>
    <span>|</span>
    <a href="https://auth.wikimedia.org/enwiktionary/wiki/Special:CreateAccount?useformat=desktop&amp;uselang=it">Italiano</a>
    <span>|</span>
    <a href="https://auth.wikimedia.org/enwiktionary/wiki/Special:CreateAccount?useformat=desktop&amp;uselang=nl">Nederlands</a>
    <span>|</span>
    <a href="https://auth.wikimedia.org/enwiktionary/wiki/Special:CreateAccount?useformat=desktop&amp;uselang=ru">Русский</a>
  </p>

  <form class="wk-auth__form" method="post" action="register.php" novalidate>
    <input type="hidden" name="csrf_token" value="<?php echo escapeHtml(csrfToken()); ?>">

    <?php foreach ($errors as $message) { ?>
      <p class="wk-auth__warning" role="alert"><?php echo escapeHtml($message); ?></p>
    <?php } ?>
    <?php if ($success !== '') { ?>
      <p class="wk-auth__success" role="status">
        <?php echo escapeHtml($success); ?> <a href="login.php">Log in</a>
      </p>
    <?php } ?>

    <!-- Username: the hint under the label matches the reference's note. -->
    <div class="wk-auth__field">
      <label class="wk-auth__label" for="registerUsername">Username</label>
      <p class="wk-auth__hint">
        Avoid using your real name.
        <img class="wk-auth__hint-icon" src="img/interrogation.svg" alt="">
      </p>
      <input class="form-control wk-auth__input"
             type="text"
             id="registerUsername"
             name="username"
             value="<?php echo escapeHtml($username); ?>"
             placeholder="Enter your username"
             autocomplete="username"
             maxlength="40"
             required
             aria-describedby="usernameWarning">
      <p class="wk-auth__field-warning" id="usernameWarning" role="alert"<?php echo $fieldErrors['username'] === '' ? ' hidden' : ''; ?>><?php echo escapeHtml($fieldErrors['username']); ?></p>
    </div>

    <div class="wk-auth__field">
      <label class="wk-auth__label" for="registerPassword">Password</label>
      <input class="form-control wk-auth__input"
             type="password"
             id="registerPassword"
             name="password"
             placeholder="Enter a password"
             autocomplete="new-password"
             minlength="8"
             maxlength="128"
             required
             aria-describedby="passwordWarning">
      <p class="wk-auth__field-warning" id="passwordWarning" role="alert"<?php echo $fieldErrors['password'] === '' ? ' hidden' : ''; ?>><?php echo escapeHtml($fieldErrors['password']); ?></p>
    </div>

    <div class="wk-auth__field">
      <label class="wk-auth__label" for="confirmPassword">Confirm password</label>
      <input class="form-control wk-auth__input"
             type="password"
             id="confirmPassword"
             name="confirmPassword"
             placeholder="Enter password again"
             autocomplete="new-password"
             minlength="8"
             maxlength="128"
             required
             aria-describedby="confirmWarning">
      <p class="wk-auth__field-warning" id="confirmWarning" role="alert"<?php echo $fieldErrors['confirmPassword'] === '' ? ' hidden' : ''; ?>><?php echo escapeHtml($fieldErrors['confirmPassword']); ?></p>
    </div>

    <div class="wk-auth__field">
      <label class="wk-auth__label" for="registerEmail">
        Email address <span class="wk-auth__optional">(Gmail required)</span>
      </label>
      <input class="form-control wk-auth__input"
             type="email"
             id="registerEmail"
             name="email"
             value="<?php echo escapeHtml($email); ?>"
             placeholder="Enter your email address"
             autocomplete="email"
             required
             aria-describedby="emailWarning">
      <p class="wk-auth__field-warning" id="emailWarning" role="alert"<?php echo $fieldErrors['email'] === '' ? ' hidden' : ''; ?>><?php echo escapeHtml($fieldErrors['email']); ?></p>
    </div>

    <button class="wk-auth__submit" type="submit">Create your account</button>

    <!-- Said plainly, so a reader is not surprised by a missing captcha. -->
    <p class="wk-auth__note">Email verification and the captcha arrive in the next stage.</p>
  </form>

</div>
<!-- =========================== /CREATE ACCOUNT =========================== -->

<!-- The same rules as the PHP above, run while the reader types, so a mistake
     is pointed out before the form is sent; the server checks again. -->
<script src="js/register.js?v=<?php echo @filemtime(__DIR__ . '/js/register.js'); ?>"></script>

<?php require __DIR__ . '/includes/footer.php'; ?>
