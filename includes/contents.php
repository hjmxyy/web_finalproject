<?php
/**
 * Builds a page's "Contents" menu from its XML data file.
 *
 * Every <section> in the file contributes one menu item, and the item text is
 * the section's <title>. Adding a section to the XML therefore adds it to the
 * menu as well - the menu can no longer drift away from the page.
 *
 * Usage:
 *   require_once __DIR__ . '/includes/contents.php';
 *   wk_render_contents(wk_contents_items('contact-us.xml'), '#Beginning', 'Beginning');
 */

declare(strict_types=1);

/**
 * Load a data file from data/ and turn it into SimpleXML.
 *
 * @throws RuntimeException when the file is missing or not valid XML.
 */
function wk_contents_load(string $fileName): SimpleXMLElement
{
    $path = __DIR__ . '/../data/' . $fileName;

    if (!is_file($path)) {
        throw new RuntimeException('Missing data file: ' . $fileName);
    }

    $xml = simplexml_load_file($path, 'SimpleXMLElement', LIBXML_NONET);

    if ($xml === false) {
        throw new RuntimeException('Invalid XML in data file: ' . $fileName);
    }

    return $xml;
}

/**
 * Read the <section> list of a page data file.
 *
 * @return array<int, array{id: string, title: string}>
 */
function wk_contents_items(string $fileName): array
{
    $items = [];

    foreach (wk_contents_load($fileName)->section as $section) {
        $items[] = [
            'id'    => (string) $section['id'],
            'title' => (string) $section->title,
        ];
    }

    return $items;
}

/**
 * Print the menu: a "Beginning" line, then one link per item.
 *
 * The anchors are plain "#id" links, so every <h2 id="..."> on the page is a
 * valid target. "Beginning" points at the page title by default.
 *
 * @param array<int, array{id: string, title: string}> $items
 */
function wk_render_contents(
    array $items,
    string $topHref = '#top',
    string $topLabel = 'Beginning',
    string $topClass = 'wk-contents__top',
    string $listClass = 'wk-contents__list'
): void {
    echo '<p class="' . htmlspecialchars($topClass, ENT_QUOTES) . '"><a href="'
        . htmlspecialchars($topHref, ENT_QUOTES) . '">'
        . htmlspecialchars($topLabel, ENT_QUOTES) . "</a></p>\n";

    echo '<ul class="' . htmlspecialchars($listClass, ENT_QUOTES) . "\">\n";

    foreach ($items as $item) {
        echo '        <li><a href="#' . htmlspecialchars($item['id'], ENT_QUOTES) . '">'
            . htmlspecialchars($item['title'], ENT_QUOTES) . "</a></li>\n";
    }

    echo "      </ul>\n";
}
