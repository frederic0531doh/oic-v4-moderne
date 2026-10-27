/**
 * Administration OIC : Bootstrap 5 (menus déroulants, alertes) et AdminLTE v4 (barre latérale, cartes).
 */
import * as bootstrap from 'bootstrap';
import 'admin-lte';

window.bootstrap = bootstrap;

/**
 * Confirmation avant les actions destructives (formulaires portant data-confirm).
 */
document.addEventListener('submit', (event) => {
    const message = event.target.dataset?.confirm;

    if (message && ! window.confirm(message)) {
        event.preventDefault();
    }
});
