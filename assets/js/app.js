/**
 * LAB AUTOMATION SYSTEM - Client-side JavaScript
 * Form validation helpers and UI interactions
 */

document.addEventListener('DOMContentLoaded', function () {
    // Client-side: Product ID must be 10 digits
    const productIdInputs = document.querySelectorAll('[data-validate-product-id]');
    productIdInputs.forEach(function (input) {
        input.addEventListener('input', function () {
            this.value = this.value.replace(/\D/g, '').slice(0, 10);
        });
    });

    // Confirm delete actions
    document.querySelectorAll('[data-confirm-delete]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            if (!confirm('Are you sure you want to delete this record?')) {
                e.preventDefault();
            }
        });
    });

    // Auto-hide alerts after 5 seconds
    document.querySelectorAll('.alert-dismissible').forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) bsAlert.close();
        }, 5000);
    });
});
