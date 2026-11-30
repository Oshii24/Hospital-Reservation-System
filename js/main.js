// =============================================================
//  main.js - the JavaScript bonus (loaded on every page by footer.php)
//
//  1. "Are you sure?" popup before Delete / Cancel
//  2. Live "passwords match" check on the register page
//  3. Character counter under the booking reason box
//  4. Success messages fade away after a few seconds
//
//  The words shown to the user come from PHP (data-... attributes),
//  so they appear in English or Arabic automatically.
// =============================================================

// Wait until the whole page has loaded, then run our code
document.addEventListener('DOMContentLoaded', function () {

    // ---------- 1. Confirm before deleting or cancelling ----------
    // Any form with a data-confirm="..." attribute asks first.
    const confirmForms = document.querySelectorAll('form[data-confirm]');

    confirmForms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const message = form.dataset.confirm;   // the text inside data-confirm

            // confirm() shows OK / Cancel. If the user presses Cancel...
            if (!confirm(message)) {
                event.preventDefault();             // ...stop the form from being sent
            }
        });
    });


    // ---------- 2. Live password match check (register page) ----------
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    const matchText = document.getElementById('passwordMatch');

    // Only run on pages that have all three (the register page)
    if (password && confirmPassword && matchText) {

        function checkMatch() {
            if (confirmPassword.value === '') {
                matchText.textContent = '';                  // nothing typed yet
            } else if (password.value === confirmPassword.value) {
                matchText.textContent = matchText.dataset.ok;
                matchText.className = 'form-text text-success';
            } else {
                matchText.textContent = matchText.dataset.bad;
                matchText.className = 'form-text text-danger';
            }
        }

        // 'input' fires every time a key is typed or deleted
        password.addEventListener('input', checkMatch);
        confirmPassword.addEventListener('input', checkMatch);
    }


    // ---------- 3. Character counter (booking page) ----------
    const reason = document.getElementById('reason');
    const counter = document.getElementById('reasonCounter');

    if (reason && counter) {

        function updateCounter() {
            const max = reason.getAttribute('maxlength');   // 255
            counter.textContent = reason.value.length + ' / ' + max;
        }

        reason.addEventListener('input', updateCounter);
        updateCounter();   // show it straight away, e.g. after a form error
    }


    // ---------- 4. Success messages fade away ----------
    const successAlerts = document.querySelectorAll('.alert-success');

    successAlerts.forEach(function (alertBox) {
        // After 4 seconds, fade out (CSS transition), then remove the box
        setTimeout(function () {
            alertBox.style.transition = 'opacity 0.6s';
            alertBox.style.opacity = '0';

            setTimeout(function () {
                alertBox.remove();
            }, 600);
        }, 4000);
    });

});
