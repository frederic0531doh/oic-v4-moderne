# Plan du site OIC — écrans, routes et vues

Chaque écran de la maquette (`docs/oic/maquette/<Fichier>.dc.html`) devient une route Laravel nommée et une vue Blade. Les URL sont en français ; la version anglaise utilise le préfixe `/en` (même nom de route, suffixe `.en` ou middleware de langue, au choix du projet).

| Rubrique | Écran | Source maquette | Route (URL) | Nom de route | Vue Blade |
| --- | --- | --- | --- | --- | --- |
| Accueil | Accueil (version moderne) | `AccueilModerne.dc.html` | `/` | `home` | `pages/home.blade.php` |
| À propos | Missions & Vision | `Missions.dc.html` | `/a-propos/missions-vision` | `about.missions` | `pages/about/missions.blade.php` |
| À propos | Valeurs & Engagements | `Valeurs.dc.html` | `/a-propos/valeurs-engagements` | `about.values` | `pages/about/values.blade.php` |
| À propos | Mot du Directeur Général | `MotDG.dc.html` | `/a-propos/mot-du-directeur-general` | `about.dg` | `pages/about/dg.blade.php` |
| À propos | Histoire & Chiffres clés | `Histoire.dc.html` | `/a-propos/histoire-chiffres-cles` | `about.history` | `pages/about/history.blade.php` |
| À propos | Gouvernance & Équipe dirigeante | `Gouvernance.dc.html` | `/a-propos/gouvernance` | `about.governance` | `pages/about/governance.blade.php` |
| À propos | Partenaires & Institutions | `Partenaires.dc.html` | `/a-propos/partenaires` | `about.partners` | `pages/about/partners.blade.php` |
| Services | Portail Chargeurs | `PortailChargeurs.dc.html` | `/services/portail-chargeurs` | `services.portal` | `pages/services/portal.blade.php` |
| Services | SYSANEV | `Sysanev.dc.html` | `/services/sysanev` | `services.sysanev` | `pages/services/sysanev.blade.php` |
| Services | Séminaires & formations | `Seminaires.dc.html` | `/services/seminaires` | `services.seminars` | `pages/services/seminars.blade.php` |
| Services | Ticketing & Support | `Ticketing.dc.html` | `/services/ticketing` | `services.ticketing` | `pages/services/ticketing.blade.php` |
| Données | Indicateurs clés | `Indicateurs.dc.html` | `/donnees/indicateurs-cles` | `data.indicators` | `pages/data/indicators.blade.php` |
| Données | Observatoire logistique | `Observatoire.dc.html` | `/donnees/observatoire` | `data.observatory` | `pages/data/observatory.blade.php` |
| Ressources | Centre de documentation | `Documentation.dc.html` | `/ressources/documentation` | `resources.docs` | `pages/resources/docs.blade.php` |
| Ressources | FAQ & Tutoriels | `Faq.dc.html` | `/ressources/faq` | `resources.faq` | `pages/resources/faq.blade.php` |
| Contact | Nous contacter | `Contact.dc.html` | `/contact` | `contact.index` | `pages/contact/index.blade.php` |
| Contact | Rendez-vous en ligne | `RendezVous.dc.html` | `/contact/rendez-vous` | `contact.appointment` | `pages/contact/appointment.blade.php` |
| Contact | Cartographie OIC | `Cartographie.dc.html` | `/contact/cartographie` | `contact.map` | `pages/contact/map.blade.php` |
| Pied de page | Actualités | `Actualites.dc.html` | `/actualites` | `news.index` | `pages/news/index.blade.php` |
| Pied de page | Article | `Article.dc.html` | `/actualites/{slug}` | `news.show` | `pages/news/show.blade.php` |
| Pied de page | Hommage à M. Issoufou SIDIBÉ | `ArticleHommage.dc.html` | `/actualites/hommage-issoufou-sidibe` | `news.tribute` | `pages/news/tribute.blade.php` |
| Pied de page | Espace presse | `Presse.dc.html` | `/espace-presse` | `press` | `pages/press.blade.php` |
| Pied de page | Transparence | `Transparence.dc.html` | `/transparence` | `transparency` | `pages/transparency.blade.php` |
| Pied de page | Recrutement | `Recrutement.dc.html` | `/recrutement` | `careers` | `pages/careers.blade.php` |
| Pied de page | Informations légales | `Legal.dc.html` | `/informations-legales/{section?}` | `legal` | `pages/legal.blade.php` |

## Éléments communs

| Source maquette | Composant Blade |
| --- | --- |
| `Header.dc.html`, bloc `v-moderne` (barre utilitaire, menu déroulant, FR · EN, « Découvrez SYSANEV », prop `active`) | `components/oic/header.blade.php` (prop `active`) |
| `PageHead.dc.html`, bloc `v-moderne` (fond sombre animé, fil d'Ariane en pastilles, titre, chapeau, photo arrondie) | `components/oic/page-head.blade.php` |
| `Footer.dc.html`, bloc `v-moderne` (accroche, certifications, colonnes de liens) | `components/oic/footer.blade.php` |

## Version moderne : comment lire les sources

- L'accueil moderne est `AccueilModerne.dc.html` (l'ancien `Main.dc.html` n'est plus la référence).
- Chaque écran intérieur moderne = l'écran d'origine du tableau ci-dessus, affiché dans le conteneur `.th-moderne` (voir `maquette/_exemple-habillage-moderne.dc.html`) : même contenu, habillage `theme-moderne.css`.
- En-tête, bandeau de page et pied de page : ne reproduire que le bloc `v-moderne` de `Header.dc.html`, `PageHead.dc.html`, `Footer.dc.html`.
- Déclarer la route `news.tribute` avant `news.show` pour qu'elle ne soit pas captée par `{slug}`.

## Liens dans la maquette

Dans les sources modernes, `Moderne-<Écran>.dc.html` correspond au même écran que `<Écran>.dc.html` (ex. `Moderne-Missions.dc.html` → `route('about.missions')`), `AccueilModerne.dc.html` → `route('home')` et `Moderne-ArticleHommage.dc.html` → `route('news.tribute')`.

Dans les sources, un lien `href="Missions.dc.html"` correspond à `route('about.missions')`. Remplacez chaque `*.dc.html` par la route du tableau ci-dessus. Les liens `href="#"` marqués ↗ pointent vers des plateformes externes (BSC, DUT, SYSANEV, Bourse de Fret, Observatoire) : leurs URL réelles sont à mettre dans `config/oic.php` (clé `platforms`).

## Formulaires (méthode POST)

| Formulaire | Écrans | Route POST | Champs |
| --- | --- | --- | --- |
| Contact | Accueil, Nous contacter | `contact.store` | nom, raison_sociale, email, telephone, objet, message, consentement |
| Ticket | Ticketing | `tickets.store` + `tickets.track` (GET `?numero=`) | service, type, nom, email, reference, telephone, description, consentement |
| Rendez-vous | Rendez-vous | `appointments.store` | objet, site, date, creneau, nom, entreprise, email, telephone |
| Inscription séminaire | Séminaires | `seminars.register` | session_id, nom, entreprise, profil, email, telephone |
| Signalement éthique | Transparence | `ethics.store` | anonyme, nom, contact, nature, description, piece_jointe (PDF/image ≤ 5 Mo) |
| Candidature | Recrutement | `careers.apply` | nom, email, domaine, contrat, cv (PDF ≤ 5 Mo), lettre |
