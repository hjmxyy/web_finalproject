/* =============================================================================
 * appearance.js - remember and apply the reader's Appearance choices
 *
 * Group number  : Group 4
 * Group members : SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
 * Date          : 4 December 2026
 * Assignment    : Final Project Part II - Technology for Web Development
 *
 * The panel in includes/appearance.php only holds the radios; this file turns
 * them into settings. Each choice becomes an attribute on <html>
 * (data-wk-text / data-wk-width / data-wk-color) and style.css does the rest,
 * so the three pages share one look without any PHP being involved. The choice
 * is kept in localStorage, which is why the script runs in <head>: the
 * attributes are in place before the first paint, so the page does not flash
 * from one size to another. The panel itself is not parsed yet at that point,
 * so the wiring of the radios waits for DOMContentLoaded.
 * ========================================================================== */

(function () {
    'use strict';

    var root = document.documentElement;

    /* One storage key per setting; the values style.css understands. */
    var SETTINGS = [
        { name: 'wk-appearance-text',  attr: 'data-wk-text',  key: 'wkText',  fallback: 'standard' },
        { name: 'wk-appearance-width', attr: 'data-wk-width', key: 'wkWidth', fallback: 'standard' },
        { name: 'wk-appearance-color', attr: 'data-wk-color', key: 'wkColor', fallback: 'auto' }
    ];
    var OPEN_KEY = 'wkAppearanceOpen';

    /* localStorage throws in some privacy modes, so every call is guarded and
       falls back to the default the panel already ships with. */
    function read(key, fallback) {
        try {
            return window.localStorage.getItem(key) || fallback;
        } catch (error) {
            return fallback;
        }
    }

    function save(key, value) {
        try {
            window.localStorage.setItem(key, value);
        } catch (error) {
            /* The setting still applies to this page; it just will not persist. */
        }
    }

    /* A changed radio becomes the new setting straight away. */
    function onChange(event) {
        var input = event.target;
        if (!input || input.type !== 'radio') {
            return;
        }

        SETTINGS.forEach(function (setting) {
            if (input.name === setting.name) {
                root.setAttribute(setting.attr, input.value);
                save(setting.key, input.value);
            }
        });
    }

    /* True once the panel has taken the state it starts with, so the fold this
       file performs itself is not mistaken for a choice of the reader's. */
    var settled = false;

    /* Remember whether the reader folded the panel, so it stays as they left it. */
    function onToggle(event) {
        if (!settled) {
            return;
        }
        save(OPEN_KEY, event.currentTarget.open ? 'open' : 'closed');
    }

    /* Apply the stored choices before the page is painted; no panel needed yet. */
    SETTINGS.forEach(function (setting) {
        root.setAttribute(setting.attr, read(setting.key, setting.fallback));
    });

    /* Now the panel exists: show the choices in force, fold it on a phone-sized
       screen (it sits above the contents box there, and an open panel would push
       the article a long way down), and listen for changes. */
    document.addEventListener('DOMContentLoaded', function () {
        var panel = document.getElementById('appearance');
        if (!panel) {
            return;
        }

        SETTINGS.forEach(function (setting) {
            var value = root.getAttribute(setting.attr);
            var radio = panel.querySelector(
                'input[name="' + setting.name + '"][value="' + value + '"]'
            );
            if (radio) {
                radio.checked = true;
            }
        });

        /* A phone screen always starts folded: the panel sits above the article
           there, and an open panel would push it a long way down. Above that
           width the reader's last choice is kept. */
        panel.open = window.innerWidth >= 992 && read(OPEN_KEY, 'open') !== 'closed';

        panel.addEventListener('change', onChange);
        panel.addEventListener('toggle', onToggle);

        /* The toggle this file just caused lands on the next task, so the flag
           goes up after it. */
        window.setTimeout(function () {
            settled = true;
        }, 0);
    });
}());
