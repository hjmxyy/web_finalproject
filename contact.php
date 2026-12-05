<?php
/**
 * =============================================================================
 * contact.php - "Wiktionary:Contact us" + the "Send us a message" form
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 5 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * What it does / why:
 *   Copies the reference page
 *   https://en.wiktionary.org/wiki/Wiktionary:Contact_us block by block:
 *     1. title + page tabs (Project page / Discussion, Read / View source ...)
 *     2. "Important information" paragraph and the grey General / Press /
 *        Copyright box
 *     3. the "Contact us" illustration on the right
 *     4. "Public forums" and "Contact a user" lists
 *     5. the Category line
 *   The contents menu on the left is not written by hand: it comes from
 *   data/contact-us.xml through includes/contents.php, so the menu and the
 *   headings always agree. The new "Send us a message" section is listed there
 *   too, which is why adding the section to the XML also adds the menu entry.
 *
 *   The form is the dynamic part of the page. It is checked twice:
 *     - in the browser (js/contact-form.js, HTML attributes) so the visitor
 *       sees the problem before a round trip;
 *     - here on the server, because that is the check that can be trusted.
 *   A valid message is appended to data/contact-messages.xml by
 *   includes/contact-store.php, and the visitor is redirected back to
 *   contact.php (Post/Redirect/Get) with a one-shot session flag, so the
 *   success message is shown once. Redirecting means a refresh does not send
 *   the message twice, and the flag means the address bar alone cannot show a
 *   fake "thank you".
 *
 *   The Appearance panel uses the same controls and saved settings as FAQ.
 *
 * Input  : $_POST for the message form (name, email, message, csrf_token) and
 *          $_GET['sent'] after a successful save.
 * Output : prints the page; returns nothing.
 * =============================================================================
 */

declare(strict_types=1);

require __DIR__ . '/includes/appearance.php';
require __DIR__ . '/includes/contents.php';
require __DIR__ . '/includes/contact-store.php';
require __DIR__ . '/includes/links.php';

/* ---- 1. The message form: server-side validation ------------------------ */
$errors      = [];
$formValues  = ['name' => '', 'email' => '', 'message' => ''];

/* The success message is a one-shot session flag (see the redirect below), so
 * typing contact.php?sent=1 in the address bar cannot fake a submission. If
 * PHP sessions are unavailable, fall back to the query string so the message
 * still appears. */
$sessionAvailable = function_exists('session_status') && session_status() === PHP_SESSION_ACTIVE;
$messageSent      = false;

if ($sessionAvailable && !empty($_SESSION['wk_contact_sent'])) {
    $messageSent = true;
    unset($_SESSION['wk_contact_sent']);
}

