/*
Group 4
Members:
SHI Hau Yan (25532012), Hui Ka Tung (25553258), Huang Kin Ming (25531056)
Date: 4 December 2026
Assignment: Final Project Part II - Create account form checks

Points a mistake out beside the field it belongs to while the reader types, in
the wording register.php uses after the form is sent. The checks here are a
courtesy, not a guard: register.php repeats every one of them, because a
browser can be told to skip this file.
*/
(function () {
    'use strict';

    var form = document.querySelector('.wk-auth__form');
    if (!form) {
        return;
    }

    var usernameInput = document.getElementById('registerUsername');
    var passwordInput = document.getElementById('registerPassword');
    var confirmInput = document.getElementById('confirmPassword');
    var emailInput = document.getElementById('registerEmail');

    /* A page without the register fields has nothing to check. */
    if (!usernameInput || !passwordInput || !confirmInput || !emailInput) {
        return;
    }

    /* Write a message into the paragraph beside the field, or hide it. */
    function showFieldWarning(id, message) {
        var warning = document.getElementById(id);
        if (!warning) {
            return;
        }
        warning.textContent = message;
        warning.hidden = message === '';
    }

    function checkUsername(showBlank) {
        var value = usernameInput.value.trim();
        var message = '';
        if (value === '' && showBlank) {
            message = 'Please enter a username.';
        } else if (value !== '' && !/^[A-Za-z0-9_]{1,40}$/.test(value)) {
            message = 'Username must contain 1–40 letters, numbers or underscores.';
        }
        showFieldWarning('usernameWarning', message);
    }

    function checkPassword(showBlank) {
        var value = passwordInput.value;
        var message = '';
        if (value === '' && showBlank) {
            message = 'Please enter a password.';
        } else if (value !== '' && value.length < 8) {
            message = 'Passwords must be at least 8 characters.';
        } else if (value.length > 128) {
            message = 'Passwords must be no more than 128 characters.';
        } else if (value !== '' && (!/[A-Z]/.test(value) || !/[a-z]/.test(value) || !/[0-9]/.test(value))) {
            message = 'Choose a password with uppercase and lowercase letters, and a number.';
        }
        showFieldWarning('passwordWarning', message);
    }

    function checkConfirmation(showBlank) {
        var value = confirmInput.value;
        var message = '';
        if (value === '' && showBlank) {
            message = 'Please confirm your password.';
        } else if (value !== '' && value !== passwordInput.value) {
            message = 'The passwords you entered do not match.';
        }
        showFieldWarning('confirmWarning', message);
    }

    function checkEmail(showBlank) {
        var value = emailInput.value.trim();
        var message = '';
        if (value === '' && showBlank) {
            message = 'Please enter a Gmail address.';
        } else if (value !== '' && !/^[^\s@]+@gmail\.com$/i.test(value)) {
            message = 'Enter a valid Gmail address.';
        }
        showFieldWarning('emailWarning', message);
    }

    /* Typing checks quietly; leaving the field also reports one left blank. */
    usernameInput.addEventListener('input', function () { checkUsername(false); });
    usernameInput.addEventListener('blur', function () { checkUsername(true); });

    passwordInput.addEventListener('input', function () {
        checkPassword(false);
        checkConfirmation(false);
    });
    passwordInput.addEventListener('blur', function () { checkPassword(true); });

    confirmInput.addEventListener('input', function () { checkConfirmation(false); });
    confirmInput.addEventListener('blur', function () { checkConfirmation(true); });

    emailInput.addEventListener('input', function () { checkEmail(false); });
    emailInput.addEventListener('blur', function () { checkEmail(true); });
}());
