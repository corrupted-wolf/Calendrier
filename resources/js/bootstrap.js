import axios from 'axios';
window.axios = axios;

// Permet aux requêtes Axios de se comporter comme des requêtes AJAX Laravel.
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
