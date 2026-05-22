import './bootstrap';
import { animate as anime } from 'animejs';

window.anime = anime;

/**
 * Zero-trust frontend validation with try-catch.
 */
document.addEventListener('DOMContentLoaded', () => {
    try {
        document.querySelectorAll('[data-validate]').forEach(form => {
            form.addEventListener('submit', function (e) {
                try {
                    if (!validateForm(this)) {
                        e.preventDefault();
                    }
                } catch (err) {
                    console.error('Validation error:', err);
                    e.preventDefault();
                }
            });

            form.querySelectorAll('input, select, textarea').forEach(field => {
                field.addEventListener('input', () => clearFieldError(field));
                field.addEventListener('blur', () => {
                    try { validateField(field); } catch (err) { /* silent */ }
                });
            });
        });
    } catch (err) {
        console.error('Failed to initialize validation:', err);
    }
});

function validateForm(form) {
    try {
        let valid = true;
        form.querySelectorAll('input, select, textarea').forEach(field => {
            if (!validateField(field)) valid = false;
        });
        return valid;
    } catch (err) {
        console.error('Form validation error:', err);
        return false;
    }
}

function validateField(field) {
    try {
        clearFieldError(field);
        const errors = [];

        if (field.required && !field.value?.trim()) {
            errors.push('Dit veld is verplicht');
        }

        if (field.type === 'email' && field.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value)) {
            errors.push('Voer een geldig e-mailadres in');
        }

        if (field.minLength > 0 && field.value?.length < field.minLength) {
            errors.push(`Minimaal ${field.minLength} tekens`);
        }

        if (field.maxLength > 0 && field.value?.length > field.maxLength) {
            errors.push(`Maximaal ${field.maxLength} tekens`);
        }

        if (field.type === 'number' && field.value) {
            const val = parseFloat(field.value);
            if (!isNaN(val)) {
                if (field.min !== '' && val < parseFloat(field.min)) {
                    errors.push(`Minimale waarde is ${field.min}`);
                }
                if (field.max !== '' && val > parseFloat(field.max)) {
                    errors.push(`Maximale waarde is ${field.max}`);
                }
            }
        }

        if (field.pattern && field.value) {
            try {
                const regex = new RegExp(field.pattern);
                if (!regex.test(field.value)) {
                    errors.push('Ongeldig formaat');
                }
            } catch (err) {
                console.warn('Invalid regex pattern:', field.pattern);
            }
        }

        if (errors.length > 0) {
            showFieldError(field, errors[0]);
            return false;
        }

        return true;
    } catch (err) {
        console.error('Field validation error:', err);
        return false;
    }
}

function showFieldError(field, message) {
    try {
        field.classList.add('is-invalid');
        const wrapper = field.closest('.field-wrapper') || field.parentElement;
        if (!wrapper) return;

        let errorEl = wrapper.querySelector('.field-error');
        if (!errorEl) {
            errorEl = document.createElement('p');
            errorEl.className = 'field-error';
            wrapper.appendChild(errorEl);
        }

        errorEl.textContent = '⚠ ' + message;

        anime({
            targets: errorEl,
            translateX: [8, 0],
            opacity: [0, 1],
            duration: 200,
            easing: 'easeOutQuad',
        });
    } catch (err) {
        console.error('Error showing field error:', err);
    }
}

function clearFieldError(field) {
    try {
        field.classList.remove('is-invalid');
        const wrapper = field.closest('.field-wrapper') || field.parentElement;
        if (!wrapper) return;
        const errorEl = wrapper.querySelector('.field-error');
        if (errorEl) errorEl.remove();
    } catch (err) {
        /* silent */
    }
}
