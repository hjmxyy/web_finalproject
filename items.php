<?php
/**
 * =============================================================================
 * items.php - the word page, the "Item" page
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 1 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * Output : the entry for "music", read from data/items.xml and drawn by
 *          includes/entry.php.
 *
 * This is the page a reader lands on first: the broad term. Its Derived terms
 * point at the Item Detail page, which details one of those terms.
 * =============================================================================
 */

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/xml.php';
require_once __DIR__ . '/includes/entry.php';

/* One fixed item: the word this page stands for. */
$itemId = 'music';

$entry = wk_item($itemId);

/* The data file should always carry it; if it does not, the page says so
   rather than printing half an entry. */
if ($entry === null) {
    http_response_code(404);
}

$pageTitle  = $entry === null ? 'Item not found' : $entry['headword'];
$activePage = 'item';
$bodyClass  = 'wk-page--wide wk-page--entry';

/* The live page this one stands for; the footer's "Mobile view" opens it. */
$livePageTitle = $entry === null ? 'Wiktionary:Main_Page' : $entry['headword'];

require __DIR__ . '/includes/header.php';
?>

<?php if ($entry === null) { ?>
<!-- ============================= ITEM NOT FOUND ========================= -->
<div class="wk-article">
  <h1 class="wk-page-title">Item not found</h1>
  <p>The word this page stands for is not in data/items.xml.</p>
</div>
<!-- ============================ /ITEM NOT FOUND ========================= -->
<?php } else { ?>

<!-- =============================== ITEM ================================= -->
<?php wk_entry_article($entry, 'items.php'); ?>
<!-- ============================== /ITEM ================================= -->

<?php } ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
