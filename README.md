# Kit d'intégration — version moderne du site OIC pour Laravel

Ce kit transforme Claude Code en intégrateur spécialisé de la **version moderne** du site de l'Office Ivoirien des Chargeurs. Il contient l'agent `oic-moderne`, ses règles, la maquette à jour (accueil moderne, en-tête, bandeau et pied de page modernes, frise verticale, article d'hommage), le thème moderne, le design system, les styles prêts à l'emploi et toutes les images, dont les 28 photos de l'hommage.

## 1. Installation

1. Décompressez et copiez le contenu **à la racine du projet Laravel** (à côté de `composer.json`). Le dossier `.claude` est masqué sur Mac et Linux : vérifiez qu'il est bien copié.
   - Si le projet a déjà un `CLAUDE.md`, ajoutez le contenu de celui du kit à la fin.
   - Si vous aviez installé le premier kit (`oic-integrateur`), vous pouvez garder les deux agents ; ce kit-ci met à jour `tokens.css` (texte blanc sur les boutons orange) et ajoute `theme-moderne.css`.
2. Ouvrez le projet dans Claude Code (terminal `claude`, ou l'extension VS Code / JetBrains).
3. Tapez `/agents` : vous devez voir **oic-moderne**.

## 2. Utilisation, dans l'ordre

1. `/oic-fondation` — styles, polices, layout moderne, en-tête / bandeau / pied de page modernes, composants Blade, configuration, routes, page de démonstration `/_oic/composants` (en local).
2. `/oic-page Accueil` — puis les autres écrans, un par un :
   1. Accueil
   2. Portail Chargeurs, SYSANEV, Ticketing, Séminaires
   3. Missions & Vision, Valeurs & Engagements, Mot du Directeur Général, Histoire, Gouvernance, Partenaires
   4. Contact, Rendez-vous, Cartographie
   5. Indicateurs clés, Observatoire, Documentation, FAQ
   6. Actualités, Article, Hommage, Espace presse, Transparence, Recrutement, Informations légales
3. Pour une retouche : « Avec l'agent oic-moderne, … ».

## 3. Contenu du kit

| Emplacement | Contenu |
| --- | --- |
| `.claude/agents/oic-moderne.md` | L'agent : construction de la version moderne, sources, effets, règles |
| `.claude/commands/` | `/oic-fondation` et `/oic-page` |
| `CLAUDE.md` | Règles du projet, lues automatiquement |
| `docs/oic/maquette/` | Accueil moderne, article d'hommage, en-tête / bandeau / pied de page (3 variantes, seule `v-moderne` est à reproduire), écrans d'origine (contenus), `themes/moderne.css`, exemple d'habillage |
| `docs/oic/design-system/` | Charte, jetons, code et fiches des 16 composants |
| `docs/oic/routes.md` | Routes, vues, formulaires, correspondance des liens |
| `docs/oic/asset-map.json` | Images de la maquette → fichiers du projet |
| `resources/css/oic/` | `tokens.css`, `components.css`, `theme-moderne.css` |
| `public/images/oic/` | Logos, motifs, photos, partenaires, certifications, `hommage/` (portrait détouré + 28 photos) |

## 4. À fournir par l'OIC

URL des plateformes (BSC, DUT, SYSANEV, Bourse de Fret, Observatoire) et branchement de la recherche « Suivi express », traductions anglaises, adresses des délégations et antennes (dont 3 manquantes), position réelle des antennes pour le schéma « Notre réseau », numéro WhatsApp, noms des directeurs, logos partenaires manquants, calendrier des séminaires, documents à télécharger, données des indicateurs, licence web Futura PT, contenu à jour de la page « Mot du Directeur Général ».
