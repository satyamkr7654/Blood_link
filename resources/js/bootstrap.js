import axios from 'axios';

// FIX: bootstrap.js was empty - Axios and CSRF setup were missing
// Bina CSRF token ke POST requests fail ho jaati hain (419 error)
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Automatically set CSRF token from Laravel meta tag
const token = document.head.querySelector('meta[name="csrf-token"]');
if (token) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = token.content;
}
