<?php
/**
 * =============================================================================
 * faq.php - Help:FAQ, built from data/faq.xml with a Bootstrap accordion
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 4 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * The sections come from includes/xml.php::wk_faq_sections() (notes p90).
 * The accordion and the contents card are Bootstrap components (notes p16).
 * =============================================================================
 */

declare(strict_types=1);

$pageTitle  = 'Help:FAQ - Wiktionary';
$activePage = 'faq';

require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/xml.php';

$sections = wk_faq_sections();
?>
<section class="wk-faq">
  <nav class="wk-breadcrumb" aria-label="Breadcrumb">
    <a href="index.php">Home</a> <span>/</span> <span aria-current="page">Help:FAQ</span>
  </nav>

  <div class="row g-4">
    <div class="col-12 col-lg-3">
      <aside class="card wk-contents-card">
        <div class="card-body">
          <h2 class="h6 text-uppercase text-secondary mb-3">Contents</h2>
          <a class="wk-contents-card__top" href="#top">Beginning</a>
          <ul class="wk-contents-card__list">
            <?php foreach ($sections as $section): ?>
              <li><a href="#<?php echo wk_escape($section['id']); ?>"><?php echo wk_escape($section['title']); ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </aside>
    </div>

    <div class="col-12 col-lg-9">
      <h1 class="wk-page-title">Help:FAQ</h1>
      <p class="wk-lead">
        Answers to the questions new editors ask most often. Every answer is stored in
        <code>data/faq.xml</code> and rendered with PHP and Bootstrap.
      </p>

      <div class="accordion wk-faq__accordion" id="faqAccordion">
        <?php foreach ($sections as $index => $section): ?>
          <div class="accordion-item" id="<?php echo wk_escape($section['id']); ?>">
            <h2 class="accordion-header">
              <button class="accordion-button<?php echo $index === 0 ? '' : ' collapsed'; ?>"
                      type="button" data-bs-toggle="collapse"
                      data-bs-target="#faq-<?php echo wk_escape($section['id']); ?>"
                      aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>"
                      aria-controls="faq-<?php echo wk_escape($section['id']); ?>">
                <?php echo wk_escape($section['title']); ?>
              </button>
            </h2>
            <div id="faq-<?php echo wk_escape($section['id']); ?>"
                 class="accordion-collapse collapse<?php echo $index === 0 ? ' show' : ''; ?>"
                 data-bs-parent="#faqAccordion">
              <div class="accordion-body wk-faq__answer">
                <?php echo $section['html']; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
