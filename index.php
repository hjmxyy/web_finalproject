<?php
/**
 * =============================================================================
 * index.php - the home page of the Wiktionary clone
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 5 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * What it does / why:
 *   Recreates the home page of our reference site
 *   https://en.wiktionary.org/wiki/Wiktionary:Main_Page block by block:
 *     1. page tabs + the lavender banner (title, entry count, browse list,
 *        search box and "Look up" button)
 *     2. introduction paragraphs on the left; Word of the Day, Foreign Word of
 *        the Day and "Behind the scenes" boxes on the right
 *     3. "Wiktionaries in other languages" box
 *     4. "Other Wikimedia projects" grid
 *     5. Category bar
 *
 *   Layout: the page is built with the Bootstrap 5 grid. The whole page is a
 *   `container`, the banner and the three right-hand boxes are Bootstrap
 *   `card`s, and the introduction / boxes pair is a `row` with two `col`
 *   columns. css/bootstrap-bridge.css is loaded last and only resets the few
 *   Bootstrap defaults (column padding, card radius) that would fight the
 *   reference look; all colours and borders still come from main.css.
 *
 *   Every visible element is text and layout only: there are no links or
 *   buttons to click. The search form is the single exception.
 *
 *   All changing text (entry count, word of the day, language list, sister
 *   projects) is read from data/*.xml with simplexml_load_file().
 *
 * Input  : none (this page only displays fixed demo data).
 * Output : prints the whole page; returns nothing.
 * =============================================================================
 */

declare(strict_types=1);

require __DIR__ . '/includes/appearance.php';
require __DIR__ . '/includes/links.php';

/* ---- Read the page data from XML --------------------------------------- */
$mainPage       = simplexml_load_file(__DIR__ . '/data/main-page.xml');
$languages      = simplexml_load_file(__DIR__ . '/data/languages.xml');
$sisterProjects = simplexml_load_file(__DIR__ . '/data/sister-projects.xml');

if ($mainPage === false || $languages === false || $sisterProjects === false) {
    http_response_code(500);
    exit('The data files in data/ are missing or not valid XML.');
}

$entryCount          = (string) $mainPage->banner->entryCount;
$languageCount       = (string) $mainPage->banner->languageCount;
$wordOfTheDay        = $mainPage->wordOfTheDay;
$foreignWordOfTheDay = $mainPage->foreignWordOfTheDay;

/* <languages><group title="..."><language code=".." lang="..">text</language></group></languages> */
$languageGroups = $languages->group;

/* <sisterProjects><project><name>..</name><desc>..</desc><icon>..</icon></project></sisterProjects> */
$sisterProjects = $sisterProjects->project;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wiktionary, the free dictionary</title>

    <link rel="stylesheet" href="css/bootstrap.min.css?v=20261202c">
    <link rel="stylesheet" href="css/style.css?v=20261205h">
    <link rel="stylesheet" href="css/main.css?v=20261205c">
    <link rel="stylesheet" href="css/bootstrap-bridge.css?v=20261205d">
    <link rel="stylesheet" href="css/navigation-bar.css">
  <!-- Shared Appearance settings, as on FAQ and item pages -->
  <script src="js/appearance.js?v=20261205d"></script>
</head>
<body class="wk-appearance-in-grid">
<!-- Connect Navagiation Bar php -->
<?php require __DIR__ . '/navigation-bar.php'; ?>

<!-- Main content and Appearance share one Bootstrap row -->
<div class="wk-page-layout wk-page-layout--home row g-0">
  <div class="col-12 col-lg-9">
