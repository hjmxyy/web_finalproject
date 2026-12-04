<?php
/**
 * =============================================================================
 * header.php - shared top of every page (document head, site header, <main>)
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 4 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * A page sets $pageTitle / $activePage / $bodyClass, includes this file, and
 * includes/footer.php closes <main>. The header bar follows the Bootstrap
 * navbar from the notes (p14-p16): container, brand, nav links, search form
 * and the account links.
 *
 * Notes used: p14-p16 (Bootstrap layout), p60-66 (forms), p85 (session).
 * =============================================================================
 */

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/auth.php';

wk_auth_start();

/* The token must exist before any HTML is printed, otherwise the fallback
   cookie cannot be set. Pages read it back with wk_csrf_token(). */
$wkCsrfToken = wk_csrf_token();

$pageTitle  = $pageTitle  ?? 'Wiktionary, the free dictionary';
$activePage = $activePage ?? 'home';
$bodyClass  = $bodyClass  ?? '';

/* Pages in util/ sit one folder below the root; prefix their links once. */
$wkPrefix = str_contains((string) ($_SERVER['SCRIPT_NAME'] ?? ''), '/util/') ? '../' : '';

$wkUser = wk_current_user();
$wkUsername = $wkUser !== null ? (string) $wkUser->username : null;

/* One-line message set by a page before including this file. */
$wkFlash = $_SESSION['wk_flash'] ?? null;
unset($_SESSION['wk_flash']);
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo wk_escape($pageTitle); ?></title>
  <link rel="icon" href="<?php echo $wkPrefix; ?>img/wiktionary-icon.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous">
  <link rel="stylesheet" href="<?php echo $wkPrefix; ?>css/style.css?v=<?php echo filemtime(__DIR__ . '/../css/style.css'); ?>">
</head>
<body id="top" class="<?php echo wk_escape(trim($bodyClass)); ?>">

<?php if (empty($wkBare)): ?>
<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="<?php echo $wkPrefix; ?>index.php">
      <img src="<?php echo $wkPrefix; ?>img/wiktionary-icon.png" alt="" width="34" height="34">
      <span class="d-block lh-sm">
        Wiktionary
        <small class="d-block text-secondary fw-normal" style="font-size: .72rem;">The free dictionary</small>
      </span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#wkNav"
            aria-controls="wkNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="wkNav">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link<?php echo $activePage === 'home' ? ' active' : ''; ?>" href="<?php echo $wkPrefix; ?>index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link<?php echo $activePage === 'items' ? ' active' : ''; ?>" href="<?php echo $wkPrefix; ?>items.php">Entries</a>
        </li>
        <li class="nav-item">
          <a class="nav-link<?php echo $activePage === 'faq' ? ' active' : ''; ?>" href="<?php echo $wkPrefix; ?>faq.php">FAQ</a>
        </li>
        <li class="nav-item">
          <a class="nav-link<?php echo $activePage === 'contact' ? ' active' : ''; ?>" href="<?php echo $wkPrefix; ?>contact.php">Contact</a>
        </li>
      </ul>

      <form class="d-flex me-lg-3 my-2 my-lg-0" action="<?php echo $wkPrefix; ?>items.php" method="get" role="search">
        <label class="visually-hidden" for="wk-search">Search entries</label>
        <input class="form-control me-2" id="wk-search" type="search" name="q"
               value="<?php echo wk_escape($_GET['q'] ?? ''); ?>" placeholder="Search entries">
        <button class="btn btn-primary" type="submit">Search</button>
      </form>

      <div class="navbar-text d-flex flex-wrap align-items-center gap-3 m-0">
        <?php if ($wkUsername !== null): ?>
          <span class="fw-semibold">Hi, <?php echo wk_escape($wkUsername); ?></span>
          <a href="<?php echo $wkPrefix; ?>logout.php">Log out</a>
        <?php else: ?>
          <a href="<?php echo $wkPrefix; ?>login.php">Log in</a>
          <a href="<?php echo $wkPrefix; ?>register.php">Create account</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<?php endif; ?>

<?php if (!empty($wkVectorHeader)): ?>
<header class="wk-vector">
  <div class="wk-vector__inner">
    <button class="wk-vector__menu" type="button" aria-label="Main menu">
      <span class="wk-vector__burger" aria-hidden="true"></span>
    </button>
    <a class="wk-vector__brand" href="<?php echo $wkPrefix; ?>index.php">
      <img src="<?php echo $wkPrefix; ?>img/wiktionary-icon.png" alt="" width="44" height="44">
      <span class="wk-vector__brandtext">
        <strong>Wiktionary</strong>
        <small>The free dictionary</small>
      </span>
    </a>
    <form class="wk-vector__search" action="<?php echo $wkPrefix; ?>items.php" method="get" role="search">
      <label class="visually-hidden" for="wk-vector-search">Search Wiktionary</label>
      <input id="wk-vector-search" type="search" name="q" placeholder="Search Wiktionary"
             value="<?php echo wk_escape($_GET['q'] ?? ''); ?>">
      <button type="submit">Search</button>
    </form>
    <nav class="wk-vector__account">
      <a href="https://donate.wikimedia.org/" target="_blank" rel="noopener">Donations</a>
      <?php if ($wkUsername !== null): ?>
        <a href="<?php echo $wkPrefix; ?>appearance.php">Preferences</a>
        <span class="fw-semibold">Hi, <?php echo wk_escape($wkUsername); ?></span>
        <a href="<?php echo $wkPrefix; ?>logout.php">Log out</a>
      <?php else: ?>
        <a href="<?php echo $wkPrefix; ?>register.php">Create account</a>
        <a href="<?php echo $wkPrefix; ?>login.php">Log in</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<?php endif; ?>

<?php if ($wkFlash !== null): ?>
  <div class="container mt-3">
    <div class="alert alert-success" role="status"><?php echo wk_escape((string) $wkFlash); ?></div>
  </div>
<?php endif; ?>

<main class="wk-main wk-content<?php echo !empty($wkWideContent) ? ' wk-content--wide' : ''; ?>">
