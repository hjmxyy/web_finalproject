<?php
/**
 * =============================================================================
 * helpers.php - small functions every page needs
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 26 November 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * Shared code belongs in includes/ (Part II), so a value that must be escaped
 * is escaped the same way everywhere and cannot be forgotten on one page.
 *
 * Input  : values passed as arguments.
 * Output : functions only; nothing is printed when the file is included.
 * =============================================================================
 */

/**
 * Escape a value for HTML output.
 *
 * Input : $value - any string, or null for a value the caller left unset.
 * Output: the same text with &, <, >, " and ' turned into entities, so it can
 *         sit in text or in an attribute such as value="...".
 */
function wk_escape(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
