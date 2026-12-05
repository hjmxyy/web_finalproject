<?php
/**
 * =============================================================================
 * page-frame.php - the frame every article page shares
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 1 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * The entry pages and the help page all print the same shell: the Appearance
 * rail on the right, the contents box on the left, the article between them,
 * with the title row and tab strip on top. The shell lives here once; the page
 * passes in its own title, contents list and tabs.
 * =============================================================================
 */

require_once __DIR__ . '/appearance.php';

/**
 * wk_page_frame_open() - print the contents box, title row and tab strip, and
 * open the article column. Everything the page then prints sits inside it.
 *
 * Input : $title         - the page title, printed in the h1.
 *         $languageCount - the count for the "N languages" button, or null
 *                          when the page has no language picker.
 *         $contentsHtml  - ready-made markup for the contents list (ul.wk-toc-list).
 *         $tabGroups     - one array per tab group, each holding tab arrays:
 *                          label, href, and optionally current (the aria-current
 *                          value; leave it out for a plain tab) and new (true for
 *                          a link the live page has no target for, printed red).
 * Output: nothing; the markup goes straight into the page's <main>.
 */
function wk_page_frame_open(
    string $title,
    ?int $languageCount,
    string $contentsHtml,
    array $tabGroups
): void {
    ?>

    <!-- Three columns on a wide screen: contents, article, appearance. The
         Bootstrap grid stacks them below 992px; the tracks live in style.css. -->
    <div class="wk-page-grid row g-0">

      <!-- The reference pins its reader settings in the right rail, level with
           the title, beside the contents box; the grid below puts this column
           there on a wide screen and at the top of the page on a narrow one,
           because the markup prints this column first. -->
      <aside class="wk-appearance-rail col-12 col-lg-auto" aria-label="Appearance">
        <?php wk_appearance(); ?>
      </aside>

      <aside class="wk-toc-panel col-12 col-lg-auto" aria-label="Contents">
        <!-- A <details> that starts open, so the list folds away like the reference. -->
        <details class="wk-toc-box" open>
          <summary class="wk-toc-summary">
            <span class="wk-toc-title">Contents</span>
            <!-- Fold control: "hide" while open, "show" once folded (see style.css). -->
            <span class="wk-toc-toggle" aria-hidden="true"></span>
          </summary>
          <p class="wk-toc-group"><a href="#top">Beginning</a></p>
          <?php echo $contentsHtml; ?>
        </details>
      </aside>

      <div class="wk-article col-12 col-lg-auto">

        <!-- Title row: the page title, with the language count at its right end. -->
        <div class="wk-page-title-row">
          <h1 class="wk-page-title"><?php echo wk_escape($title); ?></h1>
          <?php if ($languageCount !== null) { ?>
            <!-- A button, not a link: there is no language picker behind it. -->
            <button class="wk-page-languages" type="button">
              <!-- The glyph lives in img/ and style.css paints it in the link colour,
                   so no vector data sits in this file. -->
              <span class="wk-page-languages__icon" aria-hidden="true"></span>
              <?php echo $languageCount; ?> languages
              <span class="wk-page-languages__chevron" aria-hidden="true"></span>
            </button>
          <?php } ?>
        </div>

        <!-- Tab strip: page tabs on the left, view tabs on the right. No editing
             happens here, so edit and history open the live site. -->
        <nav class="wk-page-tabs d-flex flex-wrap align-items-center justify-content-between"
             aria-label="Page tabs">
          <?php foreach ($tabGroups as $group) { ?>
            <span class="wk-page-tabs__group">
              <?php foreach ($group as $tab) {
                    // A tab is current on one page only, and red only where the
                    // live page has no such tab; both default to no.
                    $current = isset($tab['current']) ? $tab['current'] : '';
                    ?>
                <a<?php
                  // class="new" only where the live page has no such tab, so the
                  // link prints red instead of blue.
                  echo !empty($tab['new']) ? ' class="new"' : ($current !== '' ? ' class="is-active"' : '');
                ?><?php
                  // A tab whose page lives on the live site opens in a new tab.
                  echo strpos($tab['href'], 'http') === 0
                      ? ' target="_blank" rel="noopener noreferrer"'
                      : '';
                ?> href="<?php echo $tab['href']; ?>"<?php
                  echo $current !== '' ? ' aria-current="' . $current . '"' : '';
                ?>><?php echo $tab['label']; ?></a>
              <?php } ?>
            </span>
          <?php } ?>

          <!-- The three dots: a real button; no menu opens behind it. -->
          <button class="wk-page-tabs__more" type="button" aria-label="More">&#8942;</button>
        </nav>
    <?php
}

/**
 * wk_page_frame_close() - print the category line that closes the article and
 * shut the article column and the grid.
 *
 * Input : $categoryWord - "Category" on the help page, "Categories" on an entry.
 *         $links        - category chips, each an array of label and href.
 * Output: nothing.
 */
function wk_page_frame_close(string $categoryWord, array $links): void
{
    ?>

        <!-- Category line that closes the article, as on the reference. -->
        <div class="wk-catlinks">
          <a href="https://en.wiktionary.org/wiki/Special:Categories"
             target="_blank" rel="noopener noreferrer"><?php echo $categoryWord; ?></a>:
          <ul><?php
            // Chips are echoed back to back: a newline would render as a space.
            $chips = array();
            foreach ($links as $link) {
                $chips[] = '<li><a href="' . wk_escape($link['href'])
                         . '" target="_blank" rel="noopener noreferrer">'
                         . wk_escape($link['label']) . '</a></li>';
            }
            echo implode('', $chips);
          ?></ul>
        </div>

      </div>

    </div>
    <?php
}

/**
 * wk_contents_flat() - build the contents list for a page whose sections all
 * sit on one level, as the help page's do.
 *
 * Input : $items - one array per section: id and title.
 * Output: the finished ul.wk-toc-list markup, ready to pass to the frame.
 */
function wk_contents_flat(array $items): string
{
    $out = '<ul class="wk-toc-list">';

    foreach ($items as $item) {
        $out .= '<li><a href="#' . wk_escape($item['id']) . '">'
              . wk_escape($item['title']) . '</a></li>';
    }

    return $out . '</ul>';
}
