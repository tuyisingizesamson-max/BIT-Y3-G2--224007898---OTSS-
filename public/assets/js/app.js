document.addEventListener('DOMContentLoaded', function () {
    const accountRoleSelector = document.querySelector('[data-account-role-selector]');
    if (accountRoleSelector) {
        const accountForms = document.querySelectorAll('[data-account-role-form]');
        const updateVisibleAccountForm = function () {
            accountForms.forEach(function (form) {
                form.hidden = form.dataset.accountRoleForm !== accountRoleSelector.value;
            });
        };
        accountRoleSelector.addEventListener('change', updateVisibleAccountForm);
        updateVisibleAccountForm();
    }

    document.querySelectorAll('[data-confirm]').forEach(function (element) {
        element.addEventListener('click', function (event) {
            const message = element.dataset.confirm ||
                'Are you sure you want to continue?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    document.querySelectorAll('input, select, textarea').forEach(function (field) {
        field.addEventListener('input', function () {
            field.classList.remove('field-invalid');
        });
        field.addEventListener('change', function () {
            field.classList.remove('field-invalid');
        });
    });
});