<div class="container wk-shell">

    <!-- ================= Page tabs ================= -->
    <nav class="wk-tabs" aria-label="Page tabs">
        <div class="wk-tabs__side">
            <a class="wk-tabs__tab is-active" href="index.php" aria-current="page">Main Page</a>
            <?php echo wk_link('home-tab-discussion', 'wk-tabs__tab'); ?>
        </div>
        <div class="wk-tabs__side wk-tabs__side--right">
            <a class="wk-tabs__tab is-active" href="index.php" aria-current="page">Read</a>
            <?php echo wk_link('home-tab-source', 'wk-tabs__tab'); ?>
            <?php echo wk_link('home-tab-history', 'wk-tabs__tab'); ?>
            <span class="wk-tabs__kebab" aria-hidden="true">&#8942;</span>
        </div>
    </nav>

    <!-- ================= 1. Banner ================= -->
    <header class="card wk-banner">
        <div class="wk-banner__top">
            <div class="wk-banner__title">
                <h1>Wiktionary, the <span class="wk-banner__free">free</span> dictionary</h1>
                <p class="wk-banner__count">
                    <strong><?php echo htmlspecialchars($entryCount, ENT_QUOTES, 'UTF-8'); ?></strong>
                    entries with English definitions from over
                    <strong><?php echo htmlspecialchars($languageCount, ENT_QUOTES, 'UTF-8'); ?></strong>
                    languages
                </p>
            </div>

            <div class="wk-banner__browse">
                <p><strong>Browse:</strong> <?php echo wk_link('all-languages'); ?> &middot; <?php echo wk_link('list-of-topics'); ?> &middot; <?php echo wk_link('random-word'); ?> &middot; <?php echo wk_link('new-pages'); ?></p>
                <p><?php echo wk_link('appendices'); ?> &middot; <?php echo wk_link('thesaurus'); ?> &middot; <?php echo wk_link('rhymes'); ?> &middot; <?php echo wk_link('frequency-lists'); ?> &middot; <?php echo wk_link('phrase-books'); ?></p>
            </div>
        </div>

        <div class="wk-banner__search">
            <form class="wk-search" action="https://en.wiktionary.org/wiki/Special:Search" method="get" role="search">
                <label class="visually-hidden" for="site-search">Search Wiktionary</label>
                <input id="site-search" name="search" type="search">
                <button type="submit">Look up</button>
            </form>
        </div>
    </header>

    <!-- ================= 2. Introduction + right boxes ================= -->
    <div class="row wk-columns">

        <div class="col-lg-5 wk-intro">
            <p>
                <?php echo wk_link('welcome'); ?> to the English-language Wiktionary, a collaborative
                project to produce a free-content multilingual dictionary. It aims to describe all
                words of all languages using definitions and descriptions in English.
            </p>
            <p>
                Wiktionary has grown beyond a standard dictionary and now includes a
                <?php echo wk_link('thesaurus'); ?>, a <?php echo wk_link('rhyme-guide'); ?>,
                <?php echo wk_link('phrase-books'); ?>, language statistics, and extensive
                <?php echo wk_link('appendices'); ?>. We aim to include not only the definition of a
                word, but also enough information to really understand it. Thus
                <?php echo wk_link('etymologies'); ?>, pronunciations, sample quotations, synonyms,
                antonyms, and translations are included.
            </p>
            <p>
                Wiktionary is a <?php echo wk_link('wiki'); ?>, which means that you can edit it, and
                all the content is dual-licensed under both the
                <?php echo wk_link('cc-by-sa'); ?>
                and the <?php echo wk_link('gfdl'); ?>. Before you contribute,
                you may wish to read through some of our <?php echo wk_link('help-pages'); ?>, and bear
                in mind that we do things quite differently from other wikis. In particular, we have strict
                layout conventions and inclusion criteria. Learn how to start a page, how to
                <?php echo wk_link('edit-entries'); ?>, experiment in the
                <?php echo wk_link('sandbox'); ?> and visit our
                <?php echo wk_link('community-portal'); ?> to see how you can participate in the
                development of Wiktionary.
            </p>
        </div>

        <div class="col-lg-7 wk-side">

            <!-- Word of the day -->
            <section class="card wk-box wk-box--blue wk-wotd">
                <img class="wk-box__icon wk-wotd__icon" src="img/boxes/wotd.png" alt="" width="62" height="50">
                <h2 class="wk-box__title">Word of the day</h2>
                <p class="wk-box__sub">for <?php echo date('F j', strtotime((string) $wordOfTheDay['date'])); ?></p>

                <p class="wk-box__word">
                    <strong><?php echo htmlspecialchars((string) $wordOfTheDay->word, ENT_QUOTES, 'UTF-8'); ?></strong>
                    <i><?php echo htmlspecialchars((string) $wordOfTheDay->pos, ENT_QUOTES, 'UTF-8'); ?></i>
                    <i>(<?php echo htmlspecialchars((string) $wordOfTheDay->labels, ENT_QUOTES, 'UTF-8'); ?>)</i>
                </p>

                <ol class="wk-box__senses">
                    <?php foreach ($wordOfTheDay->sense as $sense) { ?>
                        <li><?php echo htmlspecialchars((string) $sense, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php } ?>
                </ol>

                <p class="wk-box__note">
                    <span class="wk-box__arrow" aria-hidden="true">&#10148;</span>
                    <?php echo htmlspecialchars((string) $wordOfTheDay->note, ENT_QUOTES, 'UTF-8'); ?>
                </p>

                <p class="wk-box__foot">
                    &larr; yesterday | About Word of the Day &middot; Nominate a word &middot;
                    Leave feedback | tomorrow &rarr;
                </p>
            </section>

            <!-- Foreign word of the day -->
            <section class="card wk-box wk-box--blue">
                <img class="wk-box__icon wk-foreign__icon" src="img/boxes/foreign.png" alt="" width="55" height="55">
                <h2 class="wk-box__title">Foreign word of the day
                    <span class="wk-box__in">in <?php echo htmlspecialchars((string) $foreignWordOfTheDay->language, ENT_QUOTES, 'UTF-8'); ?></span>
                </h2>

                <p class="wk-box__word">
                    <?php echo htmlspecialchars((string) $foreignWordOfTheDay->word, ENT_QUOTES, 'UTF-8'); ?>
                    &middot;
                    (<?php echo htmlspecialchars((string) $foreignWordOfTheDay->script, ENT_QUOTES, 'UTF-8'); ?>)
                    <i><?php echo htmlspecialchars((string) $foreignWordOfTheDay->pos, ENT_QUOTES, 'UTF-8'); ?></i>
                </p>

                <ol class="wk-box__senses">
                    <?php foreach ($foreignWordOfTheDay->sense as $sense) { ?>
                        <li><?php echo htmlspecialchars((string) $sense, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php } ?>
                </ol>

                <?php if ((string) $foreignWordOfTheDay->note !== '') { ?>
                <p class="wk-box__note">
                    <span class="wk-box__arrow" aria-hidden="true">&#10148;</span>
                    <?php echo htmlspecialchars((string) $foreignWordOfTheDay->note, ENT_QUOTES, 'UTF-8'); ?>
                </p>
                <?php } ?>

                <p class="wk-box__foot">
                    About Foreign Word of the Day &middot; Archive &middot; Nominate a word &middot;
                    Leave feedback
                </p>
            </section>

            <!-- Behind the scenes -->
            <section class="card wk-box wk-box--blue wk-behind">
                <img class="wk-box__icon wk-behind__icon" src="img/boxes/behind.png" alt="" width="57" height="47">
                <h2 class="wk-box__title">Behind the scenes</h2>

                <p class="wk-behind__row">
                    <?php echo wk_link('behind-community-portal'); ?><br>
                    A page containing everything you wanted to know about Wiktionary.
                </p>
                <p class="wk-behind__row">
                    <?php echo wk_link('discussion-rooms'); ?><br>
                    A collection of pages for the discussion of Wiktionary and the words it contains.
                </p>
                <p class="wk-behind__row">
                    <?php echo wk_link('the-headword'); ?><br>
                    The community's journal, published monthly. Current issue: issue 4, 1 December 2026.
                </p>

                <p class="wk-box__foot">Things to do &middot; Help &middot; Guidelines</p>
            </section>

        </div>
    </div>

    <!-- ================= 3. Wiktionaries in other languages ================= -->
    <section class="card wk-langs">
        <img class="wk-langs__icon" src="img/boxes/langs.png" alt="" width="64" height="57">
        <h2 class="wk-langs__title">Wiktionaries in other languages</h2>

        <p class="wk-langs__intro">
            This is the English-language Wiktionary, where words from all languages are defined
            in English. For example, see the entry for the French word
            <i lang="fr">dictionnaire</i>. To find a French definition of that word, visit the
            equivalent page in the French Wiktionary.
        </p>

        <?php foreach ($languageGroups as $group) { ?>
            <p class="wk-langs__group">
                <strong><?php echo htmlspecialchars((string) $group['title'], ENT_QUOTES, 'UTF-8'); ?>:</strong>
                <?php foreach ($group->language as $index => $language) { ?>
                    <?php if ($index > 0) { ?> &middot; <?php } ?><a class="wk-link"
                       href="https://<?php echo htmlspecialchars((string) $language['code'], ENT_QUOTES, 'UTF-8'); ?>.wiktionary.org/"
                       target="_blank" rel="noopener"
                       lang="<?php echo htmlspecialchars((string) $language['lang'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars((string) $language, ENT_QUOTES, 'UTF-8'); ?></a>
                <?php } ?>
            </p>
        <?php } ?>

        <p class="wk-langs__meta"><i><?php echo wk_link('meta-list'); ?></i> + <?php echo wk_link('all-wiktionaries'); ?></p>
    </section>

    <!-- ================= 4. Other Wikimedia projects ================= -->
    <section class="wk-sisters">
        <h2 class="wk-sisters__title">Other Wikimedia projects</h2>
        <p class="wk-sisters__intro">Wiktionary is written by volunteer editors and hosted by the
            <?php echo wk_link('wikimedia-foundation'); ?>, a non-profit organization that also hosts
            a range of other volunteer <?php echo wk_link('wikimedia-projects'); ?>:</p>

        <ul class="wk-sisters__grid">
            <?php foreach ($sisterProjects as $project) { ?>
                <li class="wk-sisters__item">
                    <img class="wk-sisters__icon"
                         src="img/sisters/<?php echo htmlspecialchars((string) $project->icon, ENT_QUOTES, 'UTF-8'); ?>"
                         alt="" width="44" height="44" loading="lazy">
                    <div class="wk-sisters__text">
                        <a class="wk-sisters__name wk-link"
                           href="<?php echo htmlspecialchars((string) $project->url, ENT_QUOTES, 'UTF-8'); ?>"
                           target="_blank" rel="noopener"><?php echo htmlspecialchars((string) $project->name, ENT_QUOTES, 'UTF-8'); ?></a>
                        <span class="wk-sisters__desc"><?php echo htmlspecialchars((string) $project->desc, ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                </li>
            <?php } ?>
        </ul>
    </section>

    <!-- ================= 5. Category bar ================= -->
    <p class="wk-catbox">Category: <?php echo wk_link('category-wiktionary'); ?></p>

    <p class="wk-langcount"><?php echo htmlspecialchars($languageCount, ENT_QUOTES, 'UTF-8'); ?> languages</p>

</div><!-- /.wk-shell -->
  </div>
  <div class="wk-appearance-rail col-12 col-xl-auto">
    <?php wk_appearance(); ?>
  </div>
</div><!-- /.wk-page-layout -->

<!-- Burger Mini Side Menu drop down -->
<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
<!-- Shared Footer PHP -->
<?php $authFooter = true; $livePageTitle = 'Special:CreateAccount'; require_once __DIR__ . '/includes/helpers.php'; require __DIR__ . '/includes/footer.php'; ?>

