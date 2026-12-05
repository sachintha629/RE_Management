/**
 * CeylonNest Real Estate — Progressive UI Enhancements
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile navigation drawer toggle
    const mobileToggle = document.querySelector('[data-mobile-toggle]');
    const navCollapsible = document.querySelector('[data-nav-collapsible]');
    if (mobileToggle && navCollapsible) {
        mobileToggle.addEventListener('click', () => {
            const expanded = navCollapsible.classList.toggle('is-open');
            mobileToggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        });
    }

    // 2. Dismissible status flash banners
    document.querySelectorAll('[data-dismiss-alert]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const alertBox = btn.closest('.alert');
            if (alertBox) {
                alertBox.remove();
            }
        });
    });

    // 3. Password visibility toggle buttons
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = document.getElementById(targetId);
            if (!input) return;

            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = 'Hide';
            } else {
                input.type = 'password';
                btn.textContent = 'Show';
            }
        });
    });

    // 4. Demo account quick-fill on Login page
    document.querySelectorAll('[data-demo-email]').forEach((pill) => {
        pill.addEventListener('click', () => {
            const emailInput = document.getElementById('email');
            const passInput = document.getElementById('password');
            if (emailInput && passInput) {
                emailInput.value = pill.getAttribute('data-demo-email') || '';
                passInput.value = pill.getAttribute('data-demo-password') || '';
                emailInput.focus();
            }
        });
    });

    // 5. Live Property Image Upload Preview
    const imageInput = document.querySelector('[data-image-input]');
    const previewContainer = document.querySelector('[data-image-preview-wrap]');
    const previewImg = document.querySelector('[data-image-preview]');
    const previewMeta = document.querySelector('[data-image-meta]');

    if (imageInput && previewContainer && previewImg) {
        imageInput.addEventListener('change', (event) => {
            const file = event.target.files && event.target.files[0];
            if (!file) return;

            if (!file.type.startsWith('image/')) {
                if (previewMeta) {
                    previewMeta.textContent = 'Please choose a valid JPG, PNG, or WebP image file.';
                }
                return;
            }

            const reader = new FileReader();
            reader.onload = (e) => {
                previewImg.src = e.target.result;
                previewContainer.classList.remove('is-hidden');
                if (previewMeta) {
                    const sizeKb = (file.size / 1024).toFixed(1);
                    previewMeta.textContent = `Selected: ${file.name} (${sizeKb} KB)`;
                }
            };
            reader.readAsDataURL(file);
        });
    }

    // 6. Accessible Delete Confirmation Modal (Section 2.8)
    const modal = document.getElementById('delete-confirm-modal');
    const modalTitleSpan = document.getElementById('delete-modal-property-title');
    const confirmDeleteBtn = document.getElementById('delete-modal-confirm-btn');
    const cancelDeleteBtns = document.querySelectorAll('[data-close-delete-modal]');
    let pendingDeleteForm = null;

    document.querySelectorAll('form[data-delete-form]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (form.dataset.confirmed === 'true') {
                return;
            }

            event.preventDefault();
            const propTitle = form.getAttribute('data-property-title') || 'this property listing';

            if (modal && confirmDeleteBtn) {
                pendingDeleteForm = form;
                if (modalTitleSpan) {
                    modalTitleSpan.textContent = propTitle;
                }
                modal.classList.add('is-open');
                confirmDeleteBtn.focus();
            } else if (window.confirm(`Are you sure you want to permanently delete "${propTitle}"?`)) {
                form.dataset.confirmed = 'true';
                form.submit();
            }
        });
    });

    if (confirmDeleteBtn) {
        confirmDeleteBtn.addEventListener('click', () => {
            if (pendingDeleteForm) {
                pendingDeleteForm.dataset.confirmed = 'true';
                pendingDeleteForm.submit();
            }
        });
    }

    cancelDeleteBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            if (modal) {
                modal.classList.remove('is-open');
            }
            pendingDeleteForm = null;
        });
    });

    if (modal) {
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                modal.classList.remove('is-open');
                pendingDeleteForm = null;
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && modal.classList.contains('is-open')) {
                modal.classList.remove('is-open');
                pendingDeleteForm = null;
            }
        });
    }
});
