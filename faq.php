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
 * Output : HTML through includes/header.php, includes/page-frame.php and
 *          includes/footer.php.
 *
 * This page prints every question and answer stored in the data file, grouped
 * under the reference's topic headings, inside the same contents box and tab
 * strip the entry pages use.
 * =============================================================================
 */

require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/xml.php';
require_once __DIR__ . '/includes/page-frame.php';

$pageTitle  = 'Help:FAQ';
$activePage = 'faq';
/* The live page this one stands for; the footer's "Mobile view" opens it. */
$livePageTitle = 'Help:FAQ';
/* All three article pages run the wide frame; style.css keys the two-column
   layout off this class. */
$bodyClass  = 'wk-page--wide';

/* Every question and answer is stored in data/faq.xml, not in this file: the
   page only lays them out. wk_faq_sections() returns one entry per <section>
   node, in document order - which is also the order of the contents box. */
$faq = wk_faq_sections();

require __DIR__ . '/includes/header.php';
?>

<!-- ================================ HELP:FAQ =========================== -->
<?php
/* The shell is shared with the entry pages: contents box, title row, tabs. */
$tabs = array(
    array(
        array('label' => 'Help page', 'href' => 'faq.php', 'current' => 'page'),
        array('label' => 'Discussion', 'href' => 'https://en.wiktionary.org/wiki/Help_talk:FAQ'),
    ),
    array(
        array('label' => 'Read', 'href' => 'faq.php', 'current' => 'true'),
        array('label' => 'View source', 'href' => 'https://en.wiktionary.org/w/index.php?title=Help:FAQ&amp;action=edit'),
        array('label' => 'View history', 'href' => 'https://en.wiktionary.org/w/index.php?title=Help:FAQ&amp;action=history'),
    ),
);

wk_page_frame_open('Help:FAQ', (int) wk_faq_language_count(), wk_contents_flat($faq), $tabs);
?>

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
  <!-- ==================== /topic: <?php echo wk_escape($section['title']); ?> ==================== -->
<?php } ?>

<!-- ============================== /HELP:FAQ ============================ -->

<?php wk_page_frame_close('Category', array(
    array('label' => 'Help', 'href' => 'https://en.wiktionary.org/wiki/Category:Help'),
)); ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
