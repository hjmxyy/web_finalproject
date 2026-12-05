<?php
/**
 * =============================================================================
 * entry.php - the body an entry page prints, shared by both entry pages
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 1 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * The Item page (items.php) and the Item Detail page (item_detail.php) print the
 * same article: contents box on the left, entry in the middle, the Appearance
 * rail on the right. Only the entry they read differs, so the markup lives here
 * once and both pages call it.
 * =============================================================================
 */

require_once __DIR__ . '/page-frame.php';

/**
 * wk_entry_article() - print one entry, contents box and all.
 *
 * Input : $entry   - one entry, as wk_item() or wk_item_detail() returns it.
 *         $selfUrl - this page's own address, for the Entry and Read tabs.
 * Output: nothing; the markup goes straight into the page's <main>.
 */
function wk_entry_article(array $entry, string $selfUrl): void
{
    /* Entries the reference marks with red tabs say so in their own data. */
    $tabsRed = !empty($entry['tabs_red']);

    /* Live-site edit links: the entry's own name, with spaces as underscores. */
    $entryPath = rawurlencode(str_replace(' ', '_', $entry['headword']));
    /* The contents box is built first and handed to the frame as markup: a
       level-4 section hangs under the level-3 section before it. */
    ob_start();
    ?>
          <ul class="wk-toc-list">
            <?php foreach ($entry['languages'] as $language) {
                  $branches = [];

                  foreach ($language['sections'] as $section) {
                      if ($section['level'] === 4 && $branches !== []) {
                          $branches[count($branches) - 1]['children'][] = $section;
                      } else {
                          $branches[] = ['section' => $section, 'children' => []];
                      }
                  } ?>
              <li>
                <a href="#<?php echo wk_escape($language['anchor']); ?>"><svg
                  class="wk-toc-caret" viewBox="0 0 8 8" width="8" height="8"
                  aria-hidden="true" focusable="false"><path d="M1 2.5 4 5.5 7 2.5"
                  fill="none" stroke="currentColor" stroke-width="1.5" /></svg><?php
                  echo wk_escape($language['name']);
                ?></a>
                <ul class="wk-toc-list">
                  <?php foreach ($branches as $branch) { ?>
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
            <?php } ?>
          </ul>
    <?php
    $contents = ob_get_clean();

    /* Page tabs left, view tabs right; edit and history open the live page. */
    wk_page_frame_open($entry['headword'], (int) $entry['language_count'], $contents, array(
        array(
            array('label' => 'Entry', 'href' => $selfUrl, 'current' => 'page'),
            array(
                'label' => 'Discussion',
                'href' => 'https://en.wiktionary.org/w/index.php?title=Talk:' . $entryPath . '&amp;action=edit&amp;redlink=1',
                'new' => $tabsRed,
            ),
            array(
                'label' => 'Citations',
                'href' => 'https://en.wiktionary.org/w/index.php?title=Citations:' . $entryPath . '&amp;action=edit&amp;redlink=1',
                'new' => $tabsRed,
            ),
        ),
        array(
            array('label' => 'Read', 'href' => $selfUrl, 'current' => 'true'),
            array('label' => 'Edit', 'href' => 'https://en.wiktionary.org/w/index.php?title=' . $entryPath . '&amp;action=edit'),
            array('label' => 'View history', 'href' => 'https://en.wiktionary.org/w/index.php?title=' . $entryPath . '&amp;action=history'),
        ),
    ));
    ?>

        <?php if ($entry['hatnote'] !== '') { ?>
          <!-- Hatnote: the line above the first heading, the pointer the Item
               page prints as "See also". -->
          <div class="wk-entry__hatnote"><?php echo $entry['hatnote']; ?></div>
        <?php } ?>

        <?php /* One block per language, in the order the data file lists them. */
              foreach ($entry['languages'] as $languageIndex => $language) { ?>

        <!-- ====================== language: <?php echo wk_escape($language['name']); ?> ====================== -->
        <section id="<?php echo wk_escape($language['anchor']); ?>">

          <div class="wk-entry__heading wk-entry__heading--language">
            <h2><?php echo wk_escape($language['name']); ?></h2>
            <span class="wk-entry__editsection">[<a
              href="https://en.wiktionary.org/w/index.php?title=<?php echo $entryPath; ?>&amp;action=edit&amp;section=<?php echo wk_escape($language['edit']); ?>"
              target="_blank" rel="noopener noreferrer">edit</a>]</span>
          </div>

          <?php if ($languageIndex === 0 && $entry['sisters'] !== []) { ?>
            <!-- Sister plates: the entry's word on the other projects. They
                 print once, above the first language, as on the reference. -->
            <div class="wk-entry__sisters">
              <?php foreach ($entry['sisters'] as $sister) { ?>
                <div class="wk-entry__sister wk-entry__sister--<?php echo wk_escape($sister['project']); ?><?php echo $sister['style'] === 'italic' ? ' is-italic' : ''; ?>">
                  <?php
                  // The Wikipedia plate uses the site's own wiki-logo.png,
                  // because wikipedia-logo.png is not in img/.
                  $sisterLogo = $sister['project'] === 'wikipedia'
                      ? 'wiki-logo.png'
                      : $sister['project'] . '-logo.png';
                  ?>
                  <span class="wk-entry__sister-icon"><img
                     src="img/<?php echo wk_escape($sisterLogo); ?>"
                     alt="" decoding="async"></span>
                  <div class="wk-entry__sister-body">
                    <p class="wk-entry__sister-text"><?php echo $sister['lead']; ?></p>
                    <p class="wk-entry__sister-label"><a
                       href="<?php echo wk_escape($sister['href']); ?>" target="_blank"
                       rel="noopener noreferrer"><b><?php echo wk_escape($sister['label']); ?></b></a></p>
                  </div>
                </div>
              <?php } ?>
            </div>
          <?php } ?>

          <?php foreach ($language['sections'] as $section) {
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
            <!-- ==================== /<?php echo wk_escape($section['title']); ?> ==================== -->
          <?php } ?>

        </section>
        <!-- ===================== /language: <?php echo wk_escape($language['name']); ?> ===================== -->
        <?php } ?>

        <?php wk_page_frame_close('Categories', $entry['categories']); ?>
    <?php
}
