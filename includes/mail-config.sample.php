<?php
/**
 * Copy this file to includes/mail-config.php and fill in a Gmail account.
 * includes/mail-config.php is listed in .gitignore, so the app password
 * never reaches GitHub.
 *
 * Gmail: Google Account -> Security -> 2-Step Verification -> App passwords.
 */
return [
    'host'         => 'smtp.gmail.com',
    'port'         => 465,
    'username'     => 'your.address@gmail.com',
    'app_password' => 'the 16 character app password',
    'from'         => 'your.address@gmail.com',
];
