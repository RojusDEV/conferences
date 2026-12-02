import './bootstrap';
import flatpickr from 'flatpickr';
import { Lithuanian } from 'flatpickr/dist/l10n/lt.js';

document.addEventListener('DOMContentLoaded', () => {
    // Date picker for conference date fields
    document.querySelectorAll('.js-datepicker').forEach((element) => {
        flatpickr(element, {
            dateFormat: 'Y-m-d',
            locale: Lithuanian,
        });
    });

    // Delete confirmation modal
    const modal = document.getElementById('delete-modal');

    if (!modal) {
        return;
    }

    const deleteForm = document.getElementById('delete-form');

    document.querySelectorAll('.js-delete-button').forEach((button) => {
        button.addEventListener('click', () => {
            deleteForm.action = button.dataset.action;
            modal.classList.replace('hidden', 'flex');
        });
    });

    document.querySelectorAll('.js-modal-close').forEach((button) => {
        button.addEventListener('click', () => {
            modal.classList.replace('flex', 'hidden');
        });
    });
});
