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
 * same article: contents box on the left, entry on the right. Only the entry
 * they read differs, so the markup lives here once and both pages call it.
 * =============================================================================
 */

/**
 * wk_entry_article() - print one entry, contents box and all.
 *
 * Input : $entry   - one item, as wk_item() returns it.
 *         $selfUrl - this page's own address, for the Entry and Read tabs.
 * Output: nothing; the markup goes straight into the page's <main>.
 */
function wk_entry_article(array $entry, string $selfUrl): void
{
    /* Entries the reference marks with red tabs say so in their own data. */
    $tabsRed = !empty($entry['tabs_red']);

    /* Live-site edit links: the entry's own name, with spaces as underscores. */
    $entryPath = rawurlencode(str_replace(' ', '_', $entry['headword']));
    ?>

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
            <?php foreach ($entry['languages'] as $language) {
                  /* A level-4 section hangs under the level-3 section before it. */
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
            <a class="is-active" href="<?php echo $selfUrl; ?>"
               aria-current="page">Entry</a>
            <!-- class="new" only where the term has no talk or citation page, so
                 the two tabs print red on a detail entry and blue on an item. -->
            <a<?php echo $tabsRed ? ' class="new"' : ''; ?> target="_blank" rel="noopener noreferrer"
               href="https://en.wiktionary.org/w/index.php?title=Talk:<?php echo $entryPath; ?>&amp;action=edit&amp;redlink=1">Discussion</a>
            <a<?php echo $tabsRed ? ' class="new"' : ''; ?> target="_blank" rel="noopener noreferrer"
               href="https://en.wiktionary.org/w/index.php?title=Citations:<?php echo $entryPath; ?>&amp;action=edit&amp;redlink=1">Citations</a>
          </span>
          <span class="wk-page-tabs__group">
            <a class="is-active" href="<?php echo $selfUrl; ?>"
               aria-current="true">Read</a>
            <a href="https://en.wiktionary.org/w/index.php?title=<?php echo $entryPath; ?>&amp;action=edit"
               target="_blank" rel="noopener noreferrer">Edit</a>
            <a href="https://en.wiktionary.org/w/index.php?title=<?php echo $entryPath; ?>&amp;action=history"
               target="_blank" rel="noopener noreferrer">View history</a>
          </span>

          <button class="wk-page-tabs__more" type="button" aria-label="More">&#8942;</button>
        </nav>

        <?php if ($entry['hatnote'] !== '') { ?>
          <!-- The line above the first heading: a pointer to the appendix entry. -->
          <div class="wk-entry__hatnote"><?php echo $entry['hatnote']; ?></div>
          <!-- /Hatnote -->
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
            <!-- Sister plates: the entry's word on the other projects. -->
            <div class="wk-entry__sisters">
              <?php foreach ($entry['sisters'] as $sister) { ?>
                <div class="wk-entry__sister wk-entry__sister--<?php echo wk_escape($sister['project']); ?><?php echo $sister['style'] === 'italic' ? ' is-italic' : ''; ?>">
                  <?php
                  // Wikipedia's globe already ships with the site under its own name.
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
            <!-- /Sister plates -->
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
            <!-- =================== /<?php echo wk_escape($section['title']); ?> =================== -->
          <?php } ?>

        </section>
        <!-- ===================== /language: <?php echo wk_escape($language['name']); ?> ===================== -->
        <?php } ?>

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
    <?php
}
