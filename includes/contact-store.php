<?php
/**
 * =============================================================================
 * contact-store.php - store one message from the contact form
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258),
 *                 Huang Kin Ming (25531056)
 * Date          : 5 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * What it does / why:
 *   The contact form on contact.php has to keep its messages somewhere, and
 *   Part II stores data in XML instead of MySQL. This file is the only place
 *   that touches data/contact-messages.xml, so the page stays free of file
 *   handling and students can read one small function instead of page code.
 *
 *   The file is opened with an exclusive lock, read, extended and written back
 *   in the same lock. Two visitors submitting at the same moment therefore
 *   cannot overwrite each other's message (the second one waits for the lock).
 *
 * Input  : three strings (name, email, message body) that were validated by
 *          the caller.
 * Output : true when the message was stored, false when the file could not be
 *          read or written.
 * =============================================================================
 */

declare(strict_types=1);

/* Longest values that are stored, in characters. The contact form uses the
 * same limits in its HTML attributes, and contact.php checks them again. */
const WK_CONTACT_MAX_NAME    = 80;
const WK_CONTACT_MAX_EMAIL   = 120;
const WK_CONTACT_MAX_MESSAGE = 2000;

/* Timestamps are stored in the group's local time. Without this, XAMPP's
 * default date.timezone (Europe/Berlin) would give a message sent at 00:10 in
 * Macau yesterday's date, which looks like a bug in the demo. */
const WK_CONTACT_TIMEZONE = 'Asia/Shanghai';

/**
 * Path of the XML file that holds every stored message.
 */
function wk_contact_file(): string
{
    return dirname(__DIR__) . '/data/contact-messages.xml';
}

/**
 * Make a value safe for an XML text node.
 *
 * Control characters that XML 1.0 cannot represent are removed, line endings
 * are normalised, the value is trimmed, cut to $maxLength characters, and
 * &, <, >, " and ' are escaped as entities.
 */
function wk_contact_clean(string $value, int $maxLength): string
{
    $value = str_replace(["\r\n", "\r"], "\n", $value);
    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $value) ?? '';
    $value = trim($value);

    if (function_exists('mb_substr')) {
        $value = mb_substr($value, 0, $maxLength, 'UTF-8');
    } else {
        $value = substr($value, 0, $maxLength);
    }

    return htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
}

/**
 * Read every stored message, newest first.
 *
 * Used by messages.php - the back end that lists what the contact form
 * received. The file is read under a shared lock, so the page never shows a
 * half written file while another visitor is submitting.
 *
 * @return array<int, array{id: string, name: string, email: string, body: string, created: string}>
 */
function wk_contact_all(): array
{
    $file = wk_contact_file();

    if (!is_file($file)) {
        return [];
    }

    $handle = fopen($file, 'rb');

    if ($handle === false) {
        return [];
    }

    flock($handle, LOCK_SH);
    $xml = stream_get_contents($handle);
    flock($handle, LOCK_UN);
    fclose($handle);

    if ($xml === false || trim($xml) === '') {
        return [];
    }

    $document = new DOMDocument();
    $document->preserveWhiteSpace = false;

    if (!@$document->loadXML($xml)) {
        return [];
    }

    $messages = [];

    foreach ($document->getElementsByTagName('message') as $node) {
        $messages[] = [
            'id'      => $node->getAttribute('id'),
            'name'    => $node->getElementsByTagName('name')->item(0)?->textContent ?? '',
            'email'   => $node->getElementsByTagName('email')->item(0)?->textContent ?? '',
            'body'    => $node->getElementsByTagName('body')->item(0)?->textContent ?? '',
            'created' => $node->getElementsByTagName('created')->item(0)?->textContent ?? '',
        ];
    }

    return array_reverse($messages);
}

/**
 * Append one <message> element to data/contact-messages.xml.
 *
 * Layout of the file:
 *   <messages>
 *     <message id="20261205-153012-a1b2c3">
 *       <name>...</name>
 *       <email>...</email>
 *       <body>...</body>
 *       <created>2026-12-05T15:30:12+08:00</created>
 *     </message>
 *   </messages>
 */
function wk_contact_save(string $name, string $email, string $body): bool
{
    $path   = wk_contact_file();
    $handle = @fopen($path, 'c+b');

    if ($handle === false) {
        return false;
    }

    if (!flock($handle, LOCK_EX)) {
        fclose($handle);
        return false;
    }

    $raw = stream_get_contents($handle);

    if ($raw === false || trim($raw) === '') {
        $xml = new SimpleXMLElement('<?xml version="1.0" encoding="UTF-8"?><messages/>');
    } else {
        $xml = simplexml_load_string($raw, 'SimpleXMLElement', LIBXML_NONET);
    }

    if ($xml === false) {
        flock($handle, LOCK_UN);
        fclose($handle);
        return false;
    }

    $now = new DateTimeImmutable('now', new DateTimeZone(WK_CONTACT_TIMEZONE));

    $message = $xml->addChild('message');
    $message->addAttribute('id', $now->format('Ymd-His') . '-' . bin2hex(random_bytes(3)));
    $message->addChild('name', wk_contact_clean($name, WK_CONTACT_MAX_NAME));
    $message->addChild('email', wk_contact_clean($email, WK_CONTACT_MAX_EMAIL));
    $message->addChild('body', wk_contact_clean($body, WK_CONTACT_MAX_MESSAGE));
    $message->addChild('created', $now->format('c'));

    /* Re-parse through DOM only to get the readable indentation; SimpleXML
     * alone would write the whole file on one long line. */
    $document = new DOMDocument('1.0', 'UTF-8');
    $document->formatOutput = true;
    $document->loadXML($xml->asXML());

    $ok = ftruncate($handle, 0)
        && rewind($handle)
        && fwrite($handle, (string) $document->saveXML()) !== false
        && fflush($handle);

    flock($handle, LOCK_UN);
    fclose($handle);

    return $ok;
}
