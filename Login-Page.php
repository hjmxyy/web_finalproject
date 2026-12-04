<?php
/*
Group 4
Members:
SHI Hau Yan (25532012)
HUI Ka Tung (25553258)
HUANG Kin Ming (25531056)
Date: 4 December 2026
Assignment: Final Project Part II - Login Page XML stage
*/
/* Login Form Processing Start */
// Use strict scalar type checks for function calls in this PHP file
declare(strict_types=1);
// Start the session used by the form token and the logged-in user
session_start();
// Load the shared XML user store and form helper functions
require_once __DIR__ . '/includes/user_store.php';

// Prepare the message text and the username shown in the form
$error = '';
$success = '';
$username = '';
// Process login only after the form is submitted with POST
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    // Read the username and remove spaces before and after it
    $username = isset($_POST['username']) && is_string($_POST['username']) ? trim($_POST['username']) : '';
    // Read the password exactly as the user entered it
    $password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
    // Check the form security token and reject blank login fields
    if (!validCsrf()) {
        $error = 'Please refresh the page and try again.';
    } elseif ($username === '' || $password === '') {
        $error = 'Enter your username and password.';
    } else {
        try {
            // Find the username in the XML user store
            $user = findUser('username', $username);
            // Compare the submitted password with the saved password hash
            if ($user !== null && password_verify($password, $user['passwordHash'])) {
                // Replace the old session ID after successful authentication
                session_regenerate_id(true);
                // Save the username in the session for later pages
                $_SESSION['user'] = $user['username'];
                $success = 'Logged in as ' . $user['username'] . '.';
            } else {
                // Use the same warning for an unknown username or wrong password
                $error = 'Invalid username or password.';
            }
        } catch (Throwable $exception) {
            // Record technical errors in the server log and show a safe message
            error_log($exception->getMessage());
            $error = 'Login is temporarily unavailable.';
        }
    }
}
/* Login Form Processing End */
?>
<!doctype html>
<!--
Group 4
Members:
SHI Hau Yan (25532012)
HUI Ka Tung (25553258)
HUANG Kin Ming (25531056)
Date: 4 December 2026
Assignment: Final Project Part I - Wiktionary Login Page
-->


<html lang="en" class="auth-page">
 <head>
   <meta charset="utf-8" />
   <meta name="viewport" content="width=device-width, initial-scale=1" />
   <title>Log in - Wiktionary</title>

   <!-- Bootstrap CSS Template Import -->
   <link
     href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css"
     rel="stylesheet"
     integrity="sha384-B/GM4XqrwHnWXNOWMbloTmrYXZg10cakYGmpfsR/bbzQ6JAJI4ihuyADKLnBgrCe"
     crossorigin="anonymous"
   />

   <!-- Login.css linkage -->
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/auth-shared.css" />
  <link rel="stylesheet" href="css/login.css" />
  <!-- Appearance Java Script linkage -->
  <script src="js/appearance.js"></script>
 </head>


 <body>
   <!-- Login page navigation: Different from Standard Navigaton Bar (without Search Bar and Right-nav's Preference) -->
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
         <a href="Login-Page.php" aria-current="page">Log in</a>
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
           <h1>Log in</h1>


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
           </div>


           <!-- Language End -->

           <!-- Login form -->
           <form class="login-form" method="post" action="Login-Page.php">
             <!-- Form Security Token -->
             <input type="hidden" name="csrf_token" value="<?= escapeHtml(csrfToken()) ?>" />
             <!-- Login Error and Success Messages -->
             <?php if ($error !== ''): ?><p class="login-warning" role="alert"><?= escapeHtml($error) ?></p><?php endif; ?>
             <?php if ($success !== ''): ?><p class="login-success" role="status"><?= escapeHtml($success) ?></p><?php endif; ?>
             <div class="form-field">
               <!-- Username Row -->
               <label class="form-label" for="loginUsername">
                 Username
               </label>
               <input
                 class="form-control"
                 type="text"
                 id="loginUsername"
                 name="username"
                 required autocomplete="username" value="<?= escapeHtml($username) ?>"
                 placeholder="Enter your username"
               />
             </div>


             <!-- Password Row -->
             <div class="form-field">
               <label class="form-label" for="loginPassword">
                 Password
               </label>
               <input
                 class="form-control"
                 type="password"
                 id="loginPassword"
                 name="password"
                 required autocomplete="current-password"
                 placeholder="Enter your password"
               />
             </div>


             <!-- Checkbox on Keep Logging -->
             <!-- The remember checkbox is shown, but PHP does not extend the session yet -->
             <div class="form-field checkbox-row">
               <input
                 class="check"
                 type="checkbox"
                 id="keepLoggedIn"
                 name="remember"
               />
               <label for="keepLoggedIn">Keep me logged in</label>
             </div>


             <!-- Login button -->
             <button class="btn-solid theme-primary" type="submit">
               Log in
             </button>
           </form>
           <!-- Login Form End -->


           <div class="login-wordings">
             <a href="https://www.mediawiki.org/wiki/Special:MyLanguage/Help:Logging_in">
               Help with logging in
             </a>
             <a href="Forget-Password.php">
               Forgot your password?
             </a>
           </div>


           <!-- Join-Wiktionary Section after Login Form -->
           <div class="join-wiktionary">
             <p>Don't have an account?</p>
             <a href="Register-Page.php">Join Wiktionary</a>
           </div>
         </div>
       </div>


      <!-- Login Section End -->
      <!-- Appearance Section -->
      <aside class="col-12 col-lg-3 auth-appearance" aria-label="Appearance">
      <!-- Shared Appearance PHP -->
       <?php require_once __DIR__ . '/includes/appearance.php'; wk_appearance(); ?>
      </aside>
      </div>
   </div>
   <!-- End of main layout -->
   <!-- Bootstrap JS bundle activates the Menu component -->
   <script
     type="module"
     src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/js/bootstrap.bundle.min.js"
     integrity="sha384-1a/pXj49ZQ1aHEmrJ+gMw1otqoVsYwlEnlD8mIfY2TV03r20Y0CN7uqx1tQogjPL"
     crossorigin="anonymous"
   ></script>
  <!-- Shared Footer PHP -->
  <?php $authFooter = true; $livePageTitle = 'Special:CreateAccount'; require_once __DIR__ . '/includes/helpers.php'; require __DIR__ . '/includes/footer.php'; ?>




