import './bootstrap';
import flatpickr from "flatpickr";



document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.flatpickr').forEach(el => flatpickr(el));
});
