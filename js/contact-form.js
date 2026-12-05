/* =============================================================================
 * contact-form.js - client-side check for the "Send us a message" form
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258),
 *                 Huang Kin Ming (25531056)
 * Date          : 5 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * What it does / why:
 *   The form carries novalidate so the browser never shows its own bubble;
 *   Bootstrap's .invalid-feedback text is shown instead, but only after the
 *   visitor has tried to submit ("was-validated"), which is the pattern from
 *   the Bootstrap documentation.
 *
 *   This is the front-end layer only. contact.php repeats every rule on the
 *   server (required fields, email format, message length), because JavaScript
 *   can be turned off and because a request can be sent without the page.
 * ========================================================================== */

(function () {
    'use strict';

    var form = document.querySelector('.wk-form.needs-validation');

    if (!form) {
        return;
    }

    form.addEventListener('submit', function (event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();

            var firstInvalid = form.querySelector(':invalid');
            if (firstInvalid) {
                firstInvalid.focus();
            }
        }

        form.classList.add('was-validated');
    }, false);
})();
