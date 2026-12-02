<?php
/*
Group 4
Members:
SHI Hau Yan (25532012)
HUI Ka Tung (25553258)
HUANG Kin Ming (25531056)
Date: 3 December 2026
Assignment: Final Project Part II - Register Page XML stage
*/

declare(strict_types=1);
session_start();
require_once __DIR__ . '/includes/user_store.php';
$errors = [];
$fieldErrors = ['username' => '', 'password' => '', 'confirmPassword' => '', 'email' => ''];
$success = '';
$username = '';
$email = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
   $username = isset($_POST['username']) && is_string($_POST['username']) ? trim($_POST['username']) : '';
   $email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
   $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
   $confirmation = isset($_POST['confirmPassword']) && is_string($_POST['confirmPassword']) ? $_POST['confirmPassword'] : '';
   if (!validCsrf()) $errors[] = 'Please refresh the page and try again.';
   if ($username === '' || strlen($username) > 40 || !preg_match('/^[A-Za-z0-9_]+$/', $username)) {
       $fieldErrors['username'] = 'Username must contain 1–40 letters, numbers or underscores.';
   }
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
   if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !preg_match('/@gmail\.com$/i', $email)) {
       $fieldErrors['email'] = 'Enter a valid Gmail address.';
   }
   if (!$errors && !array_filter($fieldErrors)) {
       try {
           if (!createUser($username, strtolower($email), $password)) {
               if (findUser('username', $username) !== null) {
                   $fieldErrors['username'] = 'Username entered already in use. Please choose a different name.';
               }
               if (findUser('email', $email) !== null) {
                   $fieldErrors['email'] = 'Email address is already registered.';
               }
               if (!array_filter($fieldErrors)) $errors[] = 'Username or email is already registered.';
           } else {
               $success = 'Account created. You can now log in.';
               $username = $email = '';
           }
       } catch (Throwable $exception) {
           error_log($exception->getMessage());
           $errors[] = 'The account could not be saved. Please try again later.';
       }
   }
}
?>
<!doctype html>
<!--
Group 4
Members:
SHI Hau Yan (25532012)
HUI Ka Tung (25553258)
HUANG Kin Ming (25531056)
Date: 29 November 2026
Assignment: Final Project Part I - Wiktionary Create account Page
-->
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Create account - Wiktionary</title>
  <!-- Bootstrap CSS Template Import -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe"
    crossorigin="anonymous"
  />
  <!-- Login.css linkage -->
  <link rel="stylesheet" href="css/register-page.css" />
