<?php
/*
Group 4
Members:
SHI Hau Yan (25532012)
HUI Ka Tung (25553258)
HUANG Kin Ming (25531056)
Date: 4 December 2026
Assignment: Final Project Part II - Gmail mail configuration
*/
declare(strict_types=1);

/* Gmail Mail Configuration Start */
// Return Gmail settings to mail_sender.php
// Password Tempate is in mail-password-template.php, just a template, and the real php with password will store in own computer

$settings = [
    'username' => getenv('WIKI_MAIL_USER') ?: '',
    // Remove spaces because Google displays an App Password in groups
    'app_password' => str_replace(' ', '', getenv('WIKI_MAIL_APP_PASSWORD') ?: ''),
    // Display this name beside the sender address in the email
    'from_name' => 'Wiktionary Test',
];

// Find the optional private file three folders above includes, outside htdocs
$privateFile = dirname(__DIR__, 3) . '/mail-password-template.php';
if (is_file($privateFile)) {
    // Load the private file only when it exists
    $private = require $privateFile;
    if (is_array($private)) {
        // Values in the private file take priority over environment values
        $settings['username'] = $private['username'] ?? $settings['username'];
        $settings['app_password'] = str_replace(' ', '', $private['app_password'] ?? $settings['app_password']);
    }
}
// Give the final settings back to mail_sender.php
return $settings;
/* Gmail Mail Configuration End */
