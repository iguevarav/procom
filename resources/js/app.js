import { Modal } from '@tabler/core';
import '../../public/js/catalogos.js';

document.querySelectorAll('[data-confirm]').forEach(form => {
    form.addEventListener('submit', event => {
        if (! window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});
document.querySelectorAll('[data-password-toggle]').forEach(button => {
    button.addEventListener('click', () => {
        const input = document.getElementById(button.dataset.passwordToggle);
        const visible = input.type === 'password';
        input.type = visible ? 'text' : 'password';
        button.textContent = visible ? 'Ocultar' : 'Mostrar';
        button.setAttribute('aria-pressed', String(visible));
    });
});
document.querySelectorAll('[data-open-on-error]').forEach(element => Modal.getOrCreateInstance(element).show());
