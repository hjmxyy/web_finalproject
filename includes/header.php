<?php
/**
 * =============================================================================
 * header.php - shared top of every page (document head and page shell)
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 30 November 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * Pages open <main> here and the shared footer closes it, so a page file holds
 * only its own content.
 *
 * NOTE: the site header bar (logo, search, nav, account links) is not drawn
 * here yet - a group member is building that part and it will be dropped into
 * the BODY marker below. Everything above the marker is the document shell the
 * whole site needs: doctype, <head>, the stylesheets and the opening <main>.
 * =============================================================================
 */

/* wk_escape() prints a logged-in username below, and the pages use it for
   their own output, so the helper is loaded here once. */
require_once __DIR__ . '/helpers.php';

/* Defaults, so a page that forgets to set them still renders sensibly. */
$pageTitle  = $pageTitle  ?? 'Wiktionary, the free dictionary';
$activePage = $activePage ?? 'home';
/* Optional class for <body>, used by a page that needs its own frame (the FAQ
   widens the column to fit its contents sidebar). */
$bodyClass  = $bodyClass  ?? '';

/* One session for the whole site: the account pages log in and out, and
   starting a session twice would raise a notice. */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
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

<!-- ======================== SITE HEADER (PLACEHOLDER) =================== -->
<!-- The header bar is being built by a group member. When it is ready it goes
     here, before <main>, and takes the place of this comment. -->
<!-- ======================== /SITE HEADER (PLACEHOLDER) ================== -->

<!-- ============================= PAGE BODY ============================== -->
<main class="wk-main wk-content">
