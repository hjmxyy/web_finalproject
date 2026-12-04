<?php
/**
 * =============================================================================
 * items.php - all dictionary entries, with search and an A-Z filter
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 4 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * Reads data/items.xml with SimpleXML (notes p90), filters in PHP, and prints
 * the cards with Bootstrap's grid (notes p16) and badges (p15).
 * =============================================================================
 */

declare(strict_types=1);

$pageTitle  = 'Entries - Wiktionary';
$activePage = 'items';

require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/xml.php';

$items = wk_xml_load('items.xml');

$q      = trim((string) ($_GET['q'] ?? ''));
$letter = strtoupper(substr(trim((string) ($_GET['letter'] ?? '')), 0, 1));
$letters = range('A', 'Z');

/* Keep the entries that match both the search box and the letter bar. */
$matches = [];
foreach ($items->item as $item) {
    $headword = (string) $item->headword;
    if ($q !== '' && stripos($headword, $q) === false) {
        continue;
    }
    if ($letter !== '' && strtoupper(substr($headword, 0, 1)) !== $letter) {
        continue;
    }
    $matches[] = $item;
}

/** First sentence of the "self" sister lead, used as the card summary. */
function wk_item_summary(SimpleXMLElement $item): string
{
    foreach ($item->sisters->sister ?? [] as $sister) {
        $html = (string) $sister->lead;
        if ($html !== '') {
            $text = trim(strip_tags($html));
            return $text;
        }
    }
    return 'No summary yet.';
}
?>
<section class="wk-entries">
  <nav class="wk-breadcrumb" aria-label="Breadcrumb">
    <a href="index.php">Home</a> <span>/</span> <span aria-current="page">Entries</span>
  </nav>

  <div class="wk-entries__head">
    <h1 class="wk-page-title">Entries</h1>
    <p class="wk-lead mb-0">
      <?php echo count($matches); ?> of <?php echo count($items->item); ?> entries
      <?php if ($q !== ''): ?>matching “<?php echo wk_escape($q); ?>”<?php endif; ?>
      <?php if ($letter !== ''): ?>starting with “<?php echo wk_escape($letter); ?>”<?php endif; ?>
    </p>
  </div>

  <form class="wk-entries__search" action="items.php" method="get" role="search">
    <label class="visually-hidden" for="q">Search entries</label>
    <input class="form-control" id="q" type="search" name="q" value="<?php echo wk_escape($q); ?>"
           placeholder="Search a word">
    <?php if ($letter !== ''): ?><input type="hidden" name="letter" value="<?php echo wk_escape($letter); ?>"><?php endif; ?>
    <button class="btn btn-primary" type="submit">Search</button>
    <?php if ($q !== '' || $letter !== ''): ?>
      <a class="btn btn-link" href="items.php">Clear</a>
    <?php endif; ?>
  </form>

  <nav class="wk-alpha" aria-label="Filter by first letter">
    <a class="<?php echo $letter === '' ? 'is-active' : ''; ?>" href="items.php<?php echo $q !== '' ? '?q=' . rawurlencode($q) : ''; ?>">All</a>
    <?php foreach ($letters as $one): ?>
      <a class="<?php echo $letter === $one ? 'is-active' : ''; ?>"
         href="items.php?letter=<?php echo $one; ?><?php echo $q !== '' ? '&amp;q=' . rawurlencode($q) : ''; ?>"><?php echo $one; ?></a>
    <?php endforeach; ?>
  </nav>

  <?php if ($matches === []): ?>
    <div class="alert alert-warning mt-4">No entry matches that filter. Try another word.</div>
  <?php else: ?>
    <div class="row g-4 wk-entry-grid">
      <?php foreach ($matches as $item): ?>
        <div class="col-12 col-md-6 col-lg-4">
          <article class="card wk-entry-card h-100">
            <div class="card-body">
              <h2 class="h5 mb-2">
                <a class="wk-entry-card__link" href="item.php?id=<?php echo rawurlencode((string) $item['id']); ?>">
                  <?php echo wk_escape((string) $item->headword); ?>
                </a>
              </h2>
              <p class="wk-entry-card__summary mb-3"><?php echo wk_escape(wk_item_summary($item)); ?></p>
              <span class="badge text-bg-light"><?php echo wk_escape((string) $item->language_count); ?> languages</span>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
