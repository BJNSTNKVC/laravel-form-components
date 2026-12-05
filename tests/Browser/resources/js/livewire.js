import checkbox from './components/checkbox.js';
import email from './components/email.js';
import input from './components/input.js';
import password from './components/password.js';
import radio from './components/radio.js';
import search from './components/search.js';
import select from './components/select.js';

document.addEventListener('alpine:init', () => {
    window.Alpine.data('form_checkbox', checkbox);
    window.Alpine.data('form_email', email);
    window.Alpine.data('form_input', input);
    window.Alpine.data('form_password', password);
    window.Alpine.data('form_radio', radio);
    window.Alpine.data('form_search', search);
    window.Alpine.data('form_select', select);
});
