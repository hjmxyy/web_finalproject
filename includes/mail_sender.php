<?php
/*
Group 4
Members:
SHI Hau Yan (25532012)
HUI Ka Tung (25553258)
HUANG Kin Ming (25531056)
Date: 4 December 2026
Assignment: Final Project Part II - Verification email sender
*/
declare(strict_types=1);

/* Verification Email Sender Start */
// Load the SMTP helper
require_once __DIR__ . '/smtp_transport.php';

// Receive the email and six digit reset code from Forget-Password.php
function sendResetCode(string $recipient, string $code): void
{
    // Load the sender settings when an email needs to be sent
    $config = require __DIR__ . '/gmail-mail-config.php';
    // Separate the Gmail sender address, App Password and sender display name
    $sender = $config['username'];
    $appPassword = $config['app_password'];
    $fromName = $config['from_name'];

    // Stop before connecting when an email address or App Password is invalid
    if (!filter_var($sender, FILTER_VALIDATE_EMAIL)
        || !filter_var($recipient, FILTER_VALIDATE_EMAIL)
        || $appPassword === '') {
        throw new RuntimeException('Mail settings are missing or invalid.');
    }

    // Prepare the email title and plain text message shown in the user's Gmail
    $subject = 'Password-reset verification code';
    $body = "Your Wiktionary test password-reset code is: " . $code
        . "\r\nThe code expires in 10 minutes.\r\n";

    // Pass the sender login, recipient and message to the SMTP helper
    smtpSend($sender, $appPassword, $recipient, $fromName, $subject, $body);
}
/* Verification Email Sender End */
