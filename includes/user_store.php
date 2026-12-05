<?php
/*
Group 4
Members:
SHI Hau Yan (25532012)
HUI Ka Tung (25553258)
HUANG Kin Ming (25531056)
Date: 3 December 2026
Assignment: Final Project Part II - Shared XML user store
*/
declare(strict_types=1);

const USERS_XML = __DIR__ . '/../data/users.xml';

// Escape text before inserting it into an HTML page
function escapeHtml(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// The same token is required on every form POST from this browser session
function csrfToken(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validCsrf(): bool
{
    return isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
        && hash_equals(csrfToken(), $_POST['csrf_token']);
}

// Read the XML without allowing network entities or external DTDs
function loadUsersXml(): DOMDocument
{
    if (!is_file(USERS_XML)) {
        throw new RuntimeException('The XML user file is missing.');
    }
    $xml = file_get_contents(USERS_XML);
    if ($xml === false) {
        throw new RuntimeException('The XML user file cannot be read.');
    }
    $dom = new DOMDocument('1.0', 'UTF-8');
    $dom->preserveWhiteSpace = false;
    $dom->formatOutput = true;
    $old = libxml_use_internal_errors(true);
    try {
        if (!$dom->loadXML($xml, LIBXML_NONET) || $dom->documentElement?->nodeName !== 'users') {
            throw new RuntimeException('The XML user file is invalid.');
        }
    } finally {
        libxml_clear_errors();
        libxml_use_internal_errors($old);
    }
    return $dom;
}

// Each user is returned as plain text; XML markup is never interpreted as HTML
function usersFromXml(DOMDocument $dom): array
{
    $users = [];
    foreach ($dom->documentElement->childNodes as $node) {
        if (!$node instanceof DOMElement || $node->nodeName !== 'user') {
            continue;
        }
        $item = [];
        foreach (['username', 'email', 'passwordHash', 'createdAt'] as $field) {
            $elements = $node->getElementsByTagName($field);
            $item[$field] = $elements->length > 0 ? $elements->item(0)->textContent : '';
        }
        $users[] = $item;
    }
    return $users;
}

function findUser(string $field, string $value): ?array
{
    if (!in_array($field, ['username', 'email'], true)) {
        throw new InvalidArgumentException('Unsupported user field.');
    }
    foreach (usersFromXml(loadUsersXml()) as $user) {
        if (strcasecmp($user[$field], $value) === 0) {
            return $user;
        }
    }
    return null;
}

// Lock the store, check duplicates again, then replace the XML in one rename
function createUser(string $username, string $email, string $password): bool
{
    $lock = fopen(__DIR__ . '/../data/users.xml.lock', 'c');
    if ($lock === false || !flock($lock, LOCK_EX)) {
        throw new RuntimeException('The XML user file is busy.');
    }
    try {
        $dom = loadUsersXml();
        foreach (usersFromXml($dom) as $user) {
            if (strcasecmp($user['username'], $username) === 0 || strcasecmp($user['email'], $email) === 0) {
                return false;
            }
        }
        $record = $dom->createElement('user');
        foreach ([
            'username' => $username,
            'email' => $email,
            'passwordHash' => password_hash($password, PASSWORD_DEFAULT),
            'createdAt' => gmdate('c'),
        ] as $field => $value) {
            $element = $dom->createElement($field);
            $element->appendChild($dom->createTextNode($value));
            $record->appendChild($element);
        }
        $dom->documentElement->appendChild($record);
        $temp = tempnam(dirname(USERS_XML), 'users-');
        if ($temp === false) {
            throw new RuntimeException('Cannot create a temporary XML file.');
        }
        try {
            if (file_put_contents($temp, $dom->saveXML()) === false) {
                throw new RuntimeException('Cannot write the XML user file.');
            }
            chmod($temp, 0600);
            if (!rename($temp, USERS_XML)) {
                throw new RuntimeException('Cannot replace the XML user file.');
            }
        } finally {
            if (is_file($temp)) {
                unlink($temp);
            }
        }
        return true;
    } finally {
        flock($lock, LOCK_UN);
        fclose($lock);
    }
}

// Change the stored password hash after the email code is verified
function changeUserPassword(string $username, string $newPassword): bool
{
    $lock = fopen(__DIR__ . '/../data/users.xml.lock', 'c');
    if ($lock === false || !flock($lock, LOCK_EX)) {
        throw new RuntimeException('The XML user file is busy.');
    }
    try {
        $dom = loadUsersXml();
        foreach ($dom->documentElement->childNodes as $record) {
            if (!$record instanceof DOMElement || $record->nodeName !== 'user') {
                continue;
            }
            $name = $record->getElementsByTagName('username')->item(0);
            $hash = $record->getElementsByTagName('passwordHash')->item(0);
            if ($name !== null && $hash !== null && strcasecmp($name->textContent, $username) === 0) {
                $hash->textContent = password_hash($newPassword, PASSWORD_DEFAULT);
                $temp = tempnam(dirname(USERS_XML), 'users-');
                if ($temp === false) {
                    throw new RuntimeException('Cannot create a temporary XML file.');
                }
                try {
                    if (file_put_contents($temp, $dom->saveXML()) === false) {
                        throw new RuntimeException('Cannot write the XML user file.');
                    }
                    chmod($temp, 0600);
                    if (!rename($temp, USERS_XML)) {
                        throw new RuntimeException('Cannot replace the XML user file.');
                    }
                } finally {
                    if (is_file($temp)) {
                        unlink($temp);
                    }
                }
                return true;
            }
        }
        return false;
    } finally {
        flock($lock, LOCK_UN);
        fclose($lock);
    }
}
