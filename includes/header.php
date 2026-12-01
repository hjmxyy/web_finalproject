<?php
/**
 * =============================================================================
 * header.php - shared top of every page (document head, site header, site nav)
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 30 November 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * Pages open <main> here and the shared footer closes it, so a page file holds
 * only its own content.
 * =============================================================================
 */

/* wk_escape() prints a logged-in username below, and the pages use it for
   their own output, so the helper is loaded here once. */
require_once __DIR__ . '/helpers.php';

/* Defaults, so a page that forgets to set them still renders sensibly. */
$pageTitle  = $pageTitle  ?? 'Wiktionary, the free dictionary';
$activePage = $activePage ?? 'home';
/* Optional class on <!-- The body carries the page-top id the contents panel points back to. -->
<body id="top" class="<?php echo wk_escape($bodyClass); ?>">, used by a page that needs its own frame (the FAQ
   widens the column to fit its contents sidebar). */
$bodyClass  = $bodyClass  ?? '';

/* One session for the whole site: the account pages log in and out, and
   starting a session twice would raise a notice. */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* The site links printed in the nav bar. 'key' is compared with $activePage
   to decide which link is highlighted. */
$siteNav = [
    ['label' => 'Home',        'href' => 'index.php',   'key' => 'home'],
    ['label' => 'All entries', 'href' => 'items.php',   'key' => 'items'],
    ['label' => 'FAQ',         'href' => 'faq.php',     'key' => 'faq'],
    ['label' => 'Contact',     'href' => 'contact.php', 'key' => 'contact'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo wk_escape($pageTitle); ?> - Wiktionary</title>

  <!-- Bootstrap 5.3.3, official CDN build (the only external CSS we use). -->
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <!-- Our own stylesheet, loaded after Bootstrap so it can override it. -->
  <link rel="stylesheet" href="css/style.css">
</head>
<!-- The body carries the page-top id the contents panel points back to. -->
<body id="top" class="<?php echo wk_escape($bodyClass); ?>">

<!-- ============================ SITE HEADER ============================= -->
<header class="wk-header">
  <div class="wk-shell wk-header__inner">

    <!-- Site menu. The reference keeps its links behind a hamburger button at
         the far left, so ours does the same; <details> opens it without any
         JavaScript. -->
    <details class="wk-header__menu">
      <summary class="wk-header__menu-button" aria-label="Site menu">&#9776;</summary>
      <ul class="wk-header__menu-list">
        <?php foreach ($siteNav as $item) { ?>
          <?php /* A page that is not written yet is left out, so the menu never
                   links to a 404 while the site is being built. */ ?>
          <?php if (!file_exists(__DIR__ . '/../' . $item['href'])) { continue; } ?>
          <li>
            <a class="wk-header__menu-link<?php echo $item['key'] === $activePage ? ' is-active' : ''; ?>"
               href="<?php echo $item['href']; ?>"><?php echo $item['label']; ?></a>
          </li>
        <?php } ?>
      </ul>
    </details>

    <!-- Wiktionary logo, the same round mark as the reference site.
         It always links back to the home page. -->
    <a class="wk-header__brand" href="index.php">
      <img src="img/wiktionary-icon.png" alt="" width="50" height="49">
      <span class="wk-header__wordmark">
        <span class="wk-header__wordmark-name">Wiktionary</span>
        <span class="wk-header__wordmark-tag">The free dictionary</span>
      </span>
    </a>

    <!-- Search box. It submits to items.php, which lists the matching entries,
         so a search never lands on a dead page. -->
    <form class="wk-header__search" action="items.php" method="get" role="search">
      <label class="visually-hidden" for="wk-search">Search entries</label>
      <input class="wk-header__search-input" id="wk-search" type="search"
             name="q" placeholder="Search Wiktionary">
      <button class="wk-header__search-button" type="submit">Search</button>
    </form>

    <!-- Personal links, right aligned like on the reference header. A logged-in
         visitor sees the name and a log-out link instead. -->
    <div class="wk-header__account">
      <?php /* The two Wikimedia-wide links the reference prints first; both open
               the real page they name. */ ?>
      <a href="https://donate.wikimedia.org/" target="_blank" rel="noopener noreferrer">Donations</a>
      <a href="https://en.wiktionary.org/wiki/Special:Preferences"
         target="_blank" rel="noopener noreferrer">Preferences</a>

      <?php if (!empty($_SESSION['username'])) { ?>
        <span class="wk-header__user"><?php echo wk_escape($_SESSION['username']); ?></span>
        <a href="login.php?action=logout">Log out</a>
      <?php } else { ?>
        <?php /* The reference prints "Create account" before "Log in". */ ?>
        <a href="register.php">Create account</a>
        <a href="login.php">Log in</a>
      <?php } ?>
    </div>

  </div>
</header>

<!-- ============================ /SITE HEADER ============================= -->

<!-- ============================= PAGE BODY ============================== -->
<main class="wk-main wk-content">
