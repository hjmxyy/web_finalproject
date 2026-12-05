/* =============================================================================
 * navigation.js - open and close the navigation bar's menu panel
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 4 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
Opens and closes the panel behind the navigation bar's menu button
(navigation-bar.php). Bootstrap has no "menu" component, so the button carries
data-wk-nav-toggle and names its panel in aria-controls; this file owns the open
state. The class "is-open" shows the panel (see css/navigation-bar.css), and
 * aria-expanded keeps the button honest for screen readers.
 * ========================================================================== */
(function () {
    'use strict';

    /* The script runs from the header, before the page body exists, so the work
       waits for the document to be parsed. */
    function init() {
        var buttons = document.querySelectorAll('[data-wk-nav-toggle]');

        /* A page without such a button simply has nothing to do. */
        if (buttons.length === 0) {
            return;
        }

        /* One pair per button, so two panels can live on one page without
           closing each other by accident. */
        var pairs = [];

        Array.prototype.forEach.call(buttons, function (button) {
            var id = button.getAttribute('aria-controls');
            var panel = id ? document.getElementById(id) : null;
            if (!panel) {
                return;
            }
            pairs.push({ button: button, panel: panel });
        });

        function isOpen(pair) {
            return pair.panel.classList.contains('is-open');
        }

        function setOpen(pair, open) {
            pair.panel.classList.toggle('is-open', open);
            pair.button.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        function closeAll() {
            pairs.forEach(function (pair) {
                if (isOpen(pair)) {
                    setOpen(pair, false);
                }
            });
        }

        pairs.forEach(function (pair) {
            /* A click on the button opens or closes its own panel and closes
               the others; it must not reach the document listener below. */
            pair.button.addEventListener('click', function (event) {
                event.stopPropagation();
                var open = !isOpen(pair);
                closeAll();
                setOpen(pair, open);
            });

            /* A click inside a panel keeps that panel open. */
            pair.panel.addEventListener('click', function (event) {
                event.stopPropagation();
            });
        });

        document.addEventListener('click', closeAll);

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeAll();
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
}());
