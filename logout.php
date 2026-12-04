<?php
/**
 * =============================================================================
 * logout.php - clear the login state and go back to the main page
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 4 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * The notes (p85) keep the login state in $_SESSION; this file unsets it, drops
 * the remember-me cookie and redirects (p89).
 * =============================================================================
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

wk_logout_user();
$_SESSION['wk_flash'] = 'You have been logged out.';

header('Location: index.php');
exit;