</head>
<body>
  <!-- Authentication page navigation: same structure as Login page, without Search Bar and Preferences -->
  <nav class="navbar">
    <div class="container-fluid">
      <div class="nav-bar-left hstack gap-2">
        <!-- Bootstrap Menu component opens Sidebar Menu -->
        <div class="nav-minisidebar">
          <button
            class="nav-link"
            type="button"
            data-bs-toggle="menu"
            aria-expanded="false"
            aria-label="Main menu"
          >
            <!-- Logo of Minibar -->
            <img src="img/menu-burger.svg" alt="" width="24" height="24" />
          </button>
          <!-- Minibar Content -->
          <div class="menu">
            <div class="menu-heading-row">
              <strong class="menu-heading-title">Main Menu</strong>
              <button class="menu-sidebar-button" type="button" disabled>move to sidebar</button>
            </div>
            <hr class="menu-divider" />
            <a class="menu-item" href="index.html">Main page</a>
            <a
              class="menu-item"
              href="https://en.wiktionary.org/wiki/Wiktionary:Community_portal"
            >
              Community portal
            </a>
            <a
              class="menu-item"
              href="https://en.wiktionary.org/wiki/Wiktionary:Requested_entries"
            >
              Requested entries
            </a>
            <a
              class="menu-item"
              href="https://en.wiktionary.org/wiki/Special:RecentChanges"
            >
              Recent changes
            </a>
            <a
              class="menu-item"
              href="https://en.wiktionary.org/wiki/Special:Random"
            >
              Random entry
            </a>
            <a class="menu-item" href="FAQ-Page.html">Help</a>
            <a
              class="menu-item"
              href="https://en.wiktionary.org/wiki/Wiktionary:Glossary"
            >
              Glossary
            </a>
            <a class="menu-item" href="Contact-Page.html">Contact us</a>
            <a
              class="menu-item"
              href="https://en.wiktionary.org/wiki/Special:SpecialPages"
            >
              Special pages
            </a>
          </div>
        </div>
        <!-- Logo links to Homepage -->
        <a class="navbar-brand nav-logo" href="index.html">
          <img
            class="nav-logo-icon"
            src="img/nav_enwiktionaryIcon.svg"
            alt=""
          />
          <span class="nav-logo-words">
            <img
              class="nav-logo-wordmark"
              src="img/nav_wiktionary-wordmark-en.svg"
              alt="Wiktionary"
            />
            <img
              class="nav-logo-tagline"
              src="img/nav_Thefreedictionary.svg"
              alt="The free dictionary"
            />
          </span>
        </a>
      </div>
      <!-- Right-Navigation -->
      <div class="nav-bar-right hstack gap-2">
        <a href="https://donate.wikimedia.org/">Donations</a>
        <a href="Register-Page.php" aria-current="page">Create account</a>
        <a href="Login-Page.php">Log in</a>
      </div>
    </div>
  </nav>
  <!-- Navigation End -->
  <!-- Grid: login content and Appearance area -->
  <div class="container-fluid login-layout">
    <div class="row">
      <div class="col-12 lg:col-9">
        <div class="login-content">
          <!-- Page title -->
          <div class="auth-title-row"><h1>Create account</h1><button class="language-dropdown" type="button" disabled>文A 172 languages ⌄</button></div>
          <!-- Separate Lines -->
          <hr />
          <div class="page-tools">
          <button
              class="page-tools-button"
              type="button"
              data-bs-toggle="menu"
              data-bs-placement="bottom-end"
              aria-expanded="false"
              aria-label="Tools menu"
          >
          <img src="img/menu-dots-vertical.png" alt="" width="24" height="24" />
          </button>
          <div class="menu">
              <div class="menu-heading-row">
                <span class="menu-header">Tools</span>
                <button class="menu-sidebar-button" type="button" disabled>move to sidebar</button>
              </div>
              <hr class="menu-divider" />
              <span class="menu-text">General</span>
              <hr class="menu-divider" />
              <button class="menu-item" type="button">Upload file</button>
              <button class="menu-item" type="button">Printable version</button>
              <button class="menu-item" type="button">Get shortened URL</button>
          </div>
          </div>
          <hr />
          <!-- Heading End -->
          <!-- Language  -->
          <div class="Language">
            <!-- Links to corresponding Language -->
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
          </div>
          <!-- Language End -->
          <!-- Register form -->
          <form class="login-form register-form" method="post" action="Register-Page.php" novalidate>
            <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>" />
            <?php foreach ($errors as $message): ?><p class="register-warning" role="alert"><?= escapeHtml($message) ?></p><?php endforeach; ?>
            <?php if ($success !== ''): ?><p class="register-success" role="status"><?= escapeHtml($success) ?> <a href="Login-Page.php">Log in</a></p><?php endif; ?>
            <!-- Username Row -->
            <div class="form-field"><label class="form-label" for="registerUsername">Username</label><p class="field-hint">Avoid using your real name. <img class="field-hint-icon" src="img/interrogation.svg" alt="" /></p><input class="form-control" type="text" id="registerUsername" name="username" placeholder="Enter your username" autocomplete="username" maxlength="40" required aria-describedby="usernameWarning" value="<?= escapeHtml($username) ?>" /><p class="field-warning" id="usernameWarning" role="alert" <?= $fieldErrors['username'] === '' ? 'hidden' : '' ?>><?= escapeHtml($fieldErrors['username']) ?></p></div>
            <!-- Password Row -->
            <div class="form-field"><label class="form-label" for="registerPassword">Password</label><div class="password-field"><input class="form-control" type="password" id="registerPassword" name="password" placeholder="Enter a password" autocomplete="new-password" minlength="8" maxlength="128" required aria-describedby="passwordWarning" /><button class="password-eye" type="button" disabled aria-label="Show password"><img src="img/eye.svg" alt="" /></button></div><p class="field-warning" id="passwordWarning" role="alert" <?= $fieldErrors['password'] === '' ? 'hidden' : '' ?>><?= escapeHtml($fieldErrors['password']) ?></p></div>
            <!-- Confirm Password Row -->
            <div class="form-field"><label class="form-label" for="confirmPassword">Confirm password</label><div class="password-field"><input class="form-control" type="password" id="confirmPassword" name="confirmPassword" placeholder="Enter password again" autocomplete="new-password" minlength="8" maxlength="128" required aria-describedby="confirmWarning" /><button class="password-eye" type="button" disabled aria-label="Show confirm password"><img src="img/eye.svg" alt="" /></button></div><p class="field-warning" id="confirmWarning" role="alert" <?= $fieldErrors['confirmPassword'] === '' ? 'hidden' : '' ?>><?= escapeHtml($fieldErrors['confirmPassword']) ?></p></div>
            <!-- Email Address Row -->
            <div class="form-field"><label class="form-label" for="registerEmail">Email address <span class="optional">(Gmail required)</span></label><input class="form-control" type="email" id="registerEmail" name="email" placeholder="Enter your email address" autocomplete="email" required aria-describedby="emailWarning" value="<?= escapeHtml($email) ?>" /><p class="field-warning" id="emailWarning" role="alert" <?= $fieldErrors['email'] === '' ? 'hidden' : '' ?>><?= escapeHtml($fieldErrors['email']) ?></p></div>
            <!-- Register button -->
            <button class="btn-solid theme-primary" type="submit">Create your account</button>
            <p class="captcha-note">Email verification and hCaptcha integration are planned for the next stage.</p>
          </form>
          <!-- Register Form End -->
        </div>
      </div>
      <!-- Register Section End -->
      <!-- Appearance Section -->
      <div class="col-12 lg:col-3"></div>
    </div>
  </div>
  <!-- End of main layout -->
  <!-- Footer.php -->
  <!-- Show form warnings beside the field while the user types; PHP checks again after submit. -->
  <script>
    const usernameInput = document.getElementById('registerUsername');
    const passwordInput = document.getElementById('registerPassword');
    const confirmInput = document.getElementById('confirmPassword');
    const emailInput = document.getElementById('registerEmail');

    function showFieldWarning(id, message) {
      const warning = document.getElementById(id);
      warning.textContent = message;
      warning.hidden = message === '';
    }

    function checkUsername(showBlank) {
      const value = usernameInput.value.trim();
      let message = '';
      if (value === '' && showBlank) message = 'Please enter a username.';
      else if (value !== '' && !/^[A-Za-z0-9_]{1,40}$/.test(value)) {
        message = 'Username must contain 1–40 letters, numbers or underscores.';
      }
      showFieldWarning('usernameWarning', message);
    }

    function checkPassword(showBlank) {
      const value = passwordInput.value;
      let message = '';
      if (value === '' && showBlank) message = 'Please enter a password.';
      else if (value !== '' && value.length < 8) message = 'Passwords must be at least 8 characters.';
      else if (value.length > 128) message = 'Passwords must be no more than 128 characters.';
      else if (value !== '' && (!/[A-Z]/.test(value) || !/[a-z]/.test(value) || !/[0-9]/.test(value))) {
        message = 'Choose a password with uppercase and lowercase letters, and a number.';
      }
      showFieldWarning('passwordWarning', message);
    }

    function checkConfirmation(showBlank) {
      const value = confirmInput.value;
      let message = '';
      if (value === '' && showBlank) message = 'Please confirm your password.';
      else if (value !== '' && value !== passwordInput.value) {
        message = 'The passwords you entered do not match.';
      }
      showFieldWarning('confirmWarning', message);
    }

    function checkEmail(showBlank) {
      const value = emailInput.value.trim();
      let message = '';
      if (value === '' && showBlank) message = 'Please enter a Gmail address.';
      else if (value !== '' && !/^[^\s@]+@gmail\.com$/i.test(value)) {
        message = 'Enter a valid Gmail address.';
      }
      showFieldWarning('emailWarning', message);
    }

    usernameInput.addEventListener('input', () => checkUsername(false));
    usernameInput.addEventListener('blur', () => checkUsername(true));
    passwordInput.addEventListener('input', () => { checkPassword(false); checkConfirmation(false); });
    passwordInput.addEventListener('blur', () => checkPassword(true));
    confirmInput.addEventListener('input', () => checkConfirmation(false));
    confirmInput.addEventListener('blur', () => checkConfirmation(true));
    emailInput.addEventListener('input', () => checkEmail(false));
    emailInput.addEventListener('blur', () => checkEmail(true));
  </script>
  <!-- Bootstrap JS bundle activates the Menu component. -->
  <script
    type="module"
    src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL"
    crossorigin="anonymous"
  ></script>
</body>
</html>
