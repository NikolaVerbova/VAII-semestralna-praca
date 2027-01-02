'use strict';

/** Vráti text chyby pre pole formulára, prázdny reťazec znamená, že je v poriadku. */
function fieldError(field) {
    const value = field.value.trim();
    // pri nečíselnom vstupe v type="number" je value prázdne, preto sa pýtame prehliadača
    if (field.validity.badInput) return 'Zadajte číslo.';
    if (value === '') return field.required ? 'Toto pole je povinné.' : '';
    if (field.minLength > 0 && field.value.length < field.minLength) {
        return `Zadajte aspoň ${field.minLength} znakov.`;
    }
    if (field.type === 'number') {
        const number = Number(value);
        if (!Number.isInteger(number) || number < Number(field.min) || number > Number(field.max)) {
            return `Zadajte celé číslo od ${field.min} do ${field.max}.`;
        }
    }
    return '';
}

/** Zobrazí alebo skryje chybu pod poľom. */
function validateField(field) {
    const message = fieldError(field);
    const wrapper = field.closest('.field');
    let note = wrapper.querySelector('.field-error');
    if (!note) {
        note = document.createElement('span');
        note.className = 'field-error';
        wrapper.append(note);
    }
    note.textContent = message;
    field.setAttribute('aria-invalid', String(message !== ''));
    return message === '';
}

for (const form of document.querySelectorAll('form[data-validate]')) {
    const fields = [...form.querySelectorAll('.field input, .field select, .field textarea')]
        .filter((field) => !field.disabled);

    form.addEventListener('submit', (event) => {
        const invalid = fields.filter((field) => !validateField(field));
        if (invalid.length > 0) {
            event.preventDefault();
            invalid[0].focus();
        }
    });
    for (const field of fields) {
        field.addEventListener('change', () => validateField(field));
    }
}
