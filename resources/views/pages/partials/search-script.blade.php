{{--
    Recherche dans une liste (Centre de documentation, FAQ) — filtrage pendant la saisie. À inclure dans @push('scripts').
    Usage : x-data="oicSearch(requete, elements, filtre)" ;
    - elements : [{ group, text }] où « text » est déjà normalisé côté serveur (minuscules, sans accents) ;
    - filtre (facultatif) : fonction (element) => booléen appliquée quand la recherche est vide (onglet courant, par exemple).
    shows(i) indique si l'élément i est affiché ; count donne le nombre d'éléments affichés.
    Sans JavaScript, le contrôleur applique les mêmes règles (paramètre ?q=).
--}}
@once
<script>
    document.addEventListener('alpine:init', () => {
        window.Alpine.data('oicSearch', (initial, items, filter = null, searchAll = false) => ({
            q: initial,
            items,
            normalize(text) {
                return String(text).normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/[’‘]/g, "'").toLowerCase().replace(/\s+/g, ' ').trim();
            },
            shows(i) {
                const item = this.items[i];
                const needle = this.normalize(this.q);
                if (needle === '') return filter ? filter(item) : true;
                if (! item.text.includes(needle)) return false;
                return searchAll || ! filter ? true : filter(item);
            },
            get count() {
                return this.items.filter((item, i) => this.shows(i)).length;
            },
        }));
    });
</script>
@endonce