if (!$sessionAvailable && ($_GET['sent'] ?? '') === '1') {
    $messageSent = true;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && isset($_POST['contact_submit'])) {
    foreach (array_keys($formValues) as $field) {
        $formValues[$field] = trim((string) ($_POST[$field] ?? ''));
    }

    /* Tabs and the visitor's own paragraph breaks are kept; everything else is
     * stored as plain text (includes/contact-store.php escapes it for XML). */
    $formValues['message'] = str_replace(["\r\n", "\r"], "\n", $formValues['message']);

    if (!wk_appearance_csrf_ok($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session has expired. Please reload the page and try again.';
    }

    /* Name: required and at most 80 characters. */
    if ($formValues['name'] === '') {
        $errors[] = 'Please enter your name.';
    } elseif (mb_strlen($formValues['name']) > WK_CONTACT_MAX_NAME) {
        $errors[] = 'The name must be 80 characters or fewer.';
    }

    /* Email: required, a real address, and short enough to store. */
    if ($formValues['email'] === '') {
        $errors[] = 'Please enter your email address.';
    } elseif (!filter_var($formValues['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address, for example name@example.com.';
    } elseif (mb_strlen($formValues['email']) > WK_CONTACT_MAX_EMAIL) {
        $errors[] = 'The email address must be 120 characters or fewer.';
    }

    /* Message: required, long enough to be a message, and bounded. */
    $messageLength = mb_strlen($formValues['message']);

    if ($formValues['message'] === '') {
        $errors[] = 'Please enter a message.';
    } elseif ($messageLength < 10) {
        $errors[] = 'The message should be at least 10 characters long.';
    } elseif ($messageLength > WK_CONTACT_MAX_MESSAGE) {
        $errors[] = 'The message must be 2000 characters or fewer.';
    }

    if ($errors === []) {
        if (wk_contact_save($formValues['name'], $formValues['email'], $formValues['message'])) {
            /* Post/Redirect/Get: the browser reloads contact.php with GET, so
             * refreshing the success page does not store a second copy. The
             * flag lives in the session for exactly one request. */
            if ($sessionAvailable) {
                $_SESSION['wk_contact_sent'] = true;
                header('Location: contact.php#Send_a_message', true, 303);
            } else {
                header('Location: contact.php?sent=1#Send_a_message', true, 303);
            }
            exit;
        }

        $errors[] = 'Sorry, your message could not be saved. Please try again later.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Wiktionary:Contact us - Wiktionary</title>
  <link rel="stylesheet" href="css/bootstrap.min.css?v=20261202c">
  <link rel="stylesheet" href="css/style.css?v=20261205h">
  <link rel="stylesheet" href="css/page.css?v=20261205d">
  <link rel="stylesheet" href="css/bootstrap-bridge.css?v=20261205d">
  <link rel="stylesheet" href="css/navigation-bar.css">
  <!-- Shared Appearance settings, as on FAQ and item pages -->
  <script src="js/appearance.js?v=20261205d"></script>
</head>
<body class="wk-appearance-in-grid">
<!-- Connect Navagiation Bar php -->
<?php require __DIR__ . '/navigation-bar.php'; ?>


  <!-- Main content and Appearance share one Bootstrap row -->
  <div class="wk-page-layout wk-page-layout--contact row g-0">
    <div class="col-12 col-xl">
  <div class="container-fluid wk-page">
    <div class="row">

      <aside class="col-lg-2 wk-contents" aria-label="Contents">
        <details class="wk-contents__box" open>
          <summary class="wk-contents__summary">
            <span class="wk-contents__title">Contents</span>
            <span class="wk-contents__toggle" aria-hidden="true"></span>
          </summary>
          <?php wk_render_contents(wk_contents_items('contact-us.xml'), '#Beginning', 'Beginning'); ?>
        </details>
      </aside>

      <main class="col-lg-10 wk-content">
        <div class="wk-titlebar">
          <h1 class="wk-title" id="Beginning">Wiktionary:Contact us</h1>
        </div>

        <nav class="wk-tabs" aria-label="Page tabs">
          <a class="is-active" href="contact.php" aria-current="page">Project page</a>
          <?php echo wk_link('contact-tab-discussion'); ?>
          <span class="wk-tabs__right">
            <a class="is-active" href="contact.php" aria-current="page">Read</a>
            <?php echo wk_link('contact-tab-source'); ?>
            <?php echo wk_link('contact-tab-history'); ?>
            <span class="wk-tabs__kebab" aria-label="More options">&#8942;</span>
          </span>
        </nav>

        <div class="wk-prose">
          <figure class="wk-figure">
            <img src="img/contact-us.svg" alt="Contact us">
            <figcaption><span>Contact us</span><span class="wk-figure__expand" aria-hidden="true">&#9974;</span></figcaption>
          </figure>

          <p>
            <strong>Important information:</strong> Wiktionary, a wiki-based open content dictionary,
            is operated by volunteers. Though it provides a free service without advertisement, it is
            a private enterprise and privately funded. It has no "editorial board", and its entries
            are written by volunteers around the world. Please see
            <?php echo wk_link('contact-about'); ?> for more information.
          </p>

          <div class="card wk-contactbox">
            <p><strong>General</strong><br>
              Contact trusted Wiktionary volunteers at
              <?php echo wk_link('contact-email'); ?>.</p>
            <p><strong>Press</strong><br>
              All inquiries from the press about Wiktionary should go to the
              <?php echo wk_link('contact-press-room'); ?>.</p>
            <p><strong>Copyright</strong><br>
              If you suspect that Wiktionary contains copyright-violating content, add a section to the
              <?php echo wk_link('contact-tea-room'); ?> and it will be dealt with.
              Or, you may contact
              <?php echo wk_link('contact-designated-agent'); ?>.</p>
          </div>

          <h2 id="Public_forums">Public forums</h2>
          <ul>
            <li>Ask word-related questions at the
              <?php echo wk_link('contact-information-desk'); ?>.<br>
              <em>What's the difference between practise and practice? &#126;&#126;&#126;&#126;</em></li>
            <li>Talk about Wiktionary entries, and the words that they contain, at the
              <?php echo wk_link('contact-tea-room'); ?>.<br>
              <em>Is hmph an interjection or a verb? &#126;&#126;&#126;&#126;</em></li>
            <li>Discuss Wiktionary guidelines and policies in the
              <?php echo wk_link('contact-beer-parlour'); ?>.<br>
              <em>Should Wiktionary contain words invented for novels? &#126;&#126;&#126;&#126;</em></li>
            <li>Get technical about the templates and software in the
              <?php echo wk_link('contact-grease-pit'); ?>.<br>
              <em>Can we get the search to convert ASCII into Arabic? &#126;&#126;&#126;&#126;</em></li>
            <li>Leave feedback at
              <?php echo wk_link('contact-feedback'); ?>.</li>
          </ul>

          <h2 id="Contact_a_user">Contact a user</h2>
          <ul>
            <li>No English? Use <?php echo wk_link('contact-babel'); ?>.</li>
            <li>Navigate to their user talk page and click the <a href="#">+</a>.</li>
          </ul>

          <!-- ---- Dynamic part: the message form ---------------------------- -->
          <section class="wk-message" aria-labelledby="Send_a_message">
            <h2 id="Send_a_message">Send us a message</h2>

            <p>
              Use the form below to send a message to the Wiktionary volunteers.
              All three fields are required.
            </p>

            <?php if ($messageSent) { ?>
              <div class="alert alert-success" role="status">
                <strong>Thank you.</strong> Your message has been received.
              </div>
            <?php } ?>

            <?php if ($errors !== []) { ?>
              <div class="alert alert-danger" role="alert">
                <p class="wk-alert__title"><strong>Please fix the following:</strong></p>
                <ul>
                  <?php foreach ($errors as $error) { ?>
                    <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                  <?php } ?>
                </ul>
              </div>
            <?php } ?>

            <form class="card card-body wk-form needs-validation" method="post"
                  action="contact.php#Send_a_message" novalidate>
              <input type="hidden" name="csrf_token"
                     value="<?php echo htmlspecialchars(wk_appearance_csrf(), ENT_QUOTES, 'UTF-8'); ?>">

              <div class="mb-3">
                <label class="form-label" for="contact-name">Your name *</label>
                <input class="form-control" id="contact-name" name="name" type="text"
                       value="<?php echo htmlspecialchars($formValues['name'], ENT_QUOTES, 'UTF-8'); ?>"
                       maxlength="<?php echo WK_CONTACT_MAX_NAME; ?>"
                       autocomplete="name" required>
                <div class="invalid-feedback">
                  Please enter your name (80 characters or fewer).
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label" for="contact-email">Your email address *</label>
                <input class="form-control" id="contact-email" name="email" type="email"
                       value="<?php echo htmlspecialchars($formValues['email'], ENT_QUOTES, 'UTF-8'); ?>"
                       maxlength="<?php echo WK_CONTACT_MAX_EMAIL; ?>"
                       autocomplete="email" required>
                <div class="invalid-feedback">
                  Please enter a valid email address, for example name@example.com.
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label" for="contact-message">Your message *</label>
                <textarea class="form-control" id="contact-message" name="message" rows="6"
                          minlength="10" maxlength="<?php echo WK_CONTACT_MAX_MESSAGE; ?>"
                          required><?php echo htmlspecialchars($formValues['message'], ENT_QUOTES, 'UTF-8'); ?></textarea>
                <div class="invalid-feedback">
                  Please write at least 10 characters (2000 at most).
                </div>
              </div>

              <button class="btn btn-primary" type="submit" name="contact_submit" value="1">
                Send message
              </button>
            </form>
          </section>

          <p class="wk-catbox">Category: <a href="https://en.wiktionary.org/wiki/Category:Wiktionary">Wiktionary</a></p>
        </div>
      </main>

    </div>
  </div>
    </div>
    <div class="wk-appearance-rail col-12 col-xl-auto">
      <?php wk_appearance(); ?>
    </div>
  </div><!-- /.wk-page-layout -->

  <script src="js/contact-form.js?v=20261205a"></script>
  <!-- Burger Mini Side Menu drop down -->
  <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
<!-- Shared Footer PHP -->
<?php $authFooter = true; $livePageTitle = 'Special:CreateAccount'; require_once __DIR__ . '/includes/helpers.php'; require __DIR__ . '/includes/footer.php'; ?>

