<?php
/*
Group 4
Members:
SHI Hau Yan (25532012)
HUI Ka Tung (25553258)
HUANG Kin Ming (25531056)
Date: 3 December 2026
Assignment: Final Project Part II - Forget Password Page
*/
/* Reset Password Form Processing Start */
// Use strict scalar type checks for function calls in this PHP file
declare(strict_types=1);
// Start the session used by the form security token
session_start();
// Load the shared XML user store and form helper functions
require_once __DIR__ . '/includes/user_store.php';
// Load the Gmail sender used for reset codes
require_once __DIR__ . '/includes/mail_sender.php';

// Prepare general errors, notice text and reusable form values
$errors = [];
$notice = '';
$username = '';
$email = '';
$reset = $_SESSION['reset_flow'] ?? null;
// Expire the code after ten minutes
if (is_array($reset) && time() > ($reset['expires'] ?? 0)) {
    unset($_SESSION['reset_flow']);
    $reset = null;
    $notice = 'The code expired. Please request a new one.';
}
// Show the form for the current reset step
$step = is_array($reset) ? (!empty($reset['verified']) ? 'reset' : 'verify') : 'request';
// Process each form only after its POST action and security token are checked
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $action = isset($_POST['action']) && is_string($_POST['action']) ? $_POST['action'] : '';
    if (!validCsrf()) $errors[] = 'Please refresh the page and try again.';
    elseif ($action === 'restart') {
        // Clear the old code and return to the first form
        unset($_SESSION['reset_flow']);
        $step = 'request';
    } elseif ($action === 'request' && $step === 'request') {
        // Read the submitted username and email, removing surrounding spaces
        $username = isset($_POST['username']) && is_string($_POST['username']) ? trim($_POST['username']) : '';
        $email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
        if ($username === '' && $email === '') $errors[] = 'Enter a username or email address.';
        // Check the email format when an email address was entered
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
        if (!$errors && time() - ($_SESSION['last_reset_request'] ?? 0) < 60) {
            $errors[] = 'Please wait one minute before requesting another code.';
        }
        if (!$errors) {
            try {
                // Find the XML account and check that both entered fields agree
                $user = $username !== '' ? findUser('username', $username) : findUser('email', $email);
                if ($user !== null && $email !== '' && strcasecmp($user['email'], $email) !== 0) {
                    $user = null;
                }
                // Send the code only to the Gmail address stored for this account
                $code = (string) random_int(100000, 999999);
                if ($user !== null) {
                    sendResetCode($user['email'], $code);
                }
                $_SESSION['last_reset_request'] = time();
                // Keep a hash of the code in this browser session for ten minutes
                $_SESSION['reset_flow'] = [
                    'username' => $user['username'] ?? null,
                    'code_hash' => password_hash($code, PASSWORD_DEFAULT),
                    'expires' => time() + 600,
                    'attempts' => 0,
                    'verified' => false,
                ];
                $step = 'verify';
                $notice = 'If the account exists, a verification code was sent to its Gmail address.';
            } catch (Throwable $exception) {
                // Keep technical details in the server log, not in the page message
                error_log($exception->getMessage());
                $errors[] = 'The verification email could not be sent. Check the mail settings.';
            }
        }
    } elseif ($action === 'verify' && $step === 'verify') {
        // Check the six digit code and limit incorrect attempts
        $code = isset($_POST['code']) && is_string($_POST['code']) ? trim($_POST['code']) : '';
        $reset = $_SESSION['reset_flow'];
        $reset['attempts']++;
        if ($reset['attempts'] > 5) {
            unset($_SESSION['reset_flow']);
            $step = 'request';
            $errors[] = 'Too many attempts. Request a new code.';
        } elseif (preg_match('/^[0-9]{6}$/', $code) && $reset['username'] !== null
            && password_verify($code, $reset['code_hash'])) {
            session_regenerate_id(true);
            $reset['verified'] = true;
            unset($reset['code_hash']);
            $_SESSION['reset_flow'] = $reset;
            $step = 'reset';
            $notice = 'Code verified. Choose a new password.';
        } else {
            $_SESSION['reset_flow'] = $reset;
            $errors[] = 'The code is incorrect.';
        }
    } elseif ($action === 'reset' && $step === 'reset') {
        // Validate the new password using the Register page rules
        $password = isset($_POST['new_password']) && is_string($_POST['new_password']) ? $_POST['new_password'] : '';
        $confirmation = isset($_POST['confirm_password']) && is_string($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
        if (strlen($password) < 8 || strlen($password) > 128 || !preg_match('/[A-Z]/', $password)
            || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password must be 8–128 characters with uppercase, lowercase and a number.';
        }
        if ($password !== $confirmation) $errors[] = 'Passwords do not match.';
        if (!$errors) {
            try {
                // Save the new password hash in XML and clear the reset session
                if (!changeUserPassword($_SESSION['reset_flow']['username'], $password)) {
                    throw new RuntimeException('The account is no longer available.');
                }
                unset($_SESSION['reset_flow']);
                $step = 'request';
                $notice = 'Password changed. You can now log in.';
            } catch (Throwable $exception) {
                error_log($exception->getMessage());
                $errors[] = 'The password could not be changed. Please try again.';
            }
        }
    } else {
        $errors[] = 'This request is no longer valid. Please start again.';
    }
}
/* Reset Password Form Processing End */
?>
<!doctype html>
<!--
Group 4
Members:
SHI Hau Yan (25532012)
HUI Ka Tung (25553258)
HUANG Kin Ming (25531056)
Date: 29 November 2026
Assignment: Final Project Part I - Wiktionary Reset password Page
-->
<html lang="en" class="auth-page">
 <head>
   <meta charset="utf-8" />
   <meta name="viewport" content="width=device-width, initial-scale=1" />
   <title>Reset password - Wiktionary</title>
   <!-- Bootstrap CSS Template Import -->
   <link
     href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css"
     rel="stylesheet"
     integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe"
     crossorigin="anonymous"
   />
   <!-- Login.css linkage -->
   <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/auth-shared.css?v=20261205f" />
  <link rel="stylesheet" href="css/forget-password.css" />
    <!-- Appearance Java Script linkage -->
  <script src="js/appearance.js"></script>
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
             <a class="menu-item" href="index.php">Main page</a>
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
             <a class="menu-item" href="faq.php">Help</a>
             <a
               class="menu-item"
               href="https://en.wiktionary.org/wiki/Wiktionary:Glossary"
             >
               Glossary
             </a>
             <a class="menu-item" href="contact.php">Contact us</a>
             <a
               class="menu-item"
               href="https://en.wiktionary.org/wiki/Special:SpecialPages"
             >
               Special pages
             </a>
           </div>
         </div>
         <!-- Logo links to Homepage -->
         <a class="navbar-brand nav-logo" href="index.php">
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
         <a href="register-page.php">Create account</a>
         <a href="login-page.php">Log in</a>
       </div>
     </div>
   </nav>
   <!-- Navigation End -->
   <!-- Grid: login content and Appearance area -->
  <main class="auth-main">
   <div class="container-fluid login-layout">
     <div class="row">
       <div class="col-12 col-lg-9">
         <div class="login-content">
           <!-- Page title -->
           <div class="auth-title-row"><h1>Reset password</h1><button class="language-dropdown" type="button" disabled>文A 172 languages ⌄</button></div>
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
           <?php if ($step === 'request'): ?>
           <p class="reset-intro">Enter your username or email address to receive a verification code by email.</p>
           <?php elseif ($step === 'verify'): ?>
           <p class="reset-intro">Enter the six digit code sent to your registered email address.</p>
           <?php else: ?>
           <p class="reset-intro">Enter and confirm your new password.</p>
           <?php endif; ?>
           <!-- Reset password form -->
           <?php if ($step === 'request'): ?>
           <form class="login-form reset-form" method="post" action="Forget-password.php">
             <!-- Form Security Token -->
             <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>" />
             <input type="hidden" name="action" value="request" />
             <!-- Reset Warning and Notice Messages -->
             <?php foreach ($errors as $message): ?><p class="reset-warning" role="alert"><?= escapeHtml($message) ?></p><?php endforeach; ?>
             <?php if ($notice !== ''): ?><p class="reset-notice" role="status"><?= escapeHtml($notice) ?></p><?php endif; ?>
             <!-- Username Row -->
             <div class="form-field"><label class="form-label" for="resetUsername">Username:</label><input class="form-control" type="text" id="resetUsername" name="username" autocomplete="username" value="<?= escapeHtml($username) ?>" /></div>
             <!-- Email Address Row -->
             <div class="form-field"><label class="form-label" for="resetEmail">Email address:</label><input class="form-control" type="email" id="resetEmail" name="email" autocomplete="email" value="<?= escapeHtml($email) ?>" /></div>
             <!-- Reset password button -->
             <button class="btn-solid theme-primary" type="submit">Send verification code</button>
           </form>
           <?php elseif ($step === 'verify'): ?>
           <!-- Verification code form -->
           <form class="login-form reset-form" method="post" action="Forget-Password.php">
             <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>" />
             <input type="hidden" name="action" value="verify" />
             <?php foreach ($errors as $message): ?><p class="reset-warning" role="alert"><?= escapeHtml($message) ?></p><?php endforeach; ?>
             <?php if ($notice !== ''): ?><p class="reset-notice" role="status"><?= escapeHtml($notice) ?></p><?php endif; ?>
             <div class="form-field"><label class="form-label" for="resetCode">Verification code</label><input class="form-control" type="text" id="resetCode" name="code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required /></div>
             <button class="btn-solid theme-primary" type="submit">Verify code</button>
           </form>
           <form class="reset-restart" method="post" action="Forget-Password.php">
             <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>" />
             <input type="hidden" name="action" value="restart" />
             <button type="submit">Start again</button>
           </form>
           <?php else: ?>
           <!-- New password form -->
           <form class="login-form reset-form" method="post" action="Forget-Password.php">
             <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>" />
             <input type="hidden" name="action" value="reset" />
             <?php foreach ($errors as $message): ?><p class="reset-warning" role="alert"><?= escapeHtml($message) ?></p><?php endforeach; ?>
             <?php if ($notice !== ''): ?><p class="reset-notice" role="status"><?= escapeHtml($notice) ?></p><?php endif; ?>
             <div class="form-field"><label class="form-label" for="newPassword">New password</label><input class="form-control" type="password" id="newPassword" name="new_password" minlength="8" maxlength="128" autocomplete="new-password" required /></div>
             <div class="form-field"><label class="form-label" for="confirmNewPassword">Confirm new password</label><input class="form-control" type="password" id="confirmNewPassword" name="confirm_password" minlength="8" maxlength="128" autocomplete="new-password" required /></div>
             <button class="btn-solid theme-primary" type="submit">Reset password</button>
           </form>
           <?php endif; ?>
           <!-- Reset password Form End -->
         </div>
       </div>
       <!-- Reset password Section End -->
       <!-- Appearance Section -->
       <aside class="col-12 col-lg-3 auth-appearance" aria-label="Appearance">
        <!-- Shared Appearance PHP -->
        <?php require_once __DIR__ . '/includes/appearance.php'; wk_appearance(); ?>
      </aside>
     </div>
   </div>
   <!-- End of main layout -->
   <!-- Footer.php -->
   <!-- Bootstrap JS bundle activates the Menu component -->
   <script
     type="module"
     src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js"
     integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL"
     crossorigin="anonymous"
   ></script>
 <!-- Shared Footer PHP -->
<?php $authFooter = true; $livePageTitle = 'Special:PasswordReset'; require_once __DIR__ . '/includes/helpers.php'; require __DIR__ . '/includes/footer.php'; ?>
