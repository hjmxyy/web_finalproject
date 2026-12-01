<?php
/**
 * =============================================================================
 * item_detail.php - one dictionary entry, the "Item Detail" page
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 1 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * Input  : ?id= - which entry to show; data/items.xml holds the entries.
 * Output : HTML through includes/header.php and includes/footer.php.
 *
 * The page prints whatever the data file gives it: a second word needs a
 * second <item> here and no change to this file.
 * =============================================================================
 */

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/xml.php';

/* Only lower-case slugs reach the data file; anything else is a bad request. */
$itemId = $_GET['id'] ?? '';
if (!preg_match('/^[a-z_]+$/', is_string($itemId) ? $itemId : '')) {
    $itemId = '';
}

$entry = $itemId === '' ? null : wk_item($itemId);

/* A missing entry is a 404, not an empty page. */
if ($entry === null) {
    http_response_code(404);
}

$pageTitle  = $entry === null ? 'Entry not found' : $entry['headword'];
$activePage = 'item';
$bodyClass  = 'wk-page--wide wk-page--entry';

/* Live-site edit links: the entry's own name, with spaces as underscores. */
$entryPath = $entry === null
    ? ''
    : rawurlencode(str_replace(' ', '_', $entry['headword']));

/* The live page this one stands for; the footer's "Mobile view" opens it. */
$livePageTitle = $entry === null ? 'Wiktionary:Main_Page' : $entry['headword'];

/* Contents: the language heads every row, and a level-4 section hangs under
   the level-3 section before it. */
$tocChildren = [];

if ($entry !== null) {
    foreach ($entry['sections'] as $section) {
        if ($section['level'] === 4 && $tocChildren !== []) {
            $tocChildren[count($tocChildren) - 1]['children'][] = $section;
        } else {
            $tocChildren[] = ['section' => $section, 'children' => []];
        }
    }
}

require __DIR__ . '/includes/header.php';
?>

