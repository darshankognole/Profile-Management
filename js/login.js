
/* Login form: validate username and password,
   send login request to dal/dal_login.php. */

(function () {
    'use strict';

    const form = document.getElementById('loginForm');

    if (!form) return;

    const $ = (id) => document.getElementById(id);

    const username = $('username');
    const password = $('password');
    const submitBtn = form.querySelector('button[type="submit"]');

    let submitting = false;

    // Show or clear error below an input
    function setError(el, message) {

        const wrap = el.closest('.field');
        const err = wrap ? wrap.querySelector('.err') : null;

        el.setAttribute('aria-invalid', message ? 'true' : 'false');

        if (err) {
            err.textContent = message;
            err.classList.toggle('hidden', !message);
        }
    }

    // Check whether input is empty
    function validateField(el, label) {

        const message = el.value.trim()
            ? ''
            : 'Enter ' + label + '.';

        setError(el, message);

        return message;
    }

    // Remove previous error when user starts typing
    form.addEventListener('input', function (event) {

        if (event.target === username || event.target === password) {
            setError(event.target, '');
        }

    });

    // Login form submission
    form.addEventListener('submit', async function (event) {

        event.preventDefault();

        if (submitting) return;

        // Validate both fields
        const usernameError = validateField(username, 'username');
        const passwordError = validateField(password, 'password');

        if (usernameError || passwordError) {

            (usernameError ? username : password).focus();

            return;
        }

        submitting = true;

        submitBtn.disabled = true;
        submitBtn.setAttribute('aria-busy', 'true');

        const originalText = submitBtn.textContent.trim();
        submitBtn.textContent = 'Signing in...';

        try {

            // Prepare request data
            const body = new URLSearchParams();

            body.append('login', '1');
            body.append('username', username.value.trim());
            body.append('password', password.value);

            // Send request to DAL
            const response = await fetch('dal/dal_login.php', {
                method: 'POST',
                body: body
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Login failed.');
            }

            // Login successful: redirect to profile list
            window.location.href = result.redirect || 'profile-list.php';

        } catch (error) {

            // Show error below password field
            setError(password, error.message);

            password.value = '';
            password.focus();

            submitting = false;

            submitBtn.disabled = false;
            submitBtn.removeAttribute('aria-busy');
            submitBtn.textContent = originalText;
        }

    });

})();
