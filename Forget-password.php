<?php
/*
Group 4
Members:
SHI Hau Yan (25532012)
HUI Ka Tung (25553258)
HUANG Kin Ming (25531056)
Date: 3 December 2026
Assignment: Final Project Part II - Forget Password Page XML stage
*/
/* Reset Password Form Processing Start */
// Use strict scalar type checks for function calls in this PHP file
declare(strict_types=1);
// Start the session used by the form security token
session_start();
// Load the shared XML user store and form helper functions
require_once __DIR__ . '/includes/user_store.php';

// Prepare general errors, notice text and reusable form values
$errors = [];
$notice = '';
$username = '';
$email = '';
// Process the form only when the user submits it with POST
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    // Read the submitted username and email, removing surrounding spaces
    $username = isset($_POST['username']) && is_string($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) && is_string($_POST['email']) ? trim($_POST['email']) : '';
    // Check the security token and require a username or email address
    if (!validCsrf()) $errors[] = 'Please refresh the page and try again.';
    if ($username === '' && $email === '') $errors[] = 'Enter a username or email address.';
    // Check the email format when an email address was entered
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    // Look up the account only when the submitted fields are valid
    if (!$errors) {
        try {
            // XML lookup only; email code verification and reset are not connected yet
            $user = $username !== '' ? findUser('username', $username) : findUser('email', $email);
            // If both fields were entered, make sure they belong to the same account
            if ($user !== null && $email !== '' && strcasecmp($user['email'], $email) !== 0) {
                $user = null;
            }
            // Testing notice
            $notice = 'Testing: Not yet connect to gmail verification';
        } catch (Throwable $exception) {
            // Keep technical details in the server log, not in the page message
            error_log($exception->getMessage());
            $errors[] = 'Account lookup is temporarily unavailable.';
        }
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
<html lang="en">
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
   <link rel="stylesheet" href="css/forget-password.css" />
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
         <a href="Register-Page.php">Create account</a>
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
           <p class="reset-intro">Enter your username or email address. Email verification will be added in the next stage.</p>
           <!-- Reset password form -->
           <form class="login-form reset-form" method="post" action="Forget-Password.php">
             <!-- Form Security Token -->
             <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>" />
             <!-- Reset Warning and Notice Messages -->
             <?php foreach ($errors as $message): ?><p class="reset-warning" role="alert"><?= escapeHtml($message) ?></p><?php endforeach; ?>
             <?php if ($notice !== ''): ?><p class="reset-notice" role="status"><?= escapeHtml($notice) ?></p><?php endif; ?>
             <!-- Username Row -->
             <div class="form-field"><label class="form-label" for="resetUsername">Username:</label><input class="form-control" type="text" id="resetUsername" name="username" autocomplete="username" value="<?= escapeHtml($username) ?>" /></div>
             <!-- Email Address Row -->
             <div class="form-field"><label class="form-label" for="resetEmail">Email address:</label><input class="form-control" type="email" id="resetEmail" name="email" autocomplete="email" value="<?= escapeHtml($email) ?>" /></div>
             <!-- Reset password button -->
             <button class="btn-solid theme-primary" type="submit">Check account</button>
           </form>
           <!-- Reset password Form End -->
         </div>
       </div>
       <!-- Reset password Section End -->
       <!-- Appearance Section -->
       <div class="col-12 lg:col-3"></div>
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
 </body>
</html>
