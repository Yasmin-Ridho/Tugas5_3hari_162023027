/* ============================================
   PHP CRUD APP - JavaScript
   Toast, Modal, Form Validation
   ============================================ */

// ---- TOAST ----
function showToast(message, type = 'success', duration = 3000) {
    const container = document.getElementById('toast-container');
    if (!container) return;

    const icons = {
        success: '✓',
        error:   '✕',
        warning: '⚠'
    };

    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `<span class="toast-icon">${icons[type] || '●'}</span><span>${message}</span>`;
    container.appendChild(toast);

    setTimeout(() => {
        toast.classList.add('hiding');
        setTimeout(() => toast.remove(), 300);
    }, duration);
}

// ---- AUTO-SHOW TOAST FROM PHP SESSION ----
document.addEventListener('DOMContentLoaded', function () {

    // Read from data attributes set by PHP on <body>
    const body = document.body;
    const toastMsg  = body.dataset.toastMsg;
    const toastType = body.dataset.toastType;

    if (toastMsg) {
        showToast(toastMsg, toastType || 'success');
    }

    // ---- CLIENT-SIDE FORM VALIDATION (create.php & update.php) ----
    const form = document.getElementById('crud-form');
    if (form) {
        form.addEventListener('submit', function (e) {
            let valid = true;

            // Username
            const usernameInput = document.getElementById('username');
            const usernameAlert = document.getElementById('alert-username');
            if (usernameInput) {
                clearAlert(usernameInput, usernameAlert);
                if (usernameInput.value.trim() === '') {
                    showAlert(usernameInput, usernameAlert, 'Please fill out this field.', 'error');
                    valid = false;
                }
            }

            // Email
            const emailInput = document.getElementById('email');
            const emailAlert = document.getElementById('alert-email');
            if (emailInput) {
                clearAlert(emailInput, emailAlert);
                if (emailInput.value.trim() === '') {
                    showAlert(emailInput, emailAlert, 'Please fill out this field.', 'error');
                    valid = false;
                } else if (!isValidEmail(emailInput.value.trim())) {
                    showAlert(emailInput, emailAlert, 'Invalid email address.', 'error');
                    valid = false;
                }
            }

            if (!valid) {
                e.preventDefault();
            }
        });
    }

    // ---- LIVE EMAIL VALIDATION ----
    const emailInput = document.getElementById('email');
    const emailAlert = document.getElementById('alert-email');
    if (emailInput && emailAlert) {
        emailInput.addEventListener('input', function () {
            if (this.value.trim() !== '' && !isValidEmail(this.value.trim())) {
                showAlert(this, emailAlert, 'Invalid email address.', 'error');
            } else {
                clearAlert(this, emailAlert);
            }
        });
    }

    // ---- DELETE CONFIRMATION MODAL ----
    const modalOverlay   = document.getElementById('modal-overlay');
    const btnCancelModal = document.getElementById('btn-cancel-modal');
    const btnConfirmDel  = document.getElementById('btn-confirm-delete');
    let pendingDeleteUrl = null;

    document.querySelectorAll('.btn-delete').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            pendingDeleteUrl = this.dataset.url;
            if (modalOverlay) modalOverlay.classList.add('show');
        });
    });

    if (btnCancelModal) {
        btnCancelModal.addEventListener('click', function () {
            modalOverlay.classList.remove('show');
            pendingDeleteUrl = null;
        });
    }

    if (btnConfirmDel) {
        btnConfirmDel.addEventListener('click', function () {
            if (pendingDeleteUrl) {
                window.location.href = pendingDeleteUrl;
            }
        });
    }

    // Close modal clicking overlay
    if (modalOverlay) {
        modalOverlay.addEventListener('click', function (e) {
            if (e.target === this) {
                this.classList.remove('show');
                pendingDeleteUrl = null;
            }
        });
    }
});

// ---- HELPERS ----
function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function showAlert(inputEl, alertEl, message, type) {
    if (!alertEl) return;
    alertEl.textContent = message;
    alertEl.className = `alert-inline ${type} show`;
    if (inputEl) inputEl.classList.add('is-invalid');
}

function clearAlert(inputEl, alertEl) {
    if (!alertEl) return;
    alertEl.className = 'alert-inline';
    alertEl.textContent = '';
    if (inputEl) inputEl.classList.remove('is-invalid');
}
