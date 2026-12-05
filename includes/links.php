<?php
/**
 * links.php - the blue wiki links, loaded from data/links.xml.
 *
 * File     : includes/links.php
 * Project  : Final Project Part II - Wiktionary (Home page + Contact page)
 * Group    : 4 - SHI Hau Yan (25532012), Hui Ka Tung (25553258),
 *            Huang Kin Ming (25531056)
 * Date     : 5 December 2026
 *
 * What it does
 * ------------
 * data/links.xml is the "table" of links: one <link> element per link, with an
 * id, a url and the visible label as the element text. This file turns those
 * rows into HTML anchors, so the page markup only ever says
 * wk_link('thesaurus') and never repeats a URL.
 *
 *   wk_links()             - id => ['label' => ..., 'url' => ...], loaded once
 *   wk_link_url('id')      - the address, or '' when the id is unknown
 *   wk_link('id')          - a ready <a> element, or the escaped label when the
 *                            id is unknown (the page then shows plain text
 *                            instead of a broken link)
 *
 * Why the links open in a new tab
 * -------------------------------
 * The two pages are a replica of en.wiktionary.org. A visitor who clicks a
 * blue link expects the real Wiktionary article; because this site is a
 * two-page copy, opening it in the same tab would leave the assignment behind.
 * rel="noopener" stops the opened page from touching this window.
 *
 * Input  : data/links.xml
 * Output : HTML strings; no output of its own.
 */

/**
 * The link table, keyed by id.
 *
 * Parsed once per request and cached in a static variable; a second call does
 * not touch the disk again. A missing or malformed file yields an empty array
 * so the pages still render (wk_link() then falls back to plain text).
 *
 * @return array<string, array{label: string, url: string}>
 */
function wk_links(): array
{
    static $links = null;

    if ($links !== null) {
        return $links;
    }

    $links = [];
    $file  = dirname(__DIR__) . '/data/links.xml';

    if (!is_readable($file)) {
        return $links;
    }

    /* LIBXML_NONET keeps the parser from following external entities. */
    $xml = simplexml_load_file($file, 'SimpleXMLElement', LIBXML_NONET);

    if ($xml === false) {
        return $links;
    }

    foreach ($xml->link as $link) {
        $id = trim((string) $link['id']);

        if ($id === '') {
            continue;
        }

        $links[$id] = [
            'label' => trim((string) $link),
            'url'   => trim((string) $link['url']),
        ];
    }

    return $links;
}

/**
 * The address stored for one link id, or '' when the id is unknown.
 *
 * @param string $id The key used in data/links.xml
 */
function wk_link_url(string $id): string
{
    $links = wk_links();

    return isset($links[$id]) ? $links[$id]['url'] : '';
}

/**
 * One blue link, rendered from data/links.xml.
 *
 * The label and the address are both escaped here, so the caller never has to.
 * Unknown ids are printed as their own text (and left inside a comment) rather
 * than producing a link to nowhere.
 *
 * @param string $id    The key used in data/links.xml
 * @param string $class Extra class names, e.g. 'wk-sisters__name'
 */
function wk_link(string $id, string $class = 'wk-link'): string
{
    $links = wk_links();

    if (!isset($links[$id])) {
        return '<!-- unknown link id: ' . htmlspecialchars($id, ENT_QUOTES, 'UTF-8') . ' -->'
            . htmlspecialchars($id, ENT_QUOTES, 'UTF-8');
    }

    $label = htmlspecialchars($links[$id]['label'], ENT_QUOTES, 'UTF-8');
    $url   = htmlspecialchars($links[$id]['url'], ENT_QUOTES, 'UTF-8');

    /* A mailto: address is handed to the mail program, not opened in a tab. */
    $target = stripos($links[$id]['url'], 'mailto:') === 0
        ? ''
        : ' target="_blank" rel="noopener"';

    return '<a class="' . htmlspecialchars(trim($class), ENT_QUOTES, 'UTF-8') . '"'
        . ' href="' . $url . '"' . $target . '>' . $label . '</a>';
}
