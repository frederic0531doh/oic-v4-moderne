// OIC — version moderne : comportements Alpine.js des vues Blade (layout oic-moderne).
// Les pages déclarent leurs composants sur « alpine:init » avant ce module (chargé en différé).
import Alpine from 'alpinejs';
import oicMap from './oic-map';
import oicVideo from './oic-video';

window.Alpine = Alpine;

// Lecteur vidéo (x-oic.video) : enregistré avant Alpine.start().
Alpine.data('oicVideo', oicVideo);
// Carte de la Cartographie (Leaflet chargé à la demande, dans un fichier séparé).
Alpine.data('oicMap', oicMap);

Alpine.start();
