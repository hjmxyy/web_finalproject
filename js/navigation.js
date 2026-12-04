/*
Group 4
Members:
SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
Date: 4 December 2026
Assignment: Final Project Part II - Navigation bar menu

Opens and closes the panel behind the menu button. Bootstrap has no "menu"
component, so the button in navigation-bar.php carries data-wk-nav-toggle and
this file owns the open state: the class "is-open" shows the panel (see
css/navigation-bar.css), and aria-expanded keeps the button honest for
screen readers.
*/
(function () {
    'use strict';

    var button = document.querySelector('[data-wk-nav-toggle]');
    var panel = document.getElementById('wk-nav-menu');

    /* A page without the bar simply has nothing to do. */
    if (!button || !panel) {
        return;
    }

    function setOpen(open) {
        panel.classList.toggle('is-open', open);
        button.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    /* A click on the button opens or closes the panel, and must not reach the
       document listener below, which would close it again at once. */
    button.addEventListener('click', function (event) {
        event.stopPropagation();
        setOpen(!panel.classList.contains('is-open'));
    });

    /* A click anywhere else closes it, as does Escape. */
    document.addEventListener('click', function (event) {
        if (!panel.classList.contains('is-open')) {
            return;
        }
        if (panel.contains(event.target)) {
            return;
        }
        setOpen(false);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            setOpen(false);
        }
    });
}());
