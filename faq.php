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
 *   html   - the body of the topic: questions in paragraphs, answers in
 *            definition lists, exactly as the reference page sets them
 * The links inside that body point at the live Wiktionary pages and open in a
 * new tab, so a reader never loses this page.
 */
$faq = [
    [
        'id'    => 'starting-out',
        'title' => 'Starting out',
        'html'  => '<p class="wk-faq__question"><strong>Q:</strong> How do I add a new word? </p> <dl><dd><strong>A:</strong> You can find out at <a href="https://en.wiktionary.org/wiki/Help:Starting_a_new_page" target="_blank" rel="noopener noreferrer">Help:Starting a new page</a>.</dd></dl> <p class="wk-faq__question"><strong>Q:</strong> Where is the alphabetical listing? </p> <dl><dd><strong>A:</strong> Try using the search feature instead. <a href="https://en.wiktionary.org/wiki/Special:AllPages" target="_blank" rel="noopener noreferrer">Special:AllPages</a> lists all of the pages in Wiktionary, including the utility pages in the Wiktionary: namespace. <a href="https://en.wiktionary.org/wiki/Category:English_lemmas" target="_blank" rel="noopener noreferrer">Category:English lemmas</a> gives an alphabetic listing of English entries in Wiktionary, and pages in <a href="https://en.wiktionary.org/wiki/Category:Lemmas_by_language" target="_blank" rel="noopener noreferrer">Category:Lemmas by language</a> do the same for other languages.</dd></dl> <p class="wk-faq__question"><strong>Q:</strong> I’ve found a common word that is missing from Wiktionary, and thought of adding a basic entry. But it seems like you want fully grown entries or nothing! I’m not a lexicologist, just someone who feels they can contribute some simple dictionary definitions. I don’t know anything about etymology, translations either! In Wikipedia a lot of people are quite happy to come along and copy-edit, wikify etc. Does that apply here? </p> <dl><dd><strong>A:</strong> Yes! Wiktionary is far from complete, but the wiki philosophy is just as strong. If a word does not exist on Wiktionary, add it. If you know nothing about etymology that’s fine; your humblest contribution is still better than nothing. Someone else can add the etymology later. The minimum you need to include is the language of the word, its <a href="https://en.wiktionary.org/wiki/part_of_speech" target="_blank" rel="noopener noreferrer">part of speech</a>, and its meaning.</dd></dl> <dl><dd>However, if you are contributing a translation, it is important to know to which meaning of the word the translation applies.</dd></dl> <p class="wk-faq__question"><strong>Q:</strong> I’ve already done some work without signing up, but now I would like to create a username to have all my work shown as my own. How can I create a new username? </p> <dl><dd><strong>A:</strong> Just click on the <b>Create an account or log in</b> link on the top right of every Wiktionary page or <a href="https://en.wiktionary.org/wiki/Special:UserLogin" target="_blank" rel="noopener noreferrer">Special:Userlogin</a>.</dd></dl> <p class="wk-faq__question"><strong>Q:</strong> What are the characters in the logo? </p> <dl><dd><strong>A:</strong> Clockwise: <a href="https://en.wiktionary.org/wiki/%E3%82%B7" target="_blank" rel="noopener noreferrer">シ</a>, <a href="https://en.wiktionary.org/wiki/%E0%A4%B6" target="_blank" rel="noopener noreferrer">श</a>, <a href="https://en.wiktionary.org/wiki/%EB%A7%90" target="_blank" rel="noopener noreferrer">말</a>, <bdi><a href="https://en.wiktionary.org/wiki/%D8%B4" target="_blank" rel="noopener noreferrer">ش</a></bdi>, <bdi><a href="https://en.wiktionary.org/wiki/%D7%A9" target="_blank" rel="noopener noreferrer">ש</a></bdi>, <a href="https://en.wiktionary.org/wiki/%E7%BB%B4" target="_blank" rel="noopener noreferrer">维</a>, <a href="https://en.wiktionary.org/wiki/%D0%96" target="_blank" rel="noopener noreferrer">Ж</a>, <a href="https://en.wiktionary.org/wiki/%CE%BB" target="_blank" rel="noopener noreferrer">λ</a>, <a href="https://en.wiktionary.org/wiki/W" target="_blank" rel="noopener noreferrer">W</a>.</dd></dl> <p class="wk-faq__question"><strong>Q:</strong> Which words can have entries in Wiktionary? </p> <dl><dd><strong>A:</strong> This Wiktionary is intended to include "all words in all languages", with the definitions given in English. For which terms can be included, see <a href="https://en.wiktionary.org/wiki/Wiktionary:Criteria_for_inclusion" target="_blank" rel="noopener noreferrer">Wiktionary:Criteria for inclusion</a>.</dd></dl>',
    ],
    [
        'id'    => 'pronunciation',
        'title' => 'Pronunciation',
        'html'  => '<p class="wk-faq__question"><strong>Q:</strong> Is there a table indicating which IPA symbols make certain sounds? </p> <dl><dd><strong>A.</strong> Near the top of a page, there should be a pronunciation section, like so: <dl><dd><a href="https://en.wiktionary.org/wiki/Wiktionary:International_Phonetic_Alphabet" target="_blank" rel="noopener noreferrer">IPA</a><sup>(<a href="https://en.wiktionary.org/wiki/Appendix:English_pronunciation" target="_blank" rel="noopener noreferrer">key</a>)</sup>: /ˈwɪkʃənrɪ/, /ˈwɪkʃəˌnɛri/</dd></dl></dd> <dd>Just follow the links.</dd></dl> <p class="wk-faq__question"><strong>Q:</strong> How do we type those symbols? </p> <dl><dd><strong>A:</strong> When you are in the edit page you will see below the save buttons a box with many accented letters and a pull-down menu that reads “Latin/Roman”. Select “IPA and enPR” from the pull-down menu. (There isn’t an option for SAMPA as all SAMPA characters can be typed on an ordinary keyboard.) Position the text cursor where you want the symbol to be inserted, then click on the desired character.</dd></dl> <p class="wk-faq__question"><strong>Q:</strong> The IPA symbols are showing up as blocks in Internet Explorer, is there a way to fix this? </p> <dl><dd><strong>A.</strong> The easiest way for Windows/Internet Explorer users is to make sure the font “Arial Unicode MS” is installed on your computer. Then, in Internet Explorer go to Tools/Internet Options.../General tab. Select the “Fonts...” button at the bottom. Make sure the “Language script” displays “Latin based”, then set the “Web Page Font” to “Arial Unicode MS”. Click OK twice to exit.</dd></dl> <p class="wk-faq__question"><strong>Q:</strong> I’ve tried the above, and it still doesn’t work. Any other ideas? </p> <dl><dd><strong>A:</strong> Works fine when setting Skin to Classic, Nostalgica or MySkin on your Preferences side, but not with Skins Cologne Blue, MonoBook. Would be nice if somebody could fix this. Alternatively, try a different browser, such as Firefox, which displays these characters correctly.</dd></dl> <p class="wk-faq__question"><strong>Q:</strong> Are there any articles with sound pronunciation for the word? Is it possible for myself to record and submit a word pronunciation? </p> <dl><dd><strong>A:</strong> Yes; any article on <a href="https://en.wiktionary.org/wiki/Special:WhatLinksHere/Template:audio" target="_blank" rel="noopener noreferrer">this list</a> (of articles that reference Template:audio) has a pronunciation; you can make requests at <a href="https://en.wiktionary.org/wiki/Wiktionary:Pronunciation_file_requests" target="_blank" rel="noopener noreferrer">Wiktionary:Pronunciation file requests</a>. It\'s possible for anyone to record and submit pronunciations of words, but don\'t upload them here: they belong on Commons, so all the Wiktionaries can use them. For details see <a href="https://en.wiktionary.org/wiki/Help:Audio_pronunciations" target="_blank" rel="noopener noreferrer">Help:Audio pronunciations</a> and <a href="https://commons.wikimedia.org/wiki/Commons:Pronunciation_files_requests" target="_blank" rel="noopener noreferrer">c:Commons:Pronunciation files requests</a>.</dd></dl>',
    ],
    [
        'id'    => 'article-format',
        'title' => 'Article format',
        'html'  => '<p class="wk-faq__question"><strong>Q:</strong> How do we format articles? Is there a standard format we should use? </p> <dl><dd><strong>A:</strong> Guidelines for this can be seen at <a href="https://en.wiktionary.org/wiki/Wiktionary:Entry_layout" target="_blank" rel="noopener noreferrer">Wiktionary:Entry layout</a>. The concepts on that page have varying levels of acceptability, and continue to evolve as new techniques are developed to deal with a wide array of challenges relating to different languages.</dd></dl> <p class="wk-faq__question"><strong>Q:</strong> Some people link to other words as they type a definition. Since every English word would eventually be listed on the Wiktionary, maybe someone could add a code (which perhaps could be turned off) that made <a href="https://en.wiktionary.org/wiki/every" target="_blank" rel="noopener noreferrer">every</a> <a href="https://en.wiktionary.org/wiki/word" target="_blank" rel="noopener noreferrer">word</a> <a href="https://en.wiktionary.org/wiki/link" target="_blank" rel="noopener noreferrer">link</a> <a href="https://en.wiktionary.org/wiki/to" target="_blank" rel="noopener noreferrer">to</a> <a href="https://en.wiktionary.org/wiki/its" target="_blank" rel="noopener noreferrer">its</a> <a href="https://en.wiktionary.org/wiki/corresponding" target="_blank" rel="noopener noreferrer">corresponding</a> <a href="https://en.wiktionary.org/wiki/entry" target="_blank" rel="noopener noreferrer">entry</a>. </p> <dl><dd><strong>A:</strong> When an article is loaded the software checks each linking word to see if the article for the word exists, and it is marked in blue if it exists, red if it does not. It only takes a fraction of a second to check each word, but if more words are checked this time is cumulative. If <b>every</b> word is checked, it could cause serious slowdowns. This already happens in link-rich articles. How often does one really need a link to “<a href="https://en.wiktionary.org/wiki/the" target="_blank" rel="noopener noreferrer">the</a>”?</dd> <dd>Also, it’s often clearer to link a compound word, or the root of a word, depending on the meaning.</dd></dl>',
    ],
    [
        'id'    => 'real-words',
        'title' => 'Real words',
        'html'  => '<p class="wk-faq__question"><strong>Q:</strong> That’s not a real word, is it? </p> <dl><dd><strong>A:</strong> In general, Wiktionary does not concern itself with metaphysical abstractions like “realness”. Instead, we use a set of objective criteria for inclusion (<a href="https://en.wiktionary.org/wiki/Wiktionary:CFI" target="_blank" rel="noopener noreferrer">WT:CFI</a>), and a word may meet those requirements in a number of ways, such as through its use in multiple publications over an extended period of time.</dd></dl>',
    ],
    [
        'id'    => 'writing-definitions',
        'title' => 'Writing definitions',
        'html'  => '<p class="wk-faq__question"><strong>Q:</strong> How should we go about writing definitions? </p> <dl><dd><strong>A:</strong> In some respects writing a definition is an art. Begin by finding examples where the word is used, and distill a definition that would be accurate for <b>all</b> of the examples. It may very well be that a word can have more than one definition. You can then add the quotations as examples. See also <a href="https://en.wiktionary.org/wiki/Help:Writing_definitions" target="_blank" rel="noopener noreferrer">Help:Writing definitions</a> &amp; <a class="external" href="https://www.wikihow.com/Write-a-Dictionary-Definition" target="_blank" rel="noopener noreferrer">How to Write a Dictionary Definition</a>.</dd></dl> <p class="wk-faq__question"><strong>Q:</strong> How shouldn’t we go about writing definitions? </p> <dl><dd><strong>A:</strong> One should not simply copy without crediting the definitions from other dictionaries and glossaries.</dd></dl> <p class="wk-faq__question"><strong>Q:</strong> Can I use what I find in <a href="https://en.wiktionary.org/wiki/Wiktionary:Other_dictionaries_on_the_Web" target="_blank" rel="noopener noreferrer">other dictionaries</a> and glossaries? How? How much? </p> <dl><dd><strong>A:</strong> Yes and no! Wiktionary should represent the language as it is used in practice, and that is best done through evidence of usage. Not all dictionaries provide this kind of evidence and may only reflect usages current at the time that the dictionary was published. For example, the 1913 edition of <i>Webster’s Dictionary</i> is a popular freely available source, but it must be supplemented to show how some words have changed since 1913.</dd></dl> <dl><dd>There are <a href="https://en.wiktionary.org/wiki/Wiktionary:Copyrights" target="_blank" rel="noopener noreferrer">copyright issues</a> associated with more recent dictionaries. Also, specialized glossaries and other books may have the <b>only</b> accurate definition of a technical term, but they may be protected by copyright. <a href="https://en.wiktionary.org/wiki/fair_use" target="_blank" rel="noopener noreferrer">Fair use</a> (or fair dealing) is important here, and can apply as long as we don’t use too much from one source. Whenever we use a source in that way, it must be credited. The legal issues about this are very complex, and it is wise to find other ways of expressing yourself so that fair use will not need to be a factor.</dd></dl>',
    ],
    [
        'id'    => 'limiting-and-or-ordering-definitions',
        'title' => 'Limiting and/or ordering definitions',
        'html'  => '<p class="wk-faq__question"><strong>Q:</strong> To avoid bias, should we sometimes limit or order the definitions so as to avoid giving the impression that rare or difficult uses of a word are more common than they are? </p> <dl><dd><strong>A:</strong> Yes, in theory, the oldest uses of a word should be listed first, but in the absence of historical data this is difficult to do. Furthermore, definitions are sometimes related, and should be close to each other in such circumstances. Determining which usage is most common or popular requires expressing a Point of View, and should be avoided. Links to Wikipedia or references to the Oxford English Dictionary are better ways to ensure that the definitions are complete.</dd></dl> <p class="wk-faq__question"><strong>Q:</strong> Is there a subset of the Wiktionary that would include only meanings that are known to be necessary for learning English as a second language, or for learning common English idioms? </p> <dl><dd><strong>A:</strong> There is provision for this idea. If you have the time, you could consider participating in the separate project at <a href="https://simple.wiktionary.org/wiki/Main_Page" target="_blank" rel="noopener noreferrer">simple:Main Page</a> that aims to do just that! This kind of simplification is not a simple undertaking, and it has not attracted a lot of interest.</dd></dl>',
    ],
    [
        'id'    => 'copyright-infringement',
        'title' => 'Copyright infringement',
        'html'  => '<p class="wk-faq__question"><strong>Q:</strong> I saw some copyrighted material in a certain article, submitted by user XYZ. What should I do? </p> <dl><dd><strong>A:</strong> In a publication like ours it is never easy to determine when a copyright infringement has taken place. Fair use <i>(see below)</i> is not an infringement. If you suspect that an article contains copyrighted material, use the following steps: <ol><li>Don’t panic, and do your homework.</li> <li>On the talk page for the article show why you think it is a copyright violation. In particular show exactly where you think the text in question was originally published.</li> <li>As a matter of courtesy, if the material was placed by a registered user, politely let them know about this on their talk page.</li> <li>Add <code>{{<a href="https://en.wiktionary.org/wiki/Template:rfc#top" target="_blank" rel="noopener noreferrer">rfc</a>}}</code> to the article and make a note at <a href="https://en.wiktionary.org/wiki/Wiktionary:RFC" target="_blank" rel="noopener noreferrer">WT:RFC</a>. There is no need to immediately remove the suspected material.</li></ol></dd></dl> <p class="wk-faq__question"><strong>Q:</strong> What is copyright? </p> <dl><dd><strong>A:</strong> Copyright is a person’s exclusive economic right to use and exploit their own creative and artistic productions. Its duration depends primarily on the laws of the country in which that person lives. It may be accompanied by moral rights such as the right to be properly credited for one’s works. A work whose copyright has expired is said to be in the public domain.</dd></dl> <p class="wk-faq__question"><strong>Q:</strong> What is fair use? </p> <dl><dd><strong>A:</strong> In simple terms, “<a href="https://en.wiktionary.org/wiki/fair_use" target="_blank" rel="noopener noreferrer">fair use</a>” (also known as “fair dealing” or “fair practice”) is the allowable quotation of the copyrighted works of others. The concept is not relevant to works that are already in the public domain. Any such quotation <b>must</b> be properly credited. Whether any particular quotation constitutes fair use can often be a very difficult matter to resolve. In most cases, quoting a single definition or a brief illustrative passage from any author’s work will fall within the definition of fair use.</dd></dl>',
    ],
    [
        'id'    => 'namespaces',
        'title' => 'Namespaces',
        'html'  => '<p class="wk-faq__question"><strong>Q:</strong> Occasionally in a discussion I see a reference to a “namespace”. What is that? </p> <dl><dd><strong>A:</strong> A namespace is a group of pages designed to fulfill a special purpose. Namespaces are denoted by a prefix followed by a colon, as <a href="https://en.wiktionary.org/wiki/Talk:color" target="_blank" rel="noopener noreferrer">Talk:color</a>. The one exception to that is the “article” namespace, which contains the substantive articles for the Wiktionary; it has no prefix. See <a href="https://en.wiktionary.org/wiki/Help:Namespace" target="_blank" rel="noopener noreferrer">Help:Namespace</a> for more information. Articles in a namespace are also sorted and searched separately from those in other namespaces. Articles in different namespaces may have identical names after the prefix.</dd></dl> <p class="wk-faq__question"><strong>Q:</strong> Where can I see a list of active namespaces? </p> <dl><dd><strong>A:</strong> See <a href="https://en.wiktionary.org/wiki/Wiktionary:Namespace" target="_blank" rel="noopener noreferrer">Wiktionary:Namespace</a> or <a href="https://en.wiktionary.org/wiki/Special:AllPages" target="_blank" rel="noopener noreferrer">Special:AllPages</a>. Currently, they are “(articles)”, “Talk”, “User”, “User talk”, “Wiktionary”, “Wiktionary talk”, “Image”, “Image talk”, “MediaWiki”, “MediaWiki talk”, “Template”, “Template talk”, “Help”, “Help talk”, “Category”, “Category talk”, “Appendix”, “Appendix talk”, “Thesaurus”, “Thesaurus talk”, “Rhymes”, “Rhymes talk”, “Transwiki”, “Transwiki talk”, “Citations”, “Citations talk”, “Module”, “Module talk”.</dd></dl> <p class="wk-faq__question"><strong>Q:</strong> Is it possible to restrict a search to a given namespace? </p> <dl><dd><strong>A:</strong> Yes, <a href="https://en.wiktionary.org/wiki/Special:AllPages" target="_blank" rel="noopener noreferrer">Special:AllPages</a> allows you to search individual namespaces.</dd></dl>',
    ],
    [
        'id'    => 'wiktionary-in-your-language',
        'title' => 'Wiktionary in your language',
        'html'  => '<p class="wk-faq__question"><strong>Q:</strong> What should I do if I want to start a Wiktionary in my own language? </p> <dl><dd><strong>A:</strong> You should go to the <a href="https://meta.wikimedia.org/wiki/requests_for_new_languages" target="_blank" rel="noopener noreferrer">requests for new languages</a> page on Meta.</dd> <dd>Note that for words in your language, you can create its entry in English Wiktionary. English Wiktionary aims to have entries for all words in all languages. The entry title should be in the language\'s script and the definitions and explanations should be in English.</dd></dl>',
    ],
    [
        'id'    => 'referencing-wiktionaries-from-other-wikipedias',
        'title' => 'Referencing Wiktionaries from other Wikipedias',
        'html'  => '<p class="wk-faq__question"><strong>Q:</strong> Are [[wiktionary:dog]] and [[wiktionary:eo:Konduto]] suitable references from other Wikipedias to Wiktionaries? </p> <dl><dd><strong>A:</strong> From a Wikipedia, [[wiktionary:dog]] or the shorter [[wikt:dog]] should link to the Wiktionary in the same language.</dd></dl> <dl><dd>From Wiktionary, a link beginning with the word <i>Wiktionary</i> is treated as a link to the page in the <i>Wiktionary namespace</i> with the title [[wiktionary:dog]]. Upper or lower case of the first letter of the article title may give different results in this Wiktionary (see <a href="https://meta.wikimedia.org/wiki/Help:Page_name" target="_blank" rel="noopener noreferrer">here</a> for the status of this on other Wiktionaries). In the same way, here the link [[wikipedia:Dog]] will link to Wikipedia.</dd></dl>',
    ],
    [
        'id'    => 'what-is-a-template',
        'title' => 'What is a template?',
        'html'  => '<p class="wk-faq__question"><strong>Q:</strong> What is a Wiktionary template? </p> <dl><dd><strong>A:</strong> The word <b>template</b> in Wiktionary jargon means an entry in the Template: namespace which substitutes the content of the template whenever it is addressed in an article.</dd></dl> <p class="wk-faq__question"><strong>Q:</strong> How does it work? </p> <dl><dd><strong>A:</strong> Someone devises a template such as <a href="https://en.wiktionary.org/wiki/Template:wikipedia" target="_blank" rel="noopener noreferrer">Template:wikipedia</a>. Then, others use it by adding the text <code>{{<a href="https://en.wiktionary.org/wiki/Template:wikipedia#top" target="_blank" rel="noopener noreferrer">wikipedia</a>}}</code> into their articles. When anyone displays that article, the text from <a href="https://en.wiktionary.org/wiki/Template:wikipedia" target="_blank" rel="noopener noreferrer">Template:wikipedia</a> is <i>included in that page</i>. In this example the template produces a box that includes a link to the article with the same name in Wikipedia.</dd></dl> <p class="wk-faq__question"><strong>Q:</strong> Where can I find a list of these templates? </p> <dl><dd><strong>A:</strong> See <a href="https://en.wiktionary.org/wiki/Wiktionary:Templates" target="_blank" rel="noopener noreferrer">Wiktionary:Templates</a>.</dd></dl>',
    ],
    [
        'id'    => 'examples',
        'title' => 'Examples',
        'html'  => '<p class="wk-faq__question"><strong>Q:</strong> Should I add examples to each definition? </p> <dl><dd><strong>A:</strong> Examples are good, but <a href="https://en.wiktionary.org/wiki/Wiktionary:Quotations" target="_blank" rel="noopener noreferrer">quotations</a> are much better. A well-chosen quotation can do everything that an example can, and additionally show evidence <ul><li>of the age of a word,</li> <li>that the meaning given reflects actual use, and</li> <li>that the word isn’t just made up for Wiktionary.</li></ul></dd></dl>',
    ],
    [
        'id'    => 'log-in',
        'title' => 'Log in',
        'html'  => '<p class="wk-faq__question"><strong>Q:</strong> If I have an account with Wikipedia, do I still have to create a new account with Wiktionary? </p> <dl><dd><strong>A:</strong> No, because of the Single log-in, you can keep the same username throughout all Wikimedia projects. See <a href="https://meta.wikimedia.org/wiki/Help:Unified_login" target="_blank" rel="noopener noreferrer">meta:Help:Unified login</a></dd></dl>',
    ],
    [
        'id'    => 'wikifying',
        'title' => 'Wikifying',
        'html'  => '<p class="wk-faq__question"><strong>Q:</strong> What is wikifying/wikification? </p> <dl><dd><strong>A:</strong> Putting two square brackets before and after a term will auto-generate a hypertext markup language link to that word’s page, here on Wiktionary. Thus, entering [[link]] will give <a href="https://en.wiktionary.org/wiki/link" target="_blank" rel="noopener noreferrer">link</a>.</dd></dl> <p class="wk-faq__question"><strong>Q:</strong> <a href="https://en.wiktionary.org/wiki/why" target="_blank" rel="noopener noreferrer">Why</a> <a href="https://en.wiktionary.org/wiki/don%27t" target="_blank" rel="noopener noreferrer">don’t</a> <a href="https://en.wiktionary.org/wiki/we" target="_blank" rel="noopener noreferrer">we</a> <a href="https://en.wiktionary.org/wiki/wikify" target="_blank" rel="noopener noreferrer">wikify</a> <a href="https://en.wiktionary.org/wiki/every" target="_blank" rel="noopener noreferrer">every</a> <a href="https://en.wiktionary.org/wiki/word" target="_blank" rel="noopener noreferrer">word</a>? <a href="https://en.wiktionary.org/wiki/that" target="_blank" rel="noopener noreferrer">That</a> <a href="https://en.wiktionary.org/wiki/would" target="_blank" rel="noopener noreferrer">would</a> <a href="https://en.wiktionary.org/wiki/be" target="_blank" rel="noopener noreferrer">be</a> <a href="https://en.wiktionary.org/wiki/so" target="_blank" rel="noopener noreferrer">so</a> <a href="https://en.wiktionary.org/wiki/cool" target="_blank" rel="noopener noreferrer">cool</a>! </p> <dl><dd><strong>A:</strong> We don’t for several reasons: <ul><li>Logical continuity. The wikilinks are meant to help clarify aspects of a meaning; it’s good to have the important words stand out.</li> <li>Server performance. The computers must check every word that’s linked like that. It’s no big deal on a short article, but it really slows down the downloading of longer articles.</li> <li>If you really, really want something like this, you should add Wiktionary to the list of search engines in your browser. This way you will be able to select a word, right-click it and look it up on Wiktionary. Also, this will work on any website—not just Wiktionary!</li></ul></dd></dl> <p class="wk-faq__question"><strong>Q:</strong> Fine then. <a class="new" href="https://en.wiktionary.org/w/index.php?title=Hey,_look&action=edit&redlink=1" target="_blank" rel="noopener noreferrer">Hey, look</a>—a red link! Should I dewikify it? </p> <dl><dd><strong>A:</strong> Maybe, but usually, <b>no!</b> Red links let you know where there is work yet to be done. They also help new users understand that they can help out here too.</dd></dl> <p class="wk-faq__question"><strong>Q:</strong> Any other guidelines on what to wikify? </p> <dl><dd><strong>A:</strong> The following are but a few. <ul><li>On the inflection line, (the line following the part-of-speech header) you should wikify <b>all</b> component words of idioms and phrases.</li> <li>You should wikify all translated words.</li> <li>You should wikify the expansion of abbreviations. Usually the main article should go with the short form’s <i>expansion entry</i>, not the abbreviation itself.</li> <li>All foreign language words in the etymology section should be wikified.</li> <li>All foreign languages in the etymology section should be wikified.</li> <li>All inflections of a word should be wikified (plurals, comparatives, superlatives, third person, participles and past tenses.)</li> <li>None of the words in example sentences or quotations should be wikified. The headword of the entry should be bolded, within example sentences and quotations.</li></ul></dd></dl>',
    ],
    [
        'id'    => 'downloading-wiktionary',
        'title' => 'Downloading Wiktionary',
        'html'  => '<p class="wk-faq__question"><strong>Q:</strong> Is it possible to download Wiktionary? </p> <dl><dd><strong>A:</strong> Yes. <a class="external" href="https://dumps.wikimedia.org/enwiktionary/" target="_blank" rel="noopener noreferrer">https://dumps.wikimedia.org/enwiktionary/</a> should have the latest copy of the main namespace. The cleanest navigation page is <a class="external" href="https://dumps.wikimedia.org/" target="_blank" rel="noopener noreferrer">https://dumps.wikimedia.org/</a>. Just download a *-articles.xml.bz2 file and some software to read it (<a href="https://meta.wikimedia.org/wiki/Data_dumps#Wikipedia_Dump_Reader" target="_blank" rel="noopener noreferrer">for *nix</a>, <a href="https://meta.wikimedia.org/wiki/Data_dumps/Other_tools#BzReader_(Windows_offline_reader)" target="_blank" rel="noopener noreferrer">for Windows</a>).</dd></dl> <p class="wk-faq__question"><strong>Q:</strong> The XML dumps are very hard to use. Is the data available in a more structured and machine readable format? </p> <dl><dd><strong>A:</strong> Yes, you can use the JSON dumps created by the <a class="external" href="https://github.com/tatuylonen/wiktextract" target="_blank" rel="noopener noreferrer">Wiktextract</a> project, downloadable from <a class="external" href="https://kaikki.org/dictionary/rawdata.html" target="_blank" rel="noopener noreferrer">here</a>. These are much easier to process if you are an end user.</dd></dl> <p class="wk-faq__question"><strong>Q:</strong> Can I use data from Wiktionary in my program? </p> <dl><dd><strong>A:</strong> As long as you meet the conditions of the <a href="https://en.wikipedia.org/wiki/GFDL" target="_blank" rel="noopener noreferrer">GNU Free Documentation License</a> or <a href="https://en.wiktionary.org/wiki/Wiktionary:Text_of_Creative_Commons_Attribution-ShareAlike_4.0_International_License" target="_blank" rel="noopener noreferrer">Creative Commons Attribution/Share-Alike License</a>, certainly.</dd></dl>',
    ],
    [
        'id'    => 'how-do-i-batch-upload',
        'title' => 'How do I batch upload?',
        'html'  => '<p class="wk-faq__question"><strong>Q:</strong> Hi, I have a bunch of words in <i>language</i> that I can upload, already containing the word, grammatical tags and basic English translation. However, how would I do a batch upload, since I don’t have the kind of time to enter each one separately? </p> <dl><dd><strong>A:</strong> The robot code in question is from the <a href="https://meta.wikimedia.org/wiki/Using_the_python_wikipediabot" target="_blank" rel="noopener noreferrer">Using the Python Wikipediabot</a>’s pagefromfile.py.</dd></dl> <dl><dd>Example: dict.txt</dd></dl> <pre><span class="gs">\'\'\'Mangaung\'\'\'</span>
<span class="p">{{</span><span class="nt">-start-</span><span class="p">}}</span>
<span class="gu">==Sotho==</span>

<span class="gu">===Proper noun===</span>
<span class="p">{{</span><span class="nt">head</span><span class="p">|</span>st<span class="p">|</span>proper noun<span class="p">}}</span>

<span class="k">#</span> <span class="p">[[</span><span class="nt">Bloemfontein</span><span class="p">]]</span>
<span class="p">{{</span><span class="nt">-stop-</span><span class="p">}}</span>
<span class="gs">\'\'\'kgòtsò\'\'\'</span>
<span class="p">{{</span><span class="nt">-start-</span><span class="p">}}</span>
<span class="gu">==Sotho==</span>

<span class="gu">===Noun===</span>
<span class="p">{{</span><span class="nt">head</span><span class="p">|</span>st<span class="p">|</span>noun<span class="p">}}</span>

<span class="k">#</span> <span class="p">[[</span><span class="nt">peace</span><span class="p">]]</span>
<span class="p">{{</span><span class="nt">-stop-</span><span class="p">}}</span>
</pre> <dl><dd>Remember to learn the Wiktionary format of entries before starting. It will correctly run “throttled” by default. Start with ten entries. When you get ten to load correctly, try running one hundred <i>then stop</i> and check the results; make sure you haven’t been blocked for flooding and none of your entries have been edited already. If any have been edited, you don’t have the format correct and need to fix the problem before testing again.</dd></dl> <dl><dd>Request bot status in the <a href="https://en.wiktionary.org/wiki/Wiktionary:BP" target="_blank" rel="noopener noreferrer">Beer parlour</a> if you get complaints. If entries are not marked minor by default, go to <a href="https://en.wiktionary.org/wiki/Special:Preferences" target="_blank" rel="noopener noreferrer">Special:Preferences</a>, [Editing] and check off “Mark all edits minor by default”.</dd></dl> <p class="wk-faq__question"><strong>Q:</strong> What if someone keeps posting messages on my talk page, saying I’m uploading them wrong? </p> <dl><dd><strong>A:</strong> Stop what you are doing. Ask for help on <a href="https://en.wiktionary.org/wiki/Wiktionary:ID" target="_blank" rel="noopener noreferrer">Wiktionary’s information desk</a>.</dd></dl>',
    ],
    [
        'id'    => 'how-do-i-link-to-wikipedia',
        'title' => 'How do I link to Wikipedia?',
        'html'  => '<aside class="wk-faq__ipbox"><span class="wk-faq__ipbox-logo"><img src="img/wiki-logo.png" width="44" height="40" alt="Wikipedia logo"></span><div class="wk-faq__ipbox-text">English <a href="https://en.wiktionary.org/wiki/Wikipedia" target="_blank" rel="noopener noreferrer">Wikipedia</a> has an article on:<div class="wk-faq__ipbox-article"><b><a href="https://en.wikipedia.org/wiki/Wikipedia:How_to_edit_a_page#Links_and_URLs" target="_blank" rel="noopener noreferrer">Wikipedia:How to edit a page § Links and URLs</a></b></div></div></aside> <p>In general, we should have terms defined locally here. But in a definition, if you need to refer to the corresponding Wikipedia entry there are three common methods: </p> <ul><li>When referencing Wikipedia <i>outside</i> of a definition, you can simply use the inter-project prefix <code>w:</code>, e.g. <code>[[w:WP:FAQ|]]</code> = <a href="https://en.wikipedia.org/wiki/WP:FAQ" target="_blank" rel="noopener noreferrer">WP:FAQ</a>, or the template <code>{{<a href="https://en.wiktionary.org/wiki/Template:w#top" target="_blank" rel="noopener noreferrer">w</a>|WP:FAQ}}</code>. Other useful interproject links to know are <code>s:</code> for linking to <a href="https://en.wikisource.org/wiki/" target="_blank" rel="noopener noreferrer">Wikisource</a> documents used for quotations, and of course you may use <code>wikt:</code> to link to Wiktionary from other sister projects. Note that interproject links do not work in redirects.</li> <li>When Wikipedia has one or more articles about a word or phrase, you can add <code>{{<a href="https://en.wiktionary.org/wiki/Template:wikipedia_inline#top" target="_blank" rel="noopener noreferrer">pedia</a>}}</code> in a “Further reading” section at the end of the entry, just before the categories:</li></ul> <pre><span class="gu">===Further reading===</span>
<span class="k">*</span> <span class="p">{{</span><span class="nt">pedia</span><span class="p">}}</span>
</pre> <dl><dd>This produces: <dl><dd><ul><li><a href="https://en.wikipedia.org/wiki/Help:FAQ" target="_blank" rel="noopener noreferrer"><img class="wk-inline-icon" src="img/wiki-logo.png" width="15" height="14" alt="Wikipedia"></a> <b><a href="https://en.wikipedia.org/wiki/Help:FAQ" target="_blank" rel="noopener noreferrer">Help:FAQ</a></b> on Wikipedia.</li></ul></dd></dl></dd> <dd>See <a href="https://en.wiktionary.org/wiki/Template_talk:pedia" target="_blank" rel="noopener noreferrer">Template talk:pedia</a> for more information.</dd></dl> <ul><li>You can also add the template <code>{{<a href="https://en.wiktionary.org/wiki/Template:wikipedia#top" target="_blank" rel="noopener noreferrer">wikipedia</a>}}</code> at the top of the language section, which adds a “fancy” sister project link box.</li></ul>',
    ],
    [
        'id'    => 'why-do-you-block-new-editors-so-readily',
        'title' => 'Why do you block new editors so readily?',
        'html'  => '<p>As said at the top of <a href="https://en.wiktionary.org/wiki/Help:Interacting_with_other_users" target="_blank" rel="noopener noreferrer">Help:Interacting with other users</a>, “Actions that appear destructive are either a result of someone not caring, not understanding, or not concentrating. Those who don’t care should be blocked lest they cause damage, those who don’t understand should be educated, and accidental damage should be undone.” Allowing someone who doesn’t care about Wiktionary to edit it is a waste of everyone’s time, as is giving warnings to people who will not take them on board. </p>',
    ],
    [
        'id'    => 'how-and-why-was-i-prevented-from-publishing-my-changes-to-a-page',
        'title' => 'How and why was I prevented from publishing my changes to a page?',
        'html'  => '<p>Wiktionary uses <a href="https://www.mediawiki.org/wiki/Extension:AbuseFilter" target="_blank" rel="noopener noreferrer">abuse filters</a> (<a href="https://en.wiktionary.org/wiki/Special:AbuseFilter" target="_blank" rel="noopener noreferrer">Special:AbuseFilter</a>) to automatically identify certain edits as being probably vandalism, and prevent them from being made. Any text you try to add is saved in a log (<a href="https://en.wiktionary.org/wiki/Special:AbuseLog" target="_blank" rel="noopener noreferrer">Special:AbuseLog</a>) which administrators can access, so if you believe your edit was not vandalism, you can request at the <a href="https://en.wiktionary.org/wiki/Wiktionary:Information_desk" target="_blank" rel="noopener noreferrer">Wiktionary:Information desk</a> that an administrator look into it. </p>',
    ],
    [
        'id'    => 'why-cant-i-see-words-like-ads-facebook-or-twitter-in-some-entries',
        'title' => 'Why can’t I see words like “ads”, “Facebook” or “Twitter” in some entries?',
        'title_html' => 'Why can’t I see words like “<a href="https://en.wiktionary.org/wiki/ads" target="_blank" rel="noopener noreferrer">ads</a>”, “<a href="https://en.wiktionary.org/wiki/Facebook" target="_blank" rel="noopener noreferrer">Facebook</a>” or “<a href="https://en.wiktionary.org/wiki/Twitter" target="_blank" rel="noopener noreferrer">Twitter</a>” in some entries?',
        'html'  => '<p>Some ad-blockers censor these words. For instance, with an ad-blocker turned on, you may not be able to see the word “twitter” in the first definition for the word <i class="wk-hani"><a href="https://en.wiktionary.org/wiki/%E5%91%A2%E5%96%83#Chinese" target="_blank" rel="noopener noreferrer">呢喃</a></i> (nínán)—the first definition will end with the word “to”. Or, you may not be able to see the content of the entry “<a href="https://en.wiktionary.org/wiki/ads" target="_blank" rel="noopener noreferrer">ads</a>” or “<a href="https://en.wiktionary.org/wiki/advert" target="_blank" rel="noopener noreferrer">advert</a>”. In most cases allowlisting “wiktionary.org” or temporarily disabling any ad-blockers you use will fix this but following an issue in April 2019, Wiktionary was allowlisted on a system used by major ad-blockers.<sup><a id="cite_ref-1" href="#cite_note-1">[1]</a></sup> If the issue persists, make a post in the <a href="https://en.wiktionary.org/wiki/Wiktionary:Grease_pit" target="_blank" rel="noopener noreferrer">Wiktionary:Grease pit</a>. </p> <ol> <li id="cite_note-1"><a href="#cite_ref-1"> ^ </a> <a href="https://meta.wikimedia.org/wiki/Tech/20190404-Adblock-issue" target="_blank" rel="noopener noreferrer">meta:Tech/20190404-Adblock-issue</a> </li> </ol>',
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
      <?php /* On the reference the group label is itself a link back to the top
               of the page, and it is set in bold. */ ?>
      <p class="wk-faq__toc-group"><a href="#top">Beginning</a></p>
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
      <?php /* The reference puts a translation icon and a caret on this link;
               the icon is drawn as an inline glyph so no extra file is needed. */
      ?>
      <!-- The language count is a button, not a link: the clone has no language
           picker behind it, so pressing it opens nothing and goes nowhere. -->
      <button class="wk-page-languages" type="button"><span class="wk-page-languages__icon" aria-hidden="true"><svg viewBox="0 0 20 20" width="20" height="20" focusable="false"><path fill="currentColor" d="m17.835 19-1.248-3h-4.174l-1.248 3.001H9l4.577-11.005h1.846L20 19zm-4.59-5h2.51L14.5 10.982zM7.618 3H12v2H9.991a8.5 8.5 0 0 1-1.423 4.02q-.24.358-.528.707.634.367 1.379.711l.908.42-.839 1.816-.907-.42a18 18 0 0 1-2.026-1.09c-1.255.979-2.912 1.8-5.076 2.31l-.973.228-.458-1.946.973-.23c1.631-.383 2.885-.954 3.85-1.608C3.29 8.527 2.317 6.884 2.065 5H0V3h5.382l-.724-1.447 1.79-.895L7.617 3ZM4.094 5c.243 1.282.974 2.489 2.29 3.586A6.54 6.54 0 0 0 7.98 5z"/></svg></span>31 languages <span class="wk-page-languages__chevron" aria-hidden="true"></span></button>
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

      <!-- The three dots that close the tab strip. A real button, so it takes
           focus and shows its hover state, but this clone has no page
           information, backlink or permanent-link screen behind it: pressing it
           opens no menu and goes nowhere. -->
      <button class="wk-page-tabs__more" type="button" aria-label="More">&#8942;</button>
    </nav>

    <!-- The reference page carries a small bordered "Shortcut" box at the top
         right of the article, so the same box (and the same shortcut) is
         repeated here. It floats, so the first answers wrap to its left; the
         media query in style.css turns it into a normal block on narrow
         screens. -->
    <!-- Shortcut box: the label links to the shortcut help page, the code sits
         in its own small frame, exactly as the reference prints it. -->
    <aside class="wk-faq__shortcut">
      <a href="https://en.wiktionary.org/wiki/Wiktionary:Shortcut"
         target="_blank" rel="noopener">Shortcut</a>:<br>
      <code><a href="https://en.wiktionary.org/wiki/Wiktionary:FAQ"
         target="_blank" rel="noopener">WT:FAQ</a></code>
    </aside>

<?php foreach ($faq as $section) { ?>
  <!-- ==================== topic: <?php echo $section['title']; ?> ==================== -->
  <section id="<?php echo $section['id']; ?>">
    <h2 class="wk-faq__topic">
      <?php /* A few section titles carry links on the reference page; those
               sections ship a ready-made title_html, the rest are plain. */
            echo isset($section['title_html'])
                 ? $section['title_html']
                 : wk_escape($section['title']); ?>
    </h2>

    <?php /* The body is the reference page's own text, cleaned when it was
             copied: questions are tagged so they can be styled, answers keep
             their definition-list indent and their inline links. */ ?>
    <?php echo $section['html']; ?>
  </section>
  <!-- ==================== /topic: <?php echo $section['title']; ?> =================== -->
<?php } ?>

    <!-- Category line. The reference closes the article with a grey box naming
         the category the page belongs to; ours links to the same category on
         the live site. -->
    <div class="wk-catlinks">
      <a href="https://en.wiktionary.org/wiki/Special:Categories"
         target="_blank" rel="noopener noreferrer">Category</a>:
      <ul>
        <li><a href="https://en.wiktionary.org/wiki/Category:Help"
               target="_blank" rel="noopener noreferrer">Help</a></li>
      </ul>
    </div>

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
          <input type="radio" name="wk-color" id="wk-color-auto">
          Automatic
        </label>
        <label>
          <input type="radio" name="wk-color" id="wk-color-light" checked>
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
