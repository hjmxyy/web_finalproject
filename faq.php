<?php
/**
 * =============================================================================
 * faq.php - the help / FAQ page
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 30 November 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * Input  : none.
 * Output : HTML through includes/header.php and includes/footer.php.
 * =============================================================================
 */

require_once __DIR__ . '/includes/helpers.php';

$pageTitle  = 'Help:FAQ';
$activePage = 'faq';
/* The FAQ is the one page with a contents sidebar, so it needs a wider column
   than the other pages; style.css keys the wider frame off this class. */
$bodyClass  = 'wk-page--faq';

/*
 * Every topic is one entry:
 *   id     - anchor used by the contents list and by the section element
 *   title  - the topic heading, worded as on the reference page
 *   items  - one entry per question: q (question), a (answer),
 *            links (optional "See also" links, label + href)
 * An external link is marked so it opens in a new tab and cannot reach back
 * into this window; links to our own pages stay in the same tab.
 */
$faq = [
    [
        'id'    => 'starting-out',
        'title' => 'Starting out',
        'items' => [
            [
                'q' => 'How do I add a new word?',
                'a' => 'On Wiktionary a new entry starts from the guide for creating a page: '
                     . 'search the headword first, so an existing entry is improved instead of '
                     . 'duplicated, then write the entry in the standard layout. This project '
                     . 'has no editing: its entries are read from an XML file.',
                'links' => [
                    ['label' => 'Help:Starting a new page', 'href' => 'https://en.wiktionary.org/wiki/Help:Starting_a_new_page', 'external' => true],
                ],
            ],
            [
                'q' => 'Where is the alphabetical listing?',
                'a' => 'The reference site builds its lists from the whole database: one page for '
                     . 'every page in the wiki, and category pages per language. Here the same '
                     . 'job is done by the All entries page, which is generated from the entries '
                     . 'that actually exist in data/items.xml.',
                'links' => [
                    ['label' => 'All entries on this site', 'href' => 'items.php'],
                ],
            ],
            [
                'q' => 'Is a short entry acceptable, or does it have to be complete?',
                'a' => 'A correct short entry is acceptable: Wiktionary grows by people adding a '
                     . 'definition they can support with real usage, and others add the rest later. '
                     . 'What is not acceptable is a guess, or a definition copied from another '
                     . 'dictionary.',
            ],
        ],
    ],
    [
        'id'    => 'pronunciation',
        'title' => 'Pronunciation',
        'items' => [
            [
                'q' => 'Is there a table showing which IPA symbol makes which sound?',
                'a' => 'Yes. Near the top of an entry there is a pronunciation line with the IPA in '
                     . 'slashes; each symbol links to the page that explains the sound it stands for, '
                     . 'and the pronunciation key lists every symbol with an example word.',
                'links' => [
                    ['label' => 'Wiktionary:Pronunciation key', 'href' => 'https://en.wiktionary.org/wiki/Wiktionary:Pronunciation_key', 'external' => true],
                ],
            ],
            [
                'q' => 'How do you type those symbols?',
                'a' => 'On the reference site the edit box has a character picker under the save '
                     . 'buttons; choosing "IPA and enPR" from its menu inserts the symbol at the '
                     . 'cursor, so no special keyboard is needed.',
            ],
        ],
    ],
    [
        'id'    => 'article-format',
        'title' => 'Article format',
        'items' => [
            [
                'q' => 'Is there a standard format for an entry?',
                'a' => 'Yes: language heading, part of speech, pronunciation, definitions, then the '
                     . 'related blocks (derived terms, translations, quotations). The layout guide '
                     . 'describes each block and the order they go in.',
                'links' => [
                    ['label' => 'Wiktionary:Entry layout', 'href' => 'https://en.wiktionary.org/wiki/Wiktionary:Entry_layout', 'external' => true],
                ],
            ],
            [
                'q' => 'Why are only some words in a definition linked?',
                'a' => 'Links are added where a reader is likely to want the other entry - unusual '
                     . 'or technical words, and the headwords of related terms. Linking every word '
                     . 'would turn a definition into a wall of blue, so common words stay plain.',
            ],
        ],
    ],
    [
        'id'    => 'real-words',
        'title' => 'Real words',
        'items' => [
            [
                'q' => 'That is not a real word, is it?',
                'a' => 'Wiktionary does not judge whether a word feels real. It applies written '
                     . 'criteria for inclusion: a word is kept when it can be shown to be in use, '
                     . 'for example in several independent published works over a period of time.',
                'links' => [
                    ['label' => 'Criteria for inclusion', 'href' => 'https://en.wiktionary.org/wiki/Wiktionary:Criteria_for_inclusion', 'external' => true],
                ],
            ],
        ],
    ],
    [
        'id'    => 'writing-definitions',
        'title' => 'Writing definitions',
        'items' => [
            [
                'q' => 'How should a definition be written?',
                'a' => 'Start from real examples of the word in use and distil a wording that is '
                     . 'true for all of them; a word with several distinct senses gets one numbered '
                     . 'definition per sense, and the examples can be quoted underneath.',
                'links' => [
                    ['label' => 'Help:Writing definitions', 'href' => 'https://en.wiktionary.org/wiki/Help:Writing_definitions', 'external' => true],
                ],
            ],
            [
                'q' => 'How should a definition not be written?',
                'a' => 'Not by copying another dictionary, and not by defining a word with itself '
                     . '(a circular definition such as "music: something musical"). Both fail the '
                     . 'reader who came to learn what the word means.',
            ],
            [
                'q' => 'Can I use what I find in other dictionaries?',
                'a' => 'Only as a starting point, and only within what copyright allows: a definition '
                     . 'must be written in your own words, with the source credited. Wording copied '
                     . 'verbatim is a copyright problem, not a style choice.',
            ],
        ],
    ],
    [
        'id'    => 'ordering-definitions',
        'title' => 'Limiting and/or ordering definitions',
        'items' => [
            [
                'q' => 'Should the definitions be ordered, so that a rare sense does not look as '
                     . 'common as it really is?',
                'a' => 'Ideally the oldest sense is listed first, but without historical data that '
                     . 'order is hard to establish, and senses that are closely related are kept next '
                     . 'to each other instead. Deciding which sense is "most common" would mean taking '
                     . 'a point of view, so the page points at references rather than ranking senses.',
            ],
            [
                'q' => 'Is there a version that keeps only the meanings a learner of English needs?',
                'a' => 'Not on the reference site: it keeps one entry per word with every sense. A '
                     . 'simplified dictionary for learners is a separate project built on the same idea, '
                     . 'not an entry cut down to its basic meanings.',
                'links' => [
                    ['label' => 'Simple English Wiktionary', 'href' => 'https://simple.wiktionary.org/wiki/Main_Page', 'external' => true],
                ],
            ],
        ],
    ],
    [
        'id'    => 'copyright',
        'title' => 'Copyright infringement',
        'items' => [
            [
                'q' => 'What counts as copyright infringement here?',
                'a' => 'Copying a definition, or a long passage, word for word from a dictionary or '
                     . 'glossary that does not allow it. Short quotations used as evidence of how a '
                     . 'word is used are a different thing, and are what the quotations sections are '
                     . 'for.',
            ],
            [
                'q' => 'What licence do the contributions fall under?',
                'a' => 'Text on the reference site is published under the Creative Commons '
                     . 'Attribution-ShareAlike licence, which allows reuse as long as the source is '
                     . 'credited and the result carries the same licence. The footer of this site '
                     . 'links to that licence, as the reference footer does.',
                'links' => [
                    ['label' => 'Creative Commons Attribution-ShareAlike 4.0', 'href' => 'https://creativecommons.org/licenses/by-sa/4.0/', 'external' => true],
                ],
            ],
        ],
    ],
    [
        'id'    => 'namespaces',
        'title' => 'Namespaces',
        'items' => [
            [
                'q' => 'What is a namespace?',
                'a' => 'The prefix in front of a page title. Main namespace pages are the dictionary '
                     . 'entries themselves; "Wiktionary:" holds project pages such as policies; '
                     . '"Help:" holds the help pages, this one included; "Special:" pages are '
                     . 'generated by the software rather than written.',
            ],
        ],
    ],
    [
        'id'    => 'your-language',
        'title' => 'Wiktionary in your language',
        'items' => [
            [
                'q' => 'How do I start a Wiktionary in my own language?',
                'a' => 'By requesting a new language edition on Meta, where the conditions for a new '
                     . 'wiki are listed. Words in your language do not have to wait for that: an '
                     . 'English entry can describe a word in any language, with the headword in its own '
                     . 'script and the definition in English.',
                'links' => [
                    ['label' => 'Requests for new languages', 'href' => 'https://meta.wikimedia.org/wiki/Requests_for_new_languages', 'external' => true],
                ],
            ],
        ],
    ],
    [
        'id'    => 'referencing',
        'title' => 'Referencing Wiktionaries from other Wikipedias',
        'items' => [
            [
                'q' => 'How does a Wikipedia article link to a dictionary entry?',
                'a' => 'With the interwiki prefix "wikt:" (or the longer "wiktionary:"), which points '
                     . 'at the Wiktionary of the same language as the Wikipedia. On Wiktionary itself '
                     . 'the same prefix means something else - a page in the project namespace - so it '
                     . 'is only used across projects.',
            ],
        ],
    ],
    [
        'id'    => 'templates',
        'title' => 'What is a template?',
        'items' => [
            [
                'q' => 'What is a template?',
                'a' => 'A block of text or markup stored on one page and reused on others by writing '
                     . 'its name in double braces, so a change to the template updates every page '
                     . 'that uses it. Headings, pronunciation lines and inflection tables are all '
                     . 'produced this way on the reference site.',
            ],
        ],
    ],
    [
        'id'    => 'examples',
        'title' => 'Examples',
        'items' => [
            [
                'q' => 'Should every definition carry an example?',
                'a' => 'An example helps, but a quotation helps more: a dated quotation from a '
                     . 'published work also shows that the sense is real, that it was in use at that '
                     . 'time, and that the word was not invented for the dictionary.',
                'links' => [
                    ['label' => 'Wiktionary:Quotations', 'href' => 'https://en.wiktionary.org/wiki/Wiktionary:Quotations', 'external' => true],
                ],
            ],
        ],
    ],
    [
        'id'    => 'log-in',
        'title' => 'Log in',
        'items' => [
            [
                'q' => 'Do I need an account?',
                'a' => 'To read the reference site, no: every entry is public. An account is needed '
                     . 'to edit under your own name. On this coursework site an account is only used '
                     . 'for the log-in demonstration, and reading the dictionary never requires one.',
            ],
            [
                'q' => 'What happens if I forget my password?',
                'a' => 'Nothing is lost, because nobody can read the password back - it is stored as '
                     . 'a hash. The reset page sends a six-digit code to the registered email '
                     . 'address, and that code lets you set a new password.',
                'links' => [
                    ['label' => 'Reset your password', 'href' => 'forgot-password.php'],
                    ['label' => 'Log in', 'href' => 'login.php'],
                ],
            ],
        ],
    ],
    [
        'id'    => 'wikifying',
        'title' => 'Wikifying',
        'items' => [
            [
                'q' => 'What does "wikifying" mean?',
                'a' => 'Bringing a page into the house style: adding the headings for each part of '
                     . 'speech, linking the headwords of related terms, laying definitions out as a '
                     . 'numbered list, and turning raw notes into the blocks the layout guide asks '
                     . 'for.',
            ],
        ],
    ],
    [
        'id'    => 'download',
        'title' => 'Downloading Wiktionary',
        'items' => [
            [
                'q' => 'Can I download the whole dictionary?',
                'a' => 'Yes - the Wikimedia download site publishes regular dumps of every project, '
                     . 'in formats meant for reuse and for offline readers, and they carry the same '
                     . 'licence as the site itself.',
                'links' => [
                    ['label' => 'dumps.wikimedia.org', 'href' => 'https://dumps.wikimedia.org/', 'external' => true],
                ],
            ],
        ],
    ],
    [
        'id'    => 'batch-upload',
        'title' => 'How do I batch upload?',
        'items' => [
            [
                'q' => 'Can I upload many entries at once instead of typing them one by one?',
                'a' => 'Yes, with a bot: a script reads a plain text file holding several entries and '
                     . 'saves them one after another, so a list of words with their part of speech and '
                     . 'translation becomes pages without retyping. This coursework site does the same '
                     . 'job from data/items.xml: one file holds every entry, and the pages render it.',
                'links' => [
                    ['label' => 'Using the Python Wikipediabot', 'href' => 'https://meta.wikimedia.org/wiki/Using_the_python_wikipediabot', 'external' => true],
                ],
            ],
        ],
    ],
    [
        'id'    => 'wikipedia-link',
        'title' => 'How do I link to Wikipedia?',
        'items' => [
            [
                'q' => 'How do I link from an entry to a Wikipedia article?',
                'a' => 'With an interwiki link: the prefix "w:" in front of the article title '
                     . 'points at the English Wikipedia instead of this wiki, and the part after the '
                     . 'pipe is the text the reader sees.',
            ],
        ],
    ],
    [
        'id'    => 'blocking',
        'title' => 'Why do you block new editors so readily?',
        'items' => [
            [
                'q' => 'Why do you block new editors so readily?',
                'a' => 'Because most vandalism comes from new or anonymous accounts, so a short '
                     . 'block is the cheapest way to stop it. Blocks are aimed at a specific '
                     . 'pattern of edits, are usually temporary, and are not a judgement on the '
                     . 'person; asking on the blocked user talk page is how a mistaken block is '
                     . 'reviewed.',
            ],
        ],
    ],
    [
        'id'    => 'prevented',
        'title' => 'How and why was I prevented from publishing my changes to a page?',
        'items' => [
            [
                'q' => 'My edit was refused - what happened?',
                'a' => 'An abuse filter stopped it: the software matches an edit against patterns '
                     . 'that usually mean vandalism and blocks the save before it happens. The text is '
                     . 'kept in a log that administrators can read, so a refusal is not a verdict, and '
                     . 'asking on the project page is how a wrong one is lifted.',
            ],
        ],
    ],
    [
        'id'    => 'adblock',
        'title' => 'Why can’t I see words like “ads”, “Facebook” or “Twitter” in some entries?',
        'items' => [
            [
                'q' => 'A word is missing from an entry I am reading. Is the page broken?',
                'a' => 'Probably not: some ad-blockers hide those words on any page, so a definition '
                     . 'seems to stop mid-sentence. Allowlisting the site, or turning the blocker off '
                     . 'for that page, brings the text back.',
            ],
        ],
    ],
];

