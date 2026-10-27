# NavBar

En-tête du site : logo officiel, les 6 onglets de l'arborescence en capitales `nav`, et un méga-menu par onglet — intro de la rubrique, liens avec une ligne de description, encart mis en avant sur `bleu-nuit`. À droite : recherche, sélecteur FR/EN, bouton d'accès optionnel.

**Le consommateur fournit** `logoSrc` (`assets/Logos/oic-logo.svg`), `items` : `[{label, href?, active?, title?, description?, children?: [{label, href?, description?, external?}], featured?: {eyebrow?, title, text?, cta?, href?, external?}}]`, `lang` (`'FR'` | `'EN'`), `cta` `{label, href, external?}`, `homeHref`, `variant` (`'mega'` par défaut, `'pilule'` pour l'ancienne barre bleue arrondie de la maquette Hypnose).

- 6 onglets maximum (Accueil, À propos, Services, Données & Statistiques, Ressources, Contact & Support).
- L'onglet actif et celui ouvert passent en `bleu` avec le filet drapeau (orange sur vert) en soulignement.
- Une description d'une ligne par lien ; un seul encart `featured` par onglet, réservé à une nouveauté (SYSANEV).
- Les liens vers des plateformes externes (SYSANEV, Observatoire, BSC, DUT, Bourse de Fret) portent `external: true`.
- Sous 1180px de large, le menu se replie derrière un bouton menu et les rubriques s'ouvrent en accordéon.
- Logo jamais sous 60px de large.
