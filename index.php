<?php
/**
 * =============================================================================
 * index.php - the main page, built from the three home-page XML files
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 4 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * Layout follows the Bootstrap grid from the notes (p16):
 *   .container > .row > .col-*; the banner is split 7/5, the two text boxes sit
 *   side by side on large screens, and the sister grid is row-cols-lg-3.
 * Data comes from data/main-page.xml, data/languages.xml and
 * data/sister-projects.xml with simplexml_load_file() (notes p90).
 *
 * 中文备注：
 *   本页是维基词典首页，内容全部来自 XML，不写死在 HTML 里：
 *     - data/main-page.xml      → 横幅上的条目数、每日一词、外语每日一词
 *     - data/languages.xml      → 下方“其他语言维基词典”列表
 *     - data/sister-projects.xml→ 姊妹项目图标与链接
 *   修改首页文字只需改对应 XML，刷新即可；所有输出都经过 wk_escape() 转义。
 * =============================================================================
 */

declare(strict_types=1);

$wkBare     = true;
$pageTitle  = 'Wiktionary - the free dictionary';
$activePage = 'home';

require __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/xml.php';

$main       = wk_xml_load('main-page.xml');
$languages  = wk_xml_load('languages.xml');
$sisters    = wk_xml_load('sister-projects.xml');
$items      = wk_xml_load('items.xml');

