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
 * The brief forbids MySQL, so data/ holds XML files instead of tables. Pages
 * call the two functions below rather than SimpleXML directly, so the file
 * layout is described once and no page repeats parsing code.
 * =============================================================================
 */

/**
 * wk_xml_load() - open one data file and hand back its root node.
 *
 * Input : $fileName - the file inside data/, for example 'faq.xml'.
 * Output: SimpleXMLElement - the root element of that document.
 * Throws: RuntimeException if the file is missing or not well formed.
 *
 * LIBXML_NONET stops the parser from fetching a DTD or an external entity
 * over the network.
 */
function wk_xml_load(string $fileName): SimpleXMLElement
{
    $path = __DIR__ . '/../data/' . $fileName;

    if (!is_file($path)) {
        throw new RuntimeException('Missing data file: data/' . $fileName);
    }

    /* Collected, not echoed: the page decides what to show. The previous
       setting is put back afterwards, so including this file cannot change how
       the rest of the page reports XML and HTML warnings. */
    $previous = libxml_use_internal_errors(true);
    $root = simplexml_load_file($path, 'SimpleXMLElement', LIBXML_NONET);
    libxml_clear_errors();
    libxml_use_internal_errors($previous);

    if ($root === false) {
        throw new RuntimeException('Malformed data file: data/' . $fileName);
    }

    return $root;
}

/**
 * wk_faq_sections() - read every section of data/faq.xml in document order.
 *
 * Input : none (one FAQ page, one file).
 * Output: array of ['id', 'title', 'html'] per section, plus 'title_html'
 *         when a heading carries links. Document order is page order and
 *         contents-box order, so the file is the only place it is written.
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

        /* Only a few headings carry links. */
        if (isset($node->title_html)) {
            $section['title_html'] = (string) $node->title_html;
        }

        $sections[] = $section;
    }

    return $sections;
}
