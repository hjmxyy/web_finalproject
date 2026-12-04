<?php
/*
Group 4
Members:
SHI Hau Yan (25532012)
HUI Ka Tung (25553258)
HUANG Kin Ming (25531056)
Date: 4 December 2026
Assignment: Final Project Part II - Built-in SMTP transport
*/
declare(strict_types=1);

/* SMTP Response Processing Start */
// Use strict type checks for the SMTP helper arguments
// Read Gmail's reply after each command and check its three digit status
function smtpResponse($socket, array $expected): void
{
    do {
        // Read one reply line from the open encrypted connection
        $line = fgets($socket, 1024);
        if ($line === false) {
            throw new RuntimeException('The mail server stopped responding.');
        }
        // The first three characters contain the SMTP status such as 220 or 250
        $code = (int) substr($line, 0, 3);
        // A hyphen after the status means Gmail has more reply lines
    } while (isset($line[3]) && $line[3] === '-');

    // Reject a reply when its status is not expected for this command
    if (!in_array($code, $expected, true)) {
        throw new RuntimeException('The mail server rejected the request.');
    }
}
/* SMTP Response Processing End */

/* SMTP Command Processing Start */
// Send one SMTP command followed by the line ending required by SMTP
function smtpCommand($socket, string $command, array $expected): void
{
    $message = $command . "\r\n";
    // Continue writing until the whole command has reached the connection
    while ($message !== '') {
        $written = fwrite($socket, $message);
        if ($written === false || $written === 0) {
            throw new RuntimeException('The mail server connection failed.');
        }
        // Remove the bytes already written before the next attempt
        $message = substr($message, $written);
    }
    // Check Gmail's reply before sending the next command
    smtpResponse($socket, $expected);
}
/* SMTP Command Processing End */

/* Gmail SMTP Connection Start */
// Send the prepared email using PHP's built in encrypted stream functions
function smtpSend(
    // Gmail address and App Password used to authenticate the sending account
    string $sender,
    string $appPassword,
    // Destination email, visible sender name, subject and message text
    string $recipient,
    string $fromName,
    string $subject,
    string $body
): void {
    // Verify Gmail's certificate and server name during the SSL connection
    $context = stream_context_create(['ssl' => [
        'verify_peer' => true,
        'verify_peer_name' => true,
        'peer_name' => 'smtp.gmail.com',
    ]]);
    // Open Gmail SMTP port 465 with a fifteen second connection timeout
    $socket = @stream_socket_client(
        'ssl://smtp.gmail.com:465', $number, $description, 15,
        STREAM_CLIENT_CONNECT, $context
    );
    // Stop when the encrypted connection cannot be opened
    if ($socket === false) {
        throw new RuntimeException('Cannot connect to the mail server.');
    }

    try {
        // Set a time limit for later reads and writes on this connection
        stream_set_timeout($socket, 15);
        // Wait for Gmail's ready reply, then introduce this PHP client
        smtpResponse($socket, [220]);
        smtpCommand($socket, 'EHLO localhost', [250]);
        // Start SMTP login and send the Gmail account credentials
        // Base64 is the SMTP login format and SSL protects it in transit
        smtpCommand($socket, 'AUTH LOGIN', [334]);
        smtpCommand($socket, base64_encode($sender), [334]);
        smtpCommand($socket, base64_encode($appPassword), [235]);
        // Tell Gmail which address sends and which address receives the email
        smtpCommand($socket, 'MAIL FROM:<' . $sender . '>', [250]);
        smtpCommand($socket, 'RCPT TO:<' . $recipient . '>', [250, 251]);
        // Ask Gmail to accept the email headers and message body
        smtpCommand($socket, 'DATA', [354]);

        // Build the visible message headers and a UTF-8 plain text body
        $mail = "From: " . $fromName . " <" . $sender . ">\r\n"
            . "To: <" . $recipient . ">\r\n"
            . "Subject: " . $subject . "\r\n"
            . "MIME-Version: 1.0\r\n"
            . "Content-Type: text/plain; charset=UTF-8\r\n\r\n"
            . $body;

        // A final dot ends the email and status 250 means Gmail accepted it
        smtpCommand($socket, $mail . '.', [250]);
        // End the SMTP conversation after Gmail accepts the email
        @fwrite($socket, "QUIT\r\n");
    } finally {
        // Close the connection even when a command raises an error
        fclose($socket);
    }
}
/* Gmail SMTP Connection End */
