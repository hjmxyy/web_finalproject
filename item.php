<?php
/**
 * =============================================================================
 * item.php - one dictionary entry, built from data/items.xml
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 4 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * The page finds the entry by id with SimpleXML (notes p90), then prints each
 * section of HTML. Bootstrap's grid puts the contents card next to the text
 * (notes p16), and the table of contents is plain anchors.
 * =============================================================================
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/xml.php';

$id    = trim((string) ($_GET['id'] ?? ''));
$items = wk_xml_load('items.xml');
$item  = null;

foreach ($items->item as $candidate) {
    if ((string) $candidate['id'] === $id) {
        $item = $candidate;
        break;
    }
}

if ($item === null) {
    http_response_code(404);
    $pageTitle  = 'Entry not found - Wiktionary';
    $activePage = 'items';
    require __DIR__ . '/includes/header.php';
    ?>
    <section class="wk-entries">
      <nav class="wk-breadcrumb" aria-label="Breadcrumb">
        <a href="index.php">Home</a> <span>/</span> <a href="items.php">Entries</a>
      </nav>
      <div class="alert alert-warning">
        <h1 class="h4">That entry does not exist</h1>
        <p class="mb-0"><a href="items.php">Back to all entries</a>.</p>
      </div>
    </section>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

$headword   = (string) $item->headword;
$pageTitle  = $headword . ' - Wiktionary';
$activePage = 'items';

require __DIR__ . '/includes/header.php';

$sections = [];
foreach ($item->language->sections->section ?? [] as $section) {
    $sections[] = $section;
}
?>
<section class="wk-item">
  <nav class="wk-breadcrumb" aria-label="Breadcrumb">
    <a href="index.php">Home</a> <span>/</span>
    <a href="items.php">Entries</a> <span>/</span>
    <span aria-current="page"><?php echo wk_escape($headword); ?></span>
  </nav>

  <div class="row g-4">
    <div class="col-12 col-lg-9">
      <h1 class="wk-page-title mb-1"><?php echo wk_escape($headword); ?></h1>
      <p class="text-secondary mb-3">
        <?php $languageName = trim((string) $item->language->name); ?>
        <?php if ($languageName !== ''): ?><?php echo wk_escape($languageName); ?> · <?php endif; ?>
        <?php echo wk_escape((string) $item->language_count); ?> languages
      </p>

      <?php if ((string) $item->hatnote !== ''): ?>
        <p class="wk-item__hatnote"><?php echo $item->hatnote; ?></p>
      <?php endif; ?>

      <?php foreach ($sections as $section): ?>
        <article class="wk-item__section" id="<?php echo wk_escape((string) $section['id']); ?>">
          <h2><?php echo wk_escape((string) $section->title); ?></h2>
          <?php echo $section->html; ?>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="col-12 col-lg-3">
      <aside class="card wk-contents-card wk-item__toc">
        <div class="card-body">
          <h2 class="h6 text-uppercase text-secondary mb-2">Contents</h2>
          <ul>
            <?php foreach ($sections as $section): ?>
              <li>
                <a href="#<?php echo wk_escape((string) $section['id']); ?>">
                  <?php echo wk_escape((string) $section->title); ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </aside>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
