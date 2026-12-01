<?php
/**
 * =============================================================================
 * xml.php - the single place where the site reads its XML data files
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258),
 *                 Huang Kin Ming (25531056)
 * Date          : 1 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * The brief forbids MySQL, so the data/ folder holds XML files that stand in
 * for tables: data/faq.xml today, data/users.xml and data/items.xml as the
 * other pages are finished. Every page reads them through the two functions
 * below instead of touching SimpleXML itself, so the file layout is described
 * once and the pages never repeat parsing code.
 * =============================================================================
 */

/**
 * wk_xml_load() - open one data file and hand back its root node.
 *
 * Input : $fileName - the file inside data/, for example 'faq.xml'.
 * Output: SimpleXMLElement - the root element of that document.
 * Throws: RuntimeException when the file is missing or is not well formed, so
 *         a broken data file stops the page with a clear message instead of
 *         printing a half-empty article.
 *
 * LIBXML_NONET is passed on purpose: the parser may not open a network
 * connection for a DTD or an external entity, which keeps a hand-edited XML
 * file from pulling in anything from outside the project.
 */
function wk_xml_load(string $fileName): SimpleXMLElement
{
    $path = __DIR__ . '/../data/' . $fileName;

    if (!is_file($path)) {
        throw new RuntimeException('Missing data file: data/' . $fileName);
    }

    /* Errors are collected instead of echoed, so the page decides what to show. */
    libxml_use_internal_errors(true);
    $root = simplexml_load_file($path, 'SimpleXMLElement', LIBXML_NONET);
    libxml_clear_errors();

    if ($root === false) {
        throw new RuntimeException('Malformed data file: data/' . $fileName);
    }

    return $root;
}

/**
 * wk_faq_sections() - read every section of data/faq.xml in document order.
 *
 * Input : none (the file name is fixed; there is one FAQ page).
 * Output: array of sections, each of them
 *           'id'         => string  anchor and contents-box target,
 *           'title'      => string  plain heading text,
 *           'title_html' => string  optional, heading with live links inside it,
 *           'html'       => string  the question/answer markup of the section.
 *         The order of <section> nodes in the file is the order on the page and
 *         in the contents box, so the XML file is the only place that order is
 *         written down.
 *
 * Nodes used: /faq/section (@id), section/title, section/title_html,
 *             section/html.
 */
function wk_faq_sections(): array
{
    $sections = [];

    foreach (wk_xml_load('faq.xml')->section as $node) {
        $section = [
            'id'    => (string) $node['id'],
            'title' => (string) $node->title,
            'html'  => (string) $node->html,
        ];

        /* Only a few headings link words inside themselves; the rest have none. */
        if (isset($node->title_html)) {
            $section['title_html'] = (string) $node->title_html;
        }

        $sections[] = $section;
    }

    return $sections;
}
