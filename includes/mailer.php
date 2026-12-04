<?php
/**
 * =============================================================================
 * mailer.php - minimal SMTP client used by the forgot-password flow
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 4 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * The course forbids third-party libraries, so this file talks to the SMTP
 * server directly over a socket: EHLO, AUTH LOGIN, MAIL FROM, RCPT TO, DATA.
 * Credentials live in includes/mail-config.php (ignored by git); the settings
 * are loaded with require, never printed.
 *
 * Input : $to (string), $code (string), optional $subject
 * Output: [bool sent, string message]
 * =============================================================================
 */

declare(strict_types=1);

/** Read the SMTP settings, or null when the site owner has not configured them. */
function wk_mail_config(): ?array
{
    $path = __DIR__ . '/mail-config.php';
    if (!is_file($path)) {
        return null;
    }
    $config = require $path;

    return is_array($config) ? $config : null;
}

/** Append the code to storage/mail-outbox.log so a demo still shows something. */
function wk_mail_log(string $to, string $code): void
{
    $dir = __DIR__ . '/../storage';
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
    @file_put_contents(
        $dir . '/mail-outbox.log',
        date('c') . " to={$to} code={$code}\n",
        FILE_APPEND
    );
}

/**
 * Send the six-digit verification code.
 * Returns [true, ''] on success, [false, reason] otherwise.
 */
function wk_send_verification_email(string $to, string $code): array
{
    $config = wk_mail_config();
    if ($config === null) {
        wk_mail_log($to, $code);
        return [false, 'SMTP is not configured (add includes/mail-config.php). The code was written to storage/mail-outbox.log for testing.'];
    }

    $host = (string) ($config['host'] ?? 'smtp.gmail.com');
    $port = (int) ($config['port'] ?? 465);
    $user = (string) ($config['username'] ?? '');
    $pass = (string) ($config['app_password'] ?? '');
    $from = (string) ($config['from'] ?? $user);

    if ($user === '' || $pass === '') {
        return [false, 'SMTP username or app password is empty.'];
    }

    $socket = @stream_socket_client(
        'ssl://' . $host . ':' . $port,
        $errno,
        $errstr,
        15,
        STREAM_CLIENT_CONNECT
    );
    if ($socket === false) {
        return [false, 'Cannot reach the SMTP server: ' . $errstr];
    }
    stream_set_timeout($socket, 15);

    $read = static function () use ($socket): string {
        $data = '';
        while (($line = fgets($socket, 515)) !== false) {
            $data .= $line;
            if (strlen($line) < 4 || $line[3] !== '-') {
                break;
            }
        }
        return $data;
    };

    $send = static function (string $command) use ($socket): void {
        fwrite($socket, $command . "\r\n");
    };

    $expect = static function (string $reply, string $codes) : bool {
        return in_array(substr($reply, 0, 3), explode(' ', $codes), true);
    };

    $reply = $read();
    if (!$expect($reply, '220')) {
        fclose($socket);
        return [false, 'SMTP greeting failed.'];
    }

    $send('EHLO localhost');
    $reply = $read();
    if (!$expect($reply, '250')) {
        fclose($socket);
        return [false, 'SMTP EHLO failed.'];
    }

    $send('AUTH LOGIN');
    $read();
    $send(base64_encode($user));
    $read();
    $send(base64_encode($pass));
    $reply = $read();
    if (!$expect($reply, '235')) {
        fclose($socket);
        return [false, 'SMTP login failed (check the Gmail app password).'];
    }

    $send('MAIL FROM:<' . $from . '>');
    $reply = $read();
    if (!$expect($reply, '250')) {
        fclose($socket);
        return [false, 'SMTP MAIL FROM failed.'];
    }

    $send('RCPT TO:<' . $to . '>');
    $reply = $read();
    if (!$expect($reply, '250 251')) {
        fclose($socket);
        return [false, 'SMTP RCPT TO failed.'];
    }

    $send('DATA');
    $reply = $read();
    if (!$expect($reply, '354')) {
        fclose($socket);
        return [false, 'SMTP DATA failed.'];
    }

    $subject = 'Wiktionary password reset code';
    $body = "Your Wiktionary verification code is: {$code}\r\n\r\n"
        . "Enter it on the Forgot password page within 15 minutes.\r\n";
    $message = 'From: Wiktionary <' . $from . ">\r\n"
        . 'To: <' . $to . ">\r\n"
        . 'Subject: =?UTF-8?B?' . base64_encode($subject) . "?=\r\n"
        . "MIME-Version: 1.0\r\n"
        . "Content-Type: text/plain; charset=UTF-8\r\n"
        . "\r\n"
        . $body
        . "\r\n.";
    fwrite($socket, $message . "\r\n");
    $reply = $read();

    $send('QUIT');
    fclose($socket);

    if (!$expect($reply, '250')) {
        return [false, 'SMTP did not accept the message.'];
    }
    wk_mail_log($to, $code);

    return [true, ''];
}
