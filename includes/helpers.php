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
 * What it does / why:
 *   Shared code belongs in includes/ (Part II), not copied into every page.
 *   The only helper here so far is wk_escape(), and it is used on every page
 *   that prints a value which could contain markup - page titles, search
 *   keywords, account names. Written once, it cannot be forgotten in one page
 *   and applied in another.
 *
 * Input  : values passed as arguments.
 * Output : functions only; nothing is printed when the file is included.
 * =============================================================================
 */

/**
 * Escape a value for HTML output (text and attribute values alike).
 * ENT_QUOTES makes single quotes safe for attributes such as value="...".
 */
function wk_escape(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
