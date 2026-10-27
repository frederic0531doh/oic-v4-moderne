{{--
    Onglets en pastille des écrans intérieurs (Portail Chargeurs, Ticketing) — équivalent Alpine de
    this.state.tab / pick() des maquettes. À inclure dans @push('scripts').
    Usage : x-data="oicTabs('num', ['num', 'ter'], 'pc')" ; boutons id="<prefixe>-tab-<clé>", panneaux id="<prefixe>-panel-<clé>".
    Clavier (motif ARIA « tabs ») : flèches gauche / droite, Début, Fin.
--}}
@once
<script>
    document.addEventListener('alpine:init', () => {
        window.Alpine.data('oicTabs', (initial, keys, prefix) => ({
            tab: initial,
            keys,
            pick(key, focus = false) {
                this.tab = key;
                if (focus) this.$nextTick(() => document.getElementById(prefix + '-tab-' + key)?.focus());
            },
            move(step) {
                const i = this.keys.indexOf(this.tab);
                this.pick(this.keys[(i + step + this.keys.length) % this.keys.length], true);
            },
        }));
    });
</script>
@endonce
