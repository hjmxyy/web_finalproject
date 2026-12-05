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
 * Pages open <main> here and includes/footer.php closes it.
 * navigation-bar.php (the group's bar) prints above <main> on every page.
 * =============================================================================
 */

/* Loaded once here; every page prints through it. */
require_once __DIR__ . '/helpers.php';

/* Defaults for a page that does not set them. */
$pageTitle  = $pageTitle  ?? 'Wiktionary, the free dictionary';
$activePage = $activePage ?? 'home';
/* Optional <body> class; the article pages widen their column with it. */
$bodyClass  = $bodyClass  ?? '';
/* Optional list of extra stylesheets for one page, given as paths under css/
   such as ['css/example.css']; each goes through the same version stamp as
   style.css. No page needs one at present. */
$pageStyles = $pageStyles ?? [];

/* One session per request; starting it twice would raise a notice. */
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

  <!-- Bootstrap 5.3.3, official CDN build. The integrity hash is the one
       published for this file, so a changed copy would be refused. -->
  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous">
  <!-- Our stylesheet, loaded after Bootstrap so it overrides it. The version
       stamp is the file's own timestamp, so an edited rule is never served from
       a browser's cache; the @ hides the warning if the file is ever missing. -->
  <link rel="stylesheet"
        href="css/style.css?v=<?php echo @filemtime(__DIR__ . '/../css/style.css'); ?>">
  <!-- The group's navigation bar, in its own file so the bar and the pages can
       be changed without touching each other; the stamp works as above. -->
  <link rel="stylesheet"
        href="css/navigation-bar.css?v=<?php echo @filemtime(__DIR__ . '/../css/navigation-bar.css'); ?>">
  <!-- A page's own rules, if it named any. -->
  <?php foreach ($pageStyles as $stylesheet) { ?>
    <link rel="stylesheet"
          href="<?php echo wk_escape($stylesheet); ?>?v=<?php echo @filemtime(__DIR__ . '/../' . $stylesheet); ?>">
  <?php } ?>
  <!-- The site's own dictionary mark, so the tab is recognisable. -->
  <link rel="icon" type="image/png" href="img/wiktionary-icon.png">

  <!-- Appearance settings first, before the page is drawn: the script reads the
       reader's stored choices and puts them on <html>, so no page flashes from
       one text size to another. The stamp works like the stylesheet's. -->
  <script src="js/appearance.js?v=<?php echo @filemtime(__DIR__ . '/../js/appearance.js'); ?>"></script>
</head>
<body id="top" class="<?php echo wk_escape($bodyClass); ?>">

<!-- ============================= SITE HEADER ============================ -->
<!-- The group's bar, full width above the page shell. Its menu panel is opened
       by js/navigation.js, which runs here because the bar is already printed. -->
<?php require __DIR__ . '/../navigation-bar.php'; ?>
<script src="js/navigation.js?v=<?php echo @filemtime(__DIR__ . '/../js/navigation.js'); ?>"></script>
<!-- ============================ /SITE HEADER =========================== -->

<!-- ============================= PAGE BODY ============================== -->
<main class="wk-main wk-content">
