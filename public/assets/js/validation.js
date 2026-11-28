document.addEventListener('DOMContentLoaded', function () {
    const forms = document.querySelectorAll('form');

    forms.forEach(function (form) {
        form.addEventListener('submit', function (event) {
            const fields = form.querySelectorAll(
                'input[required]:not([type="hidden"]), ' +
                'select[required], textarea[required]'
            );
            let valid = true;

            fields.forEach(function (field) {
                const value = typeof field.value === 'string'
                    ? field.value.trim()
                    : '';
                const empty = value === '';
                const invalidEmail = field.type === 'email' &&
                    value !== '' &&
                    !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
                const tooShort = field.type === 'password' &&
                    field.minLength > 0 &&
                    value !== '' &&
                    value.length < field.minLength;

                field.classList.toggle(
                    'field-invalid',
                    empty || invalidEmail || tooShort
                );
                field.setAttribute(
                    'aria-invalid',
                    empty || invalidEmail || tooShort ? 'true' : 'false'
                );
                if (empty || invalidEmail || tooShort) {
                    valid = false;
                }
            });

            const password = form.querySelector('input[name="password"]');
            const confirmation = form.querySelector(
                'input[name="confirm_password"]'
            );
            if (password && confirmation &&
                confirmation.value !== '' &&
                confirmation.value !== password.value) {
                confirmation.classList.add('field-invalid');
                confirmation.setAttribute('aria-invalid', 'true');
                valid = false;
            } else if (confirmation) {
                confirmation.setAttribute('aria-invalid', 'false');
            }

            if (!valid) {
                event.preventDefault();
                const alertBox = form.querySelector('.js-validation-error');
                if (alertBox) {
                    alertBox.hidden = false;
                    alertBox.textContent =
                        'Please complete the required fields correctly.';
                } else {
                    window.alert(
                        'Please complete the required fields correctly.'
                    );
                }
                const firstInvalid = form.querySelector('.field-invalid');
                if (firstInvalid) {
                    firstInvalid.focus();
                }
            } else {
                const alertBox = form.querySelector('.js-validation-error');
                if (alertBox) {
                    alertBox.hidden = true;
                }
            }
        });
    });
});
