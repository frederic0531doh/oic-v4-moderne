// OIC — menu fixe au défilement : tout élément [data-oic-sticky] (en-tête commun, menu flottant de l'accueil)
// s'efface quand on descend sous sa hauteur, puis réapparaît fixé en haut de l'écran dès qu'on remonte.
// Revenu à sa place d'origine, il reprend sa position normale. Une cale garde la hauteur du menu
// pour que la page ne saute pas. Le menu reste visible tant qu'un sous-menu ou le menu mobile est ouvert.

const THRESHOLD = 6; // px de défilement ignorés (évite les clignotements au trackpad)

function stickyNav(nav) {
    const spacer = document.createElement('div');
    spacer.setAttribute('aria-hidden', 'true');
    spacer.hidden = true;
    nav.before(spacer);

    let lastY = window.scrollY;
    let stuck = false;

    // Sous-menu ou menu mobile ouvert et affiché (l'accordéon de la rubrique en cours est ouvert par défaut,
    // mais invisible tant que le menu mobile est fermé), ou focus clavier dans le menu.
    const isBusy = () => [...nav.querySelectorAll('details[open], .is-open')]
        .some((el) => el.getClientRects().length > 0 && !el.parentElement.closest('details:not([open])'))
        || nav.querySelector(':focus-visible') !== null;

    const unstick = () => {
        stuck = false;
        nav.classList.remove('is-stuck', 'is-hidden', 'is-anim');
        spacer.hidden = true;
    };

    const update = () => {
        const y = window.scrollY;
        const delta = y - lastY;

        if (!stuck) {
            // Le menu sort de l'écran : il devient fixe, déjà masqué (sans animation).
            if (delta > 0 && nav.getBoundingClientRect().bottom < 0) {
                spacer.style.height = `${nav.offsetHeight}px`;
                spacer.hidden = false;
                stuck = true;
                nav.classList.add('is-stuck', 'is-hidden');
                requestAnimationFrame(() => requestAnimationFrame(() => nav.classList.add('is-anim')));
            }
            lastY = y;

            return;
        }

        // Retour à l'emplacement d'origine du menu : il reprend sa place dans la page.
        if (spacer.getBoundingClientRect().top >= 0) {
            unstick();
            lastY = y;

            return;
        }

        if (Math.abs(delta) < THRESHOLD) {
            return;
        }
        nav.classList.toggle('is-hidden', delta > 0 && !isBusy());
        lastY = y;
    };

    let ticking = false;
    window.addEventListener('scroll', () => {
        if (!ticking) {
            ticking = true;
            requestAnimationFrame(() => {
                ticking = false;
                update();
            });
        }
    }, { passive: true });
    window.addEventListener('resize', () => stuck && (spacer.style.height = `${spacer.offsetHeight}px`), { passive: true });
}

export default function oicStickyNav() {
    document.querySelectorAll('[data-oic-sticky]').forEach(stickyNav);
}