require __DIR__ . '/includes/header.php';
?>

<!-- ================================ HELP:FAQ =========================== -->
<!-- Two columns on a wide screen: contents on the left, the article on the
     right, the same arrangement the reference help page uses. Below 992px the
     columns stack and the contents turn into a box above the text. -->
<div class="wk-faq">

  <aside class="wk-faq__toc-panel" aria-label="Contents">
    <!-- The reference folds the contents list away behind a "hide" button, so
         ours is a <details> that starts open; the label of the button is drawn
         by style.css, which swaps hide/show with the open state. -->
    <details class="wk-faq__toc-box" open>
      <summary class="wk-faq__toc-summary">
        <span class="wk-faq__toc-title">Contents</span>
      </summary>
      <p class="wk-faq__toc-group">Beginning</p>
      <ul class="wk-faq__toc">
        <?php foreach ($faq as $section) { ?>
          <li><a href="#<?php echo $section['id']; ?>"><?php echo wk_escape($section['title']); ?></a></li>
        <?php } ?>
      </ul>
    </details>
  </aside>

  <div class="wk-faq__body">

    <!-- Title row. The reference puts a language count at the right end of it;
         the link opens the same page on the live site, where the language list
         of the FAQ lives. -->
    <div class="wk-page-title-row">
      <h1 class="wk-page-title">Help:FAQ</h1>
      <a class="wk-page-languages"
         href="https://en.wiktionary.org/wiki/Help:FAQ"
         target="_blank" rel="noopener">31 languages</a>
    </div>

    <!-- Tab strip under the title, as on the reference page: the page tabs on
         the left, the view tabs on the right, the current one underlined.
         Discussion, View source and View history open the real page they
         describe; this clone has no wiki editing behind them. -->
    <nav class="wk-page-tabs" aria-label="Page tabs">
      <span class="wk-page-tabs__group">
        <a class="is-active" href="faq.php" aria-current="page">Help page</a>
        <a href="https://en.wiktionary.org/wiki/Help_talk:FAQ"
           target="_blank" rel="noopener noreferrer">Discussion</a>
      </span>
      <span class="wk-page-tabs__group">
        <a class="is-active" href="faq.php" aria-current="page">Read</a>
        <a href="https://en.wiktionary.org/w/index.php?title=Help:FAQ&amp;action=edit"
           target="_blank" rel="noopener noreferrer">View source</a>
        <a href="https://en.wiktionary.org/w/index.php?title=Help:FAQ&amp;action=history"
           target="_blank" rel="noopener noreferrer">View history</a>
      </span>

      <!-- The short "more" menu at the end of the tab strip; every entry opens
           the page it names on the live site. -->
      <details class="wk-page-tabs__more">
        <summary aria-label="More">&#8942;</summary>
        <ul>
          <li><a href="https://en.wiktionary.org/w/index.php?title=Help:FAQ&amp;action=info"
                 target="_blank" rel="noopener noreferrer">Page information</a></li>
          <li><a href="https://en.wiktionary.org/w/index.php?title=Special:WhatLinksHere/Help:FAQ"
                 target="_blank" rel="noopener noreferrer">What links here</a></li>
          <li><a href="https://en.wiktionary.org/w/index.php?title=Help:FAQ&amp;oldid=0"
                 target="_blank" rel="noopener noreferrer">Permanent link</a></li>
        </ul>
      </details>
    </nav>

    <!-- The reference page carries a small bordered "Shortcut" box at the top
         right of the article, so the same box (and the same shortcut) is
         repeated here. It floats, so the first answers wrap to its left; the
         media query in style.css turns it into a normal block on narrow
         screens. -->
    <aside class="wk-faq__shortcut">
      Shortcut:<br><strong>WT:FAQ</strong>
    </aside>

