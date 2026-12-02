'use strict';

let errorId = 0;

function validationMessage(field) {
    const state = field.validity;
    const form = field.form;

    if (field.name === 'title' && field.minLength > 0) {
    const length = field.value.trim().length;

    if (length === 0) {
        return 'Введіть назву туру.';
    }

    if (length < field.minLength) {
        return 'Назва повинна містити щонайменше 3 символи.';
    }

    if (length > field.maxLength) {
        return 'Назва не може перевищувати 255 символів.';
    }
}
    if (state.badInput) return 'Введіть коректне значення.';
    if (state.valueMissing) return 'Це поле є обов’язковим.';
    if (state.typeMismatch) return 'Введіть коректні дані для цього поля.';
    if (state.tooShort) return `Мінімальна довжина — ${field.minLength} символів.`;
    if (state.tooLong) return `Максимальна довжина — ${field.maxLength} символів.`;
    if (state.rangeUnderflow) return `Мінімальне значення — ${field.min}.`;
    if (state.rangeOverflow) return `Максимальне значення — ${field.max}.`;
    if (state.stepMismatch) return `Допустимий крок значення — ${field.step || 1}.`;
    if (state.patternMismatch) return 'Значення не відповідає необхідному формату.';
    if (!state.valid) return field.validationMessage;

    if (field.name === 'password_confirmation') {
        const password = form.elements.namedItem('password');

        if (password && field.value !== password.value) {
            return 'Паролі не збігаються.';
        }
    }

    if (field.name === 'available_places' && field.value !== '') {
        const capacity = form.elements.namedItem('capacity');

        if (
            capacity?.value &&
            capacity.validity.valid &&
            Number(field.value) > Number(capacity.value)
        ) {
            return 'Доступних місць не може бути більше за загальну місткість.';
        }
    }

    if (field.name === 'paid_at' && !field.value) {
        const status = form.elements.namedItem('status');

        if (['paid', 'refunded'].includes(status?.value)) {
            return 'Вкажіть дату та час оплати.';
        }
    }

    return '';
}

function feedbackFor(field) {
    const next = field.nextElementSibling;

    return next?.classList.contains('invalid-feedback')
        ? next
        : null;
}

function clearError(field) {
    const feedback = feedbackFor(field);

    if (feedback?.id) {
        const ids = (field.getAttribute('aria-describedby') || '')
            .split(/\s+/)
            .filter(id => id && id !== feedback.id);

        if (ids.length) {
            field.setAttribute('aria-describedby', ids.join(' '));
        } else {
            field.removeAttribute('aria-describedby');
        }
    }

    feedback?.remove();

    field.classList.remove('is-invalid');
    field.removeAttribute('aria-invalid');
}

function showError(field, message) {
    clearError(field);

    const feedback = document.createElement('div');

    feedback.className = 'invalid-feedback d-block';
    feedback.id = `client-validation-${++errorId}`;
    feedback.dataset.clientValidation = 'true';
    feedback.textContent = message;

    field.insertAdjacentElement('afterend', feedback);
    field.classList.add('is-invalid');
    field.setAttribute('aria-invalid', 'true');

    const ids = (field.getAttribute('aria-describedby') || '')
        .split(/\s+/)
        .filter(Boolean);

    field.setAttribute(
        'aria-describedby',
        [...ids, feedback.id].join(' ')
    );
}

function validateField(field) {
    const message = validationMessage(field);

    if (message) {
        showError(field, message);
    } else if (feedbackFor(field)?.dataset.clientValidation) {
        clearError(field);
    }

    return !message;
}

for (const form of document.forms) {
    const fields = [...form.elements].filter(field =>
        field.name &&
        field.willValidate &&
        field.matches(
            'input:not([type="submit"]):not([type="button"]):not([type="reset"]), select, textarea'
        )
    );

    if (!fields.length) continue;

    form.noValidate = true;

    let attempted = false;

    form.addEventListener('submit', event => {
        attempted = true;

        let firstInvalid = null;

        for (const field of fields) {
            if (!validateField(field) && !firstInvalid) {
                firstInvalid = field;
            }
        }

        if (firstInvalid) {
            event.preventDefault();
            firstInvalid.focus();
        }
    });

    const dependencies = {
        password: 'password_confirmation',
        capacity: 'available_places',
        status: 'paid_at',
    };

    function onEdit(event) {
        const field = event.target;

        if (!fields.includes(field)) return;

        clearError(field);

        if (attempted) {
            validateField(field);

            const dependent = fields.find(
                item => item.name === dependencies[field.name]
            );

            if (dependent) {
                validateField(dependent);
            }
        }
    }

    form.addEventListener('input', onEdit);
    form.addEventListener('change', onEdit);
}