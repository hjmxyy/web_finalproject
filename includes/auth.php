<?php
/**
 * =============================================================================
 * auth.php - accounts, login state and CSRF tokens
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 4 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * Accounts live in data/users.xml (the brief forbids MySQL). Login state is
 * kept in $_SESSION; if the PHP process cannot write session files (this
 * machine), a signed cookie with the same name is used instead, so the
 * behaviour is the same for the visitor.
 *
 * Notes used: p85 (session_start, $_SESSION, $_SERVER['REQUEST_METHOD'], unset),
 *             p60-66 (forms), p90 (simplexml).
 * =============================================================================
 */

declare(strict_types=1);

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/xml.php';

/* Changing this value invalidates every signed cookie. */
const WK_AUTH_SECRET = 'group4-final-project-dev-secret';
const WK_AUTH_COOKIE = 'wk_auth';
const WK_AUTH_DAYS   = 30;

/**
 * Start the session once. @ keeps a sandbox warning off the page when the
 * session folder is not writable; the cookie fallback below still works.
 */
function wk_auth_start(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        $dir = realpath(__DIR__ . '/../storage/sessions');
        if ($dir !== false) {
            @session_save_path($dir);
        }
        @session_start();
    }
}

/** True when the PHP session really works (files can be written). */
function wk_session_active(): bool
{
    return session_status() === PHP_SESSION_ACTIVE;
}

/** All accounts. Throws if data/users.xml is missing. */
function wk_users(): SimpleXMLElement
{
    return wk_xml_load('users.xml');
}

/** Find one account by username, or null. */
function wk_find_user(string $username): ?SimpleXMLElement
{
    foreach (wk_users()->user as $user) {
        if ((string) $user->username === $username) {
            return $user;
        }
    }
    return null;
}

/** Sign a username for the cookie fallback. */
function wk_auth_sign(string $username): string
{
    return hash_hmac('sha256', $username, WK_AUTH_SECRET);
}

/** Remember who is logged in (session + cookie). */
function wk_login_user(string $username): void
{
    if (wk_session_active()) {
        $_SESSION['wk_user'] = $username;
    }
    setcookie(
        WK_AUTH_COOKIE,
        rawurlencode($username) . '.' . wk_auth_sign($username),
        time() + 60 * 60 * 24 * WK_AUTH_DAYS,
        '/'
    );
}

/** Forget the visitor. */
function wk_logout_user(): void
{
    if (wk_session_active()) {
        unset($_SESSION['wk_user']);
    }
    setcookie(WK_AUTH_COOKIE, '', time() - 3600, '/');
}

/** Current username or null. */
function wk_current_username(): ?string
{
    if (wk_session_active() && isset($_SESSION['wk_user'])) {
        return (string) $_SESSION['wk_user'];
    }

    if (!empty($_COOKIE[WK_AUTH_COOKIE])) {
        $parts = explode('.', (string) $_COOKIE[WK_AUTH_COOKIE], 2);
        if (count($parts) === 2) {
            $username = rawurldecode($parts[0]);
            if (hash_equals(wk_auth_sign($username), $parts[1]) && wk_find_user($username) !== null) {
                return $username;
            }
        }
    }

    return null;
}

/** Current account row or null. */
function wk_current_user(): ?SimpleXMLElement
{
    $username = wk_current_username();
    return $username === null ? null : wk_find_user($username);
}

/** Check a username/password pair. */
function wk_check_password(string $username, string $password): bool
{
    $user = wk_find_user($username);
    if ($user === null) {
        return false;
    }
    return password_verify($password, (string) $user->password_hash);
}

/**
 * Create an account. Returns [true, ''] or [false, 'message'].
 * The XML file is rewritten in place; a write error is reported, not ignored.
 */
/** Registration rule: a syntactically valid address on gmail.com only. */
function wk_valid_gmail(string $email): bool
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return false;
    }

    return strtolower((string) substr(strrchr($email, '@'), 1)) === 'gmail.com';
}

/** Registration rule: at least 8 characters with upper, lower and a digit. */
function wk_valid_password(string $password): bool
{
    return strlen($password) >= 8
        && preg_match('/[A-Z]/', $password) === 1
        && preg_match('/[a-z]/', $password) === 1
        && preg_match('/\d/', $password) === 1;
}

function wk_register_user(string $username, string $email, string $password): array
{
    $username = trim($username);
    $email    = trim($email);

    if ($username === '' || !preg_match('/^[A-Za-z0-9_]{3,24}$/', $username)) {
        return [false, 'Use 3-24 letters, digits or underscores for the username.'];
    }
    if (!wk_valid_gmail($email)) {
        return [false, 'Please use a valid @gmail.com address (the reset email is sent there).'];
    }
    if (!wk_valid_password($password)) {
        return [false, 'The password needs at least 8 characters with an uppercase letter, a lowercase letter and a digit.'];
    }
    if (wk_find_user($username) !== null) {
        return [false, 'That username is already taken.'];
    }
    foreach (wk_users()->user as $existing) {
        if (strcasecmp((string) $existing->email, $email) === 0) {
            return [false, 'That email address is already registered.'];
        }
    }

    $users = wk_users();
    $user  = $users->addChild('user');
    $user->addAttribute('id', $username);
    $user->addChild('username', $username);
    $user->addChild('email', $email);
    $user->addChild('password_hash', password_hash($password, PASSWORD_DEFAULT));
    $user->addChild('created', date('Y-m-d'));

    $path = __DIR__ . '/../data/users.xml';
    if (@$users->asXML($path) === false) {
        return [false, 'The account could not be saved (data/users.xml is not writable).'];
    }

    return [true, ''];
}

/** Per-session CSRF token. */
function wk_csrf_token(): string
{
    if (wk_session_active()) {
        if (empty($_SESSION['wk_csrf'])) {
            $_SESSION['wk_csrf'] = bin2hex(random_bytes(16));
        }
        return (string) $_SESSION['wk_csrf'];
    }

    /* No session folder on this machine: use a double-submit cookie instead. */
    $current = (string) ($_COOKIE['wk_csrf'] ?? '');
    if (!preg_match('/^[a-f0-9]{32}$/', $current)) {
        $current = bin2hex(random_bytes(16));
        setcookie('wk_csrf', $current, [
            'expires'  => time() + 3600,
            'path'     => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        $_COOKIE['wk_csrf'] = $current;
    }
    return $current;
}

function wk_csrf_ok(?string $token): bool
{
    /* Some pages (forgot-password, login) validate the token before the
       header is printed, so the session may not be open yet. */
    if (!wk_session_active() && !headers_sent()) {
        wk_auth_start();
    }

    $token = (string) $token;
    if ($token === '') {
        return false;
    }
    if (wk_session_active() && !empty($_SESSION['wk_csrf'])) {
        return hash_equals((string) $_SESSION['wk_csrf'], $token);
    }
    $cookie = (string) ($_COOKIE['wk_csrf'] ?? '');
    return $cookie !== '' && hash_equals($cookie, $token);
}
