<?php
/**
 * =============================================================================
 * faq.php - the help / FAQ page
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 1 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * Input  : data/faq.xml (read through includes/xml.php).
 * Output : HTML through includes/header.php and includes/footer.php.
 * =============================================================================
 */

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/xml.php';

$pageTitle  = 'Help:FAQ';
$activePage = 'faq';
/* The live page this one stands for; the footer's "Mobile view" opens it. */
$livePageTitle = 'Help:FAQ';
/* Both finished pages run the wide frame; the FAQ takes it here, and
   style.css keys the two-column layout off this class. */
$bodyClass  = 'wk-page--wide';

/* Every question and answer is stored in data/faq.xml, not in this file: the
   page only lays them out. wk_faq_sections() returns one entry per <section>
   node, in document order - which is also the order of the contents box below.
   Each entry carries the anchor id, the heading, and the answer markup. */
$faq = wk_faq_sections();

require __DIR__ . '/includes/header.php';
?>

<!-- ================================ HELP:FAQ =========================== -->
<!-- Two columns: contents on the left, article on the right. The Bootstrap
     grid stacks them below 992px; the 176px / 916px tracks live in style.css. -->
<div class="wk-page-grid row g-0">

  <aside class="wk-toc-panel col-12 col-lg-auto" aria-label="Contents">
    <!-- A <details> that starts open, so the list folds away like the reference. -->
    <details class="wk-toc-box" open>
      <summary class="wk-toc-summary">
        <span class="wk-toc-title">Contents</span>
        <!-- Fold control: "hide" while open, "show" once folded (see style.css). -->
        <span class="wk-toc-toggle" aria-hidden="true"></span>
      </summary>
      <p class="wk-toc-group"><a href="#top">Beginning</a></p>
      <ul class="wk-toc-list">
        <?php foreach ($faq as $section) { ?>
          <li><a href="#<?php echo wk_escape($section['id']); ?>"><?php
            echo wk_escape($section['title']);
          ?></a></li>
        <?php } ?>
      </ul>
    </details>
  </aside>

  <div class="wk-article col-12 col-lg-auto">

    <!-- Title row, with the language count at its right end. -->
    <div class="wk-page-title-row">
      <h1 class="wk-page-title">Help:FAQ</h1>
      <!-- A button, not a link: there is no language picker behind it. -->
      <button class="wk-page-languages" type="button">
        <!-- The glyph lives in img/ and style.css paints it in the link colour,
             so no vector data sits in this file. -->
        <span class="wk-page-languages__icon" aria-hidden="true"></span>
        <?php echo wk_faq_language_count(); ?> languages
        <span class="wk-page-languages__chevron" aria-hidden="true"></span>
      </button>
    </div>

    <!-- Tab strip: page tabs on the left, view tabs on the right. The view tabs
         open the matching page on the live site; there is no editing here. -->
    <nav class="wk-page-tabs d-flex flex-wrap align-items-center justify-content-between"
         aria-label="Page tabs">
      <span class="wk-page-tabs__group">
        <a class="is-active" href="faq.php" aria-current="page">Help page</a>
        <a href="https://en.wiktionary.org/wiki/Help_talk:FAQ"
           target="_blank" rel="noopener noreferrer">Discussion</a>
      </span>
      <span class="wk-page-tabs__group">
        <a class="is-active" href="faq.php" aria-current="true">Read</a>
        <a href="https://en.wiktionary.org/w/index.php?title=Help:FAQ&amp;action=edit"
           target="_blank" rel="noopener noreferrer">View source</a>
        <a href="https://en.wiktionary.org/w/index.php?title=Help:FAQ&amp;action=history"
           target="_blank" rel="noopener noreferrer">View history</a>
      </span>

      <!-- The three dots: a real button; no menu opens behind it. -->
      <button class="wk-page-tabs__more" type="button" aria-label="More">&#8942;</button>
    </nav>

    <!-- Shortcut box: it floats at the top right of the article and becomes a
         normal block on narrow screens (see style.css). -->
    <aside class="wk-faq__shortcut">
      <a href="https://en.wiktionary.org/wiki/Wiktionary:Shortcut"
         target="_blank" rel="noopener">Shortcut</a>:<br>
      <code><a href="https://en.wiktionary.org/wiki/Wiktionary:FAQ"
         target="_blank" rel="noopener">WT:FAQ</a></code>
    </aside>

<?php foreach ($faq as $section) { ?>
  <!-- ==================== topic: <?php echo wk_escape($section['title']); ?> ================= -->
  <section id="<?php echo wk_escape($section['id']); ?>">
    <h2 class="wk-faq__topic">
      <?php /* Some titles carry links, so those sections ship ready-made markup. */
            echo isset($section['title_html'])
                 ? $section['title_html']
                 : wk_escape($section['title']); ?>
    </h2>

    <?php /* Questions are tagged for styling; answers keep their indent and links. */ ?>
    <?php echo $section['html']; ?>
  </section>
  <!-- ==================== /topic: <?php echo wk_escape($section['title']); ?> ================ -->
<?php } ?>

    <!-- Category line that closes the article, as on the reference. -->
    <div class="wk-catlinks">
      <a href="https://en.wiktionary.org/wiki/Special:Categories"
         target="_blank" rel="noopener noreferrer">Category</a>:
      <ul>
        <li><a href="https://en.wiktionary.org/wiki/Category:Help"
               target="_blank" rel="noopener noreferrer">Help</a></li>
      </ul>
    </div>

  </div>

</div>
<!-- ================================ /HELP:FAQ ========================== -->

<?php require __DIR__ . '/includes/footer.php'; ?>
