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
 * call the functions below rather than SimpleXML directly, so the file layout
 * is described once and no page repeats parsing code.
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
    /* One page may ask for the same file twice (the FAQ reads its sections and
       its language count from faq.xml), so a parsed file is kept for the rest
       of the request instead of being read again. */
    static $parsed = [];

    if (isset($parsed[$fileName])) {
        return $parsed[$fileName];
    }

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

    $parsed[$fileName] = $root;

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

/**
 * wk_faq_language_count() - the number on the FAQ page's "N languages" button.
 *
 * Input : none.
 * Output: int, the value stored in data/faq.xml as /faq/language_count.
 *
 * The count is page content like the questions are, so it lives in the data
 * file rather than in faq.php.
 */
function wk_faq_language_count(): int
{
    return (int) wk_xml_load('faq.xml')->language_count;
}

/**
 * wk_item() - read one entry of data/items.xml, the Item page's words.
 *
 * Input : $id - the item's @id, for example 'music'.
 * Output: the entry array described under wk_item_find(), or null when no
 *         entry carries that id.
 */
function wk_item(string $id): ?array
{
    return wk_item_find('items.xml', $id);
}

/**
 * wk_item_detail() - read one entry of data/item_details.xml.
 *
 * Input : $id - the detail's @id, for example 'absolute_music'.
 * Output: the entry array described under wk_item_find(), or null when no
 *         entry carries that id.
 */
function wk_item_detail(string $id): ?array
{
    return wk_item_find('item_details.xml', $id);
}

/**
 * wk_item_find() - the lookup both readers above share.
 *
 * Input : $fileName - which file inside data/ to read,
 *         $id       - the @id to look for.
 * Output: array with 'id', 'headword', 'language', 'language_count',
 *         'sisters', 'sections' and 'categories', or null when no entry
 *         carries that id.
 *
 * The two files hold the same kind of entry - an item is the word, a detail is
 * a term built on it - so the shape of an entry is described once, here, and
 * only the file name differs.
 *
 * Sections keep the order of the file, which is also reading order and the
 * order of the contents box. Each one carries its heading level, because the
 * level decides whether the section prints as an h3 or as an h4.
 *
 * Nodes used: /items/item or /item_details/item (@id), item/headword,
 *             item/language, item/language_count, item/sisters/sister
 *             (@project, @lead, @href, @label), item/sections/section
 *             (@id, @level, @edit), section/title, section/html,
 *             item/categories/category.
 */
function wk_item_find(string $fileName, string $id): ?array
{
    foreach (wk_xml_load($fileName)->item as $node) {
        if ((string) $node['id'] !== $id) {
            continue;
        }

        $sections = [];

        foreach ($node->sections->section as $section) {
            $sections[] = [
                'id'     => (string) $section['id'],
                'title'  => (string) $section->title,
                'level'  => (int) $section['level'],
                'edit'   => (string) $section['edit'],
                'html'   => (string) $section->html,
            ];
        }

        $categories = [];

        foreach ($node->categories->category as $category) {
            $categories[] = [
                'label' => (string) $category,
                'href'  => (string) $category['href'],
            ];
        }

        /* Optional: the sister-project plates above the first section. An entry
           with none simply renders nothing there. */
        $sisters = [];

        if (isset($node->sisters)) {
            foreach ($node->sisters->sister as $sister) {
                $sisters[] = [
                    'project' => (string) $sister['project'],
                    'lead'    => (string) $sister['lead'],
                    'href'    => (string) $sister['href'],
                    'label'   => (string) $sister['label'],
                ];
            }
        }

        return [
            'id'             => (string) $node['id'],
            'headword'       => (string) $node->headword,
            'language'       => (string) $node->language,
            'language_count' => (int) $node->language_count,
            'sisters'        => $sisters,
            'sections'       => $sections,
            'categories'     => $categories,
        ];
    }

    /* No such entry: the page turns this into its "not found" message. */
    return null;
}
