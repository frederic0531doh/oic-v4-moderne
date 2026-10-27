/**
 * Carte interactive de la Cartographie OIC (Leaflet + fond OpenStreetMap), reprise de la v3
 * (oic-v3/resources/js/oic-map.js) et adaptée à la version moderne.
 *
 * Composant Alpine imbriqué dans les données de la page : il lit `tab` (filtre, composant oicTabs)
 * et `picked` (site choisi dans la liste) des composants parents, et les met à jour au clic sur un marqueur.
 * Leaflet et ses styles ne sont chargés qu'à l'affichage de la carte (import dynamique : fichier séparé).
 * Les objets Leaflet restent hors de l'état réactif d'Alpine (les proxys les cassent).
 * Couleur des marqueurs : site.color, variable CSS fournie par App\Enums\SiteType::mapColor().
 */

const ivoryCoastCenter = [7.54, -5.55];

function directionsUrl(destination, origin = null) {
    const from = origin ? `${origin[0]},${origin[1]}` : '';

    return `https://www.openstreetmap.org/directions?route=${encodeURIComponent(`${from};${destination[0]},${destination[1]}`)}`;
}

export default (sites, labels) => {
    let leaflet = null;
    let map = null;
    let userMarker = null;
    let userPosition = null;
    const markers = new Map();

    function popupContent(site) {
        const wrapper = document.createElement('div');
        wrapper.className = 'oic-map__popup';

        const type = document.createElement('span');
        type.className = 'caption';
        type.textContent = site.label;

        const name = document.createElement('strong');
        name.textContent = site.name;

        const info = document.createElement('span');
        info.className = 'caption';
        info.textContent = site.info;

        const link = document.createElement('a');
        link.href = directionsUrl(site.position, userPosition);
        link.target = '_blank';
        link.rel = 'noopener';
        link.textContent = `${labels.directions} ↗`;

        const hint = document.createElement('span');
        hint.className = 'oic-sr';
        hint.textContent = ` ${labels.newTab}`;
        link.append(hint);

        wrapper.append(type, name, info, link);

        return wrapper;
    }

    return {
        ready: false,
        locating: false,
        geoMessage: '',

        shows(type) {
            return this.tab === 'tous' || this.tab === type;
        },

        async init() {
            const [{ default: L }] = await Promise.all([
                import('leaflet'),
                import('leaflet/dist/leaflet.css'),
                import('../css/oic/map.css'),
            ]);
            leaflet = L;

            const styles = getComputedStyle(document.documentElement);

            map = L.map(this.$refs.canvas, { scrollWheelZoom: false }).setView(ivoryCoastCenter, 7);
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
            }).addTo(map);

            sites.filter((site) => site.position).forEach((site) => {
                const marker = L.circleMarker(site.position, {
                    radius: site.type === 'siege' ? 10 : 7,
                    color: '#fff',
                    weight: 2,
                    fillColor: styles.getPropertyValue(site.color ?? '--bleu').trim() || '#065495',
                    fillOpacity: 1,
                });
                marker.bindTooltip(site.name);
                marker.bindPopup(() => popupContent(site));
                marker.on('click', () => {
                    this.picked = site.name;
                });
                markers.set(site.name, { marker, site });
            });

            // La carte est créée masquée : elle doit recalculer sa taille une fois affichée.
            this.ready = true;
            await this.$nextTick();
            map.invalidateSize();
            this.refresh();
            this.$watch('tab', () => this.refresh());
            this.$watch('picked', (name) => this.focus(name));
        },

        refresh() {
            const visible = [];

            markers.forEach(({ marker, site }) => {
                if (this.shows(site.type)) {
                    marker.addTo(map);
                    visible.push(marker.getLatLng());
                } else {
                    marker.remove();
                }
            });

            if (visible.length > 1) {
                map.fitBounds(leaflet.latLngBounds(visible), { padding: [32, 32], maxZoom: 9 });
            } else if (visible.length === 1) {
                map.setView(visible[0], 11);
            }
        },

        focus(name) {
            const entry = markers.get(name);

            if (! map || ! entry) {
                return;
            }

            map.flyTo(entry.marker.getLatLng(), Math.max(map.getZoom(), 10), { duration: 0.6 });
            entry.marker.openPopup();
        },

        locate() {
            if (! navigator.geolocation) {
                this.geoMessage = labels.geoUnavailable;

                return;
            }

            this.locating = true;
            this.geoMessage = '';

            navigator.geolocation.getCurrentPosition(
                ({ coords }) => {
                    this.locating = false;
                    userPosition = [coords.latitude, coords.longitude];

                    // Pastille blanche cerclée : ne se confond avec aucun type de site.
                    userMarker?.remove();
                    userMarker = leaflet.circleMarker(userPosition, {
                        radius: 8,
                        color: getComputedStyle(document.documentElement).getPropertyValue('--bleu-nuit').trim() || '#21468B',
                        weight: 4,
                        fillColor: '#fff',
                        fillOpacity: 1,
                    }).bindTooltip(labels.you).addTo(map);

                    map.flyTo(userPosition, 10, { duration: 0.6 });
                },
                () => {
                    this.locating = false;
                    this.geoMessage = labels.geoDenied;
                },
                { enableHighAccuracy: false, timeout: 10000 },
            );
        },
    };
};