$wotd       = $main->wordOfTheDay;
$foreign    = $main->foreignWordOfTheDay;
$banner     = $main->banner;
?>
<section class="wk-home">
  <div class="wk-tabs" role="navigation" aria-label="Page tabs">
    <div class="wk-tabs__left">
      <a class="wk-tabs__link is-active" href="index.php">Main Page</a>
      <a class="wk-tabs__link" href="faq.php">Discussion</a>
    </div>
    <div class="wk-tabs__right">
      <a class="wk-tabs__link is-active" href="index.php">Read</a>
      <a class="wk-tabs__link" href="https://en.wiktionary.org/w/index.php?title=Wiktionary:Main_Page&amp;action=edit">View source</a>
      <a class="wk-tabs__link" href="https://en.wiktionary.org/w/index.php?title=Wiktionary:Main_Page&amp;action=history">View history</a>
    </div>
  </div>
  <!-- 中文备注：横幅区。标题、条目数、搜索框在左，Browse 链接在右。 -->
  <div class="row g-0 wk-banner">
    <div class="col-12 col-lg-7 wk-banner__main">
      <h1 class="wk-banner__title">
        Wiktionary, the <span class="wk-banner__free">free</span> dictionary
      </h1>
      <p class="wk-banner__count">
        <strong><?php echo wk_escape((string) $banner->entryCount); ?></strong> entries with English definitions
        from over <strong><?php echo wk_escape((string) $banner->languageCount); ?></strong> languages
      </p>
      <form class="wk-banner__search" action="items.php" method="get" role="search">
        <label class="visually-hidden" for="banner-q">Search Wiktionary</label>
        <input class="form-control" id="banner-q" type="search" name="q" aria-label="Search Wiktionary">
        <button class="btn btn-outline-dark" type="submit">Look up</button>
      </form>
    </div>
    <div class="col-12 col-lg-4 wk-banner__browse">
      <p class="mb-2">
        <strong>Browse:</strong>
        <a href="https://en.wiktionary.org/wiki/Wiktionary:All_languages">All languages</a> ·
        <a href="https://en.wiktionary.org/wiki/Wiktionary:List_of_topics">List of topics</a> ·
        <a href="https://en.wiktionary.org/wiki/Special:Random">Random word</a> ·
        <a href="https://en.wiktionary.org/wiki/Special:NewPages">New pages</a>
      </p>
      <p class="mb-0">
        <a href="https://en.wiktionary.org/wiki/Appendix:Contents">Appendices</a> ·
        <a href="https://en.wiktionary.org/wiki/Wiktionary:Thesaurus">Thesaurus</a> ·
        <a href="https://en.wiktionary.org/wiki/Wiktionary:Rhymes">Rhymes</a> ·
        <a href="https://en.wiktionary.org/wiki/Wiktionary:Frequency_lists">Frequency lists</a> ·
        <a href="https://en.wiktionary.org/wiki/Appendix:Phrasebooks">Phrasebooks</a>
      </p>
    </div>
  </div>

  <div class="row g-4 wk-home__body">
    <div class="col-12 col-lg-6 wk-home__welcome">
      <p>
        Welcome to the English-language Wiktionary, a collaborative project to produce a free-content
        multilingual dictionary. It aims to describe all words of all languages using definitions and
        descriptions in English.
      </p>
      <p>
        Wiktionary has grown beyond a standard dictionary and now includes a thesaurus, a rhyme guide,
        phrase books, language statistics, and extensive appendices. We aim to include not only the
        definition of a word, but also enough information to really understand it. Thus etymologies,
        pronunciations, sample quotations, synonyms, antonyms, and translations are included.
      </p>
      <p>
        Wiktionary is a wiki, which means that you can edit it, and all the content is dual-licensed under
        both the Creative Commons Attribution-ShareAlike 4.0 International License and the GNU Free
        Documentation License. Before you contribute, you may wish to read through some of our help pages,
        and bear in mind that we do things quite differently from other wikis.
      </p>
    </div>

    <div class="col-12 col-lg-6">
      <!-- 中文备注：每日一词。数据取自 main-page.xml 的 wordOfTheDay 节点。 -->
      <article class="card wk-box wk-box--wotd mb-4">
        <img class="wk-box__icon" src="img/boxes/wotd.png" alt="">
        <div class="card-body">
          <div class="wk-box__head">
            <h2 class="wk-box__title">Word of the day</h2>
            <p class="wk-box__tools">
              <a href="https://en.wiktionary.org/w/index.php?title=Wiktionary:Word_of_the_day/December_3&amp;action=edit">edit</a> ·
              <a href="https://en.wiktionary.org/w/index.php?title=Wiktionary:Word_of_the_day/December_3&amp;action=purge">refresh</a> ·
              <a href="https://en.wiktionary.org/wiki/Wiktionary:Word_of_the_day/December_3">view</a>
            </p>
          </div>
          <p class="wk-box__date">for <?php echo wk_escape(date('F j', strtotime((string) $wotd['date']))); ?></p>
          <p class="wk-box__entry mb-2">
            <a class="wk-word-link" href="items.php?q=<?php echo rawurlencode((string) $wotd->word); ?>"><strong><?php echo wk_escape((string) $wotd->word); ?></strong></a>
            <em><?php echo wk_escape((string) $wotd->pos); ?></em>
            <span class="wk-box__labels">(<?php echo wk_escape((string) $wotd->labels); ?>)</span>
          </p>
          <ol class="wk-box__senses mb-2">
            <li><?php echo wk_escape((string) $wotd->sense); ?></li>
          </ol>
          <p class="wk-box__note mb-3">
            <span class="wk-box__note-icon" aria-hidden="true">▸</span>
            <?php echo wk_escape((string) $wotd->note); ?>
          </p>
          <p class="wk-box__links mb-0">
            <a href="https://en.wiktionary.org/wiki/Wiktionary:Word_of_the_day/November_29">← yesterday</a> |
            <a href="https://en.wiktionary.org/wiki/Wiktionary:Word_of_the_day">About Word of the Day</a> ·
            <a href="https://en.wiktionary.org/wiki/Wiktionary:Word_of_the_day/Nominations">Nominate a word</a> ·
            <a href="https://en.wiktionary.org/wiki/Wiktionary_talk:Word_of_the_day">Leave feedback</a> |
            <a href="https://en.wiktionary.org/wiki/Wiktionary:Word_of_the_day/December_1">tomorrow →</a>
          </p>
        </div>
      </article>

      <!-- 中文备注：外语每日一词。数据取自 main-page.xml 的 foreignWordOfTheDay 节点。 -->
      <article class="card wk-box wk-box--foreign">
        <img class="wk-box__icon" src="img/boxes/foreign.png" alt="">
        <div class="card-body">
          <h2 class="wk-box__title">
            Foreign word of the day <span class="wk-box__lang">in <?php echo wk_escape((string) $foreign->language); ?></span>
          </h2>
          <p class="wk-box__entry mb-2">
            <strong><?php echo wk_escape((string) $foreign->word); ?></strong>
            <span class="wk-box__script">(<?php echo wk_escape((string) $foreign->script); ?>)</span>
            <em><?php echo wk_escape((string) $foreign->pos); ?></em>
          </p>
          <ol class="wk-box__senses mb-3">
            <?php foreach ($foreign->sense as $sense): ?>
              <li><?php echo wk_escape((string) $sense); ?></li>
            <?php endforeach; ?>
          </ol>
          <p class="wk-box__links mb-0">
            <a href="https://en.wiktionary.org/wiki/Appendix:Foreign_word_of_the_day">About Foreign Word of the Day</a> ·
            <a href="https://en.wiktionary.org/wiki/Appendix:Foreign_word_of_the_day/Archive">Archive</a> ·
            <a href="https://en.wiktionary.org/wiki/Appendix:Foreign_word_of_the_day/Nominations">Nominate a word</a> ·
            <a href="https://en.wiktionary.org/wiki/Appendix_talk:Foreign_word_of_the_day">Leave feedback</a>
          </p>
        </div>
      </article>
    </div>
  </div>

  <!-- 中文备注：幕后 / 社区入口。 -->
  <div class="row g-4 wk-home__behind">
    <div class="col-12 col-lg-6 offset-lg-6">
      <article class="card wk-box wk-box--behind">
        <img class="wk-box__icon" src="img/boxes/behind.png" alt="">
        <div class="card-body">
          <h2 class="wk-box__title">Behind the scenes</h2>
          <p class="mb-1"><strong>Community portal</strong></p>
          <p>A page containing everything you wanted to know about Wiktionary.</p>
          <p class="mb-1"><strong>Discussion rooms</strong></p>
          <p>A collection of pages for the discussion of Wiktionary and the words it contains.</p>
          <p class="mb-1"><strong>The Headword</strong></p>
          <p>The community's journal, published monthly. Current issue: issue 4, 1 December 2026.</p>
          <p class="wk-box__links mb-0">
            <a href="https://en.wiktionary.org/wiki/Wiktionary:Things_to_do">Things to do</a> ·
            <a href="https://en.wiktionary.org/wiki/Help:Contents">Help</a> ·
            <a href="https://en.wiktionary.org/wiki/Wiktionary:Guidelines_on_formatting">Guidelines</a>
          </p>
        </div>
      </article>
    </div>
  </div>



  <!-- 中文备注：其他语言维基词典，逐条读取 languages.xml 的 group/language。 -->
  <div class="card wk-langs mt-4">
    <img class="wk-box__icon" src="img/boxes/langs.png" alt="">
    <div class="card-body">
      <h2 class="wk-section-title">Wiktionaries in other languages</h2>
      <p>
        This is the English-language Wiktionary, where words from all languages are defined in English.
        For example, see the entry for the French word <em>dictionnaire</em>.
      </p>
      <?php foreach ($languages->group as $group): ?>
        <div class="wk-langs__group">
          <p class="wk-langs__title"><strong><?php echo wk_escape((string) $group['title']); ?></strong></p>
          <p class="wk-langs__list">
            <?php $first = true; ?>
            <?php foreach ($group->language as $language): ?>
              <?php if (!$first): ?> · <?php endif; ?>
              <a href="https://<?php echo wk_escape((string) $language['code']); ?>.wiktionary.org/wiki/"
                 lang="<?php echo wk_escape((string) $language['lang']); ?>"
                 hreflang="<?php echo wk_escape((string) $language['code']); ?>"><?php echo wk_escape((string) $language); ?></a>
              <?php $first = false; ?>
            <?php endforeach; ?>
          </p>
        </div>
      <?php endforeach; ?>
      <p class="text-end mb-0"><a href="https://meta.wikimedia.org/wiki/List_of_Wiktionaries">Meta list + All Wiktionaries</a></p>
    </div>
  </div>

  <!-- 中文备注：姊妹项目，逐条读取 sister-projects.xml 的 project。 -->
  <section class="wk-sisters-section mt-5">
    <h2 class="wk-section-title">Other Wikimedia projects</h2>
    <p>
      Wiktionary is written by volunteer editors and hosted by the
      <a href="https://wikimediafoundation.org/">Wikimedia Foundation</a>, a non-profit organization
      that also hosts a range of other volunteer <a href="https://www.wikimedia.org/">projects</a>:
    </p>
    <ul class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 list-unstyled wk-sisters">
      <?php foreach ($sisters->project as $project): ?>
        <li class="col">
          <a class="wk-sisters__item" href="<?php echo wk_escape((string) $project->url); ?>">
            <img src="img/<?php echo wk_escape((string) $project->icon); ?>"
                 alt="" width="40" height="40" loading="lazy">
            <span>
              <strong><?php echo wk_escape((string) $project->name); ?></strong>
              <span class="wk-sisters__desc"><?php echo wk_escape((string) $project->desc); ?></span>
            </span>
          </a>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>

  <!-- 中文备注：分类栏，链接到维基词典分类页。 -->
  <div class="wk-catbox mt-4">
    <span class="wk-catbox__label">Category:</span>
    <a href="items.php">Wiktionary</a>
  </div>
</section>

<?php require __DIR__ . '/includes/appearance-panel.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