<?php if ($entry === null) { ?>
<!-- ============================ ENTRY NOT FOUND ========================= -->
<div class="wk-article">
  <h1 class="wk-page-title">Entry not found</h1>
  <p>There is no entry with that id in our dictionary.</p>
  <p><a href="item_detail.php?id=absolute_music">Open the absolute music entry</a></p>
</div>
<!-- =========================== /ENTRY NOT FOUND ========================= -->
<?php } else { ?>

<!-- ============================ ITEM DETAIL ============================= -->
<!-- Two columns, the same frame as the help page: contents left, article right. -->
<div class="wk-page-grid row g-0">

  <aside class="wk-toc-panel col-12 col-lg-auto" aria-label="Contents">
    <details class="wk-toc-box" open>
      <summary class="wk-toc-summary">
        <span class="wk-toc-title">Contents</span>
        <span class="wk-toc-toggle" aria-hidden="true"></span>
      </summary>
      <p class="wk-toc-group"><a href="#top">Beginning</a></p>
      <ul class="wk-toc-list">
        <li>
          <a href="#<?php echo wk_escape($entry['language']); ?>"><svg
            class="wk-toc-caret" viewBox="0 0 8 8" width="8" height="8"
            aria-hidden="true" focusable="false"><path d="M1 2.5 4 5.5 7 2.5"
            fill="none" stroke="currentColor" stroke-width="1.5" /></svg><?php
            echo wk_escape($entry['language']);
          ?></a>
          <ul class="wk-toc-list">
            <?php foreach ($tocChildren as $branch) { ?>
              <li>
                <a href="#<?php echo wk_escape($branch['section']['id']); ?>"><?php
                  echo wk_escape($branch['section']['title']);
                ?></a>
                <?php if ($branch['children'] !== []) { ?>
                  <ul class="wk-toc-list">
                    <?php foreach ($branch['children'] as $child) { ?>
                      <li><a href="#<?php echo wk_escape($child['id']); ?>"><?php
                        echo wk_escape($child['title']);
                      ?></a></li>
                    <?php } ?>
                  </ul>
                <?php } ?>
              </li>
            <?php } ?>
          </ul>
        </li>
      </ul>
    </details>
  </aside>

  <div class="wk-article col-12 col-lg-auto">

    <!-- Title row: the headword, with the language count at its right end. -->
    <div class="wk-page-title-row">
      <h1 class="wk-page-title"><?php echo wk_escape($entry['headword']); ?></h1>
      <!-- A button, not a link: there is no language picker behind it. -->
      <button class="wk-page-languages" type="button">
        <span class="wk-page-languages__icon" aria-hidden="true"></span>
        <?php echo (int) $entry['language_count']; ?> languages
        <span class="wk-page-languages__chevron" aria-hidden="true"></span>
      </button>
    </div>

    <!-- Tab strip: no editing here, so edit and history open the live page. -->
    <nav class="wk-page-tabs d-flex flex-wrap align-items-center justify-content-between"
         aria-label="Page tabs">
      <span class="wk-page-tabs__group">
        <a class="is-active" href="item_detail.php?id=<?php echo wk_escape($entry['id']); ?>"
           aria-current="page">Entry</a>
        <!-- class="new": the reference has no talk page for this entry either. -->
        <a class="new" target="_blank" rel="noopener noreferrer"
           href="https://en.wiktionary.org/w/index.php?title=Talk:<?php echo $entryPath; ?>&amp;action=edit&amp;redlink=1">Discussion</a>
        <a class="new" target="_blank" rel="noopener noreferrer"
           href="https://en.wiktionary.org/w/index.php?title=Citations:<?php echo $entryPath; ?>&amp;action=edit&amp;redlink=1">Citations</a>
      </span>
      <span class="wk-page-tabs__group">
        <a class="is-active" href="item_detail.php?id=<?php echo wk_escape($entry['id']); ?>"
           aria-current="true">Read</a>
        <a href="https://en.wiktionary.org/w/index.php?title=<?php echo $entryPath; ?>&amp;action=edit"
           target="_blank" rel="noopener noreferrer">Edit</a>
        <a href="https://en.wiktionary.org/w/index.php?title=<?php echo $entryPath; ?>&amp;action=history"
           target="_blank" rel="noopener noreferrer">View history</a>
      </span>

      <button class="wk-page-tabs__more" type="button" aria-label="More">&#8942;</button>
    </nav>

    <!-- ======================= language: English ======================= -->
    <section id="<?php echo wk_escape($entry['language']); ?>">

      <div class="wk-entry__heading wk-entry__heading--language">
        <h2><?php echo wk_escape($entry['language']); ?></h2>
        <span class="wk-entry__editsection">[<a
          href="https://en.wiktionary.org/w/index.php?title=<?php echo $entryPath; ?>&amp;action=edit&amp;section=1"
          target="_blank" rel="noopener noreferrer">edit</a>]</span>
      </div>

      <?php if ($entry['sisters'] !== []) { ?>
        <!-- Sister plates: the entry's word on the other projects. -->
        <div class="wk-entry__sisters">
          <?php foreach ($entry['sisters'] as $sister) { ?>
            <div class="wk-entry__sister wk-entry__sister--<?php echo wk_escape($sister['project']); ?>">
              <span class="wk-entry__sister-icon" aria-hidden="true"></span>
              <p class="wk-entry__sister-text"><?php echo wk_escape($sister['lead']); ?>
                <a href="<?php echo wk_escape($sister['href']); ?>" target="_blank"
                   rel="noopener noreferrer"><i><?php echo wk_escape($sister['label']); ?></i></a></p>
            </div>
          <?php } ?>
        </div>
        <!-- /Sister plates -->
      <?php } ?>

      <?php foreach ($entry['sections'] as $section) {
            /* The data file may only ask for the two levels the entry uses. */
            $tag = $section['level'] === 4 ? 'h4' : 'h3'; ?>
        <!-- ==================== <?php echo wk_escape($section['title']); ?> ==================== -->
        <section id="<?php echo wk_escape($section['id']); ?>">

          <div class="wk-entry__heading<?php echo $tag === 'h4' ? ' wk-entry__heading--sub' : ''; ?>">
            <<?php echo $tag; ?>><?php echo wk_escape($section['title']); ?></<?php echo $tag; ?>>
            <span class="wk-entry__editsection">[<a
              href="https://en.wiktionary.org/w/index.php?title=<?php echo $entryPath; ?>&amp;action=edit&amp;section=<?php echo wk_escape($section['edit']); ?>"
              target="_blank" rel="noopener noreferrer">edit</a>]</span>
          </div>

          <?php echo $section['html']; ?>
        </section>
        <!-- =================== /<?php echo wk_escape($section['title']); ?> =================== -->
      <?php } ?>

    </section>
    <!-- ====================== /language: English ======================= -->

    <!-- Category line that closes the entry, as on the reference. -->
    <div class="wk-catlinks">
      <a href="https://en.wiktionary.org/wiki/Special:Categories"
         target="_blank" rel="noopener noreferrer">Categories</a>:
      <ul><?php
        // Chips are echoed back to back: a newline would render as a space.
        $chips = array();
        foreach ($entry['categories'] as $category) {
          $chips[] = '<li><a href="' . wk_escape($category['href'])
                   . '" target="_blank" rel="noopener noreferrer">'
                   . wk_escape($category['label']) . '</a></li>';
        }
        echo implode('', $chips);
      ?></ul>
    </div>

  </div>

</div>
<!-- =========================== /ITEM DETAIL ============================= -->

<?php } ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
