// OIC — version moderne : comportements Alpine.js des vues Blade (layout oic-moderne).
// Les pages déclarent leurs composants sur « alpine:init » avant ce module (chargé en différé).
import Alpine from 'alpinejs';
import oicCursor from './oic-cursor';
import oicMap from './oic-map';
import oicStickyNav from './oic-sticky-nav';
import oicVideo from './oic-video';

window.Alpine = Alpine;

// Lecteur vidéo (x-oic.video) : enregistré avant Alpine.start().
Alpine.data('oicVideo', oicVideo);
// Carte de la Cartographie (Leaflet chargé à la demande, dans un fichier séparé).
Alpine.data('oicMap', oicMap);

Alpine.start();

// Curseur personnalisé (souris uniquement) : bleu sur fond clair, blanc sur fond sombre.
oicCursor();
// Menu masqué en descendant, fixé en haut de l'écran en remontant.
oicStickyNav();