<?php foreach ($faq as $section) { ?>
  <!-- ==================== topic: <?php echo $section['title']; ?> ==================== -->
  <section id="<?php echo $section['id']; ?>">
    <h2 class="wk-faq__topic"><?php echo wk_escape($section['title']); ?></h2>

    <?php foreach ($section['items'] as $item) { ?>
      <p class="wk-faq__question">Q: <?php echo wk_escape($item['q']); ?></p>
      <p class="wk-faq__answer">A: <?php echo wk_escape($item['a']); ?></p>

      <?php if (!empty($item['links'])) { ?>
        <p class="wk-faq__answer">
          See also:
          <?php
          /* More than one answer links to two pages (the reset flow), so the
             labels are separated by a middot instead of running together. */
          $linkTotal = count($item['links']);
          foreach ($item['links'] as $n => $link) {
          ?>
            <?php if (!empty($link['external'])) { ?>
              <a href="<?php echo wk_escape($link['href']); ?>"
                 target="_blank" rel="noopener noreferrer"><?php echo wk_escape($link['label']); ?></a>
            <?php } else { ?>
              <a href="<?php echo wk_escape($link['href']); ?>"><?php echo wk_escape($link['label']); ?></a>
            <?php } ?>
            <?php if ($n < $linkTotal - 1) { ?> &middot; <?php } ?>
          <?php } ?>
        </p>
      <?php } ?>
    <?php } ?>
  </section>
  <!-- ==================== /topic: <?php echo $section['title']; ?> =================== -->
<?php } ?>

  </div>

  <!-- Appearance panel, the third column of the reference layout. The radio
       buttons are real controls: style.css reads the checked one with :has()
       and resizes the text or recolours the page, the same three settings the
       reference offers. -->
  <aside class="wk-appearance" aria-label="Appearance">
    <details class="wk-appearance__box" open>
      <summary class="wk-appearance__summary">
        <span class="wk-appearance__title">Appearance</span>
      </summary>

      <fieldset class="wk-appearance__group">
        <legend>Text</legend>
        <label>
          <input type="radio" name="wk-text" id="wk-text-small">
          Small
        </label>
        <label>
          <input type="radio" name="wk-text" id="wk-text-standard" checked>
          Standard
        </label>
        <label>
          <input type="radio" name="wk-text" id="wk-text-large">
          Large
        </label>
      </fieldset>

      <fieldset class="wk-appearance__group">
        <legend>Width</legend>
        <label>
          <input type="radio" name="wk-width" id="wk-width-standard" checked>
          Standard
        </label>
        <label>
          <input type="radio" name="wk-width" id="wk-width-wide">
          Wide
        </label>
      </fieldset>

      <fieldset class="wk-appearance__group">
        <legend>Color (beta)</legend>
        <label>
          <input type="radio" name="wk-color" id="wk-color-auto" checked>
          Automatic
        </label>
        <label>
          <input type="radio" name="wk-color" id="wk-color-light">
          Light
        </label>
        <label>
          <input type="radio" name="wk-color" id="wk-color-dark">
          Dark
        </label>
      </fieldset>
    </details>
  </aside>
</div>
<!-- ================================ /HELP:FAQ ========================== -->

<?php require __DIR__ . '/includes/footer.php'; ?>
