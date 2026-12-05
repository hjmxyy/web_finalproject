<?php
/**
 * =============================================================================
 * item_detail.php - one word's detail page, the "Item Detail" page
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 1 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * Input  : ?id= - which entry to detail; data/item_details.xml holds them.
 * Output : HTML through includes/header.php and includes/footer.php.
 *
 * The page prints whatever the data file gives it: a second term needs a
 * second <item> here and no change to this file. The article itself is drawn
 * by includes/entry.php, which the Item page uses as well.
 * =============================================================================
 */

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/xml.php';
require_once __DIR__ . '/includes/entry.php';

/* Only lower-case slugs reach the data file. No id at all is not an error: the
   page still has one detail to show, the entry the Item page links to. */
$hasId     = array_key_exists('id', $_GET);
$requested = $hasId ? $_GET['id'] : '';
$isString  = is_string($requested);
$requested = $isString ? $requested : '';

$isSlug     = $requested !== '' && preg_match('/^[a-z_]+$/', $requested);
$useDefault = $requested === '' && (!$hasId || $isString);
$itemId     = $isSlug ? $requested : 'absolute_music';

/* An id that cannot name a file entry is a bad request, so it falls through to
   the 404 below instead of quietly showing a different entry. */
$entry = ($isSlug || $useDefault) ? wk_item_detail($itemId) : null;

/* The word itself is an item, not a detail, so an address that asks this page
   for one is sent to the item page instead of ending in a 404 - links shared
   before the two pages were split keep working. */
if ($entry === null && wk_item($itemId) !== null) {
    header('Location: items.php', true, 301);
    exit;
}

/* A missing entry is a 404, not an empty page. */
if ($entry === null) {
    http_response_code(404);
}

$pageTitle  = $entry === null ? 'Entry not found' : $entry['headword'];
$activePage = 'item_detail';
$bodyClass  = 'wk-page--wide wk-page--entry';

/* The live page this one stands for; the footer's "Mobile view" opens it. */
$livePageTitle = $entry === null ? 'Wiktionary:Main_Page' : $entry['headword'];

require __DIR__ . '/includes/header.php';
?>

<?php if ($entry === null) { ?>
<!-- ============================ ENTRY NOT FOUND ========================= -->
<div class="wk-article">
  <h1 class="wk-page-title">Entry not found</h1>
  <p>There is no entry with that id in our dictionary.</p>
  <p><a href="items.php">Open the music item page</a></p>
</div>
<!-- =========================== /ENTRY NOT FOUND ========================= -->
<?php } else { ?>

<!-- ============================ ITEM DETAIL ============================= -->
<?php wk_entry_article($entry, 'item_detail.php?id=' . wk_escape($entry['id'])); ?>
<!-- =========================== /ITEM DETAIL ============================= -->

<?php } ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
