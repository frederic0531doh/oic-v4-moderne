Design system du site internet et de l'application de l'**Office Ivoirien des Chargeurs (OIC)**, construit sur la charte graphique officielle. Il s'applique à toutes les pages de l'arborescence : Accueil, À propos, Services, Données & Statistiques, Ressources, Contact & Support, et au pied de page.

> « En terme de design, il y a selon moi deux choses essentielles : la simplicité et la clarté. » — citation retenue par la charte. Chaque écran doit pouvoir s'en réclamer.

## Contenu et ton

- **Langue** : français par défaut, version anglaise via le sélecteur FR/EN. Vouvoiement institutionnel : « nous vous invitons à prendre contact avec… ».
- **Le nom** : « Office Ivoirien des Chargeurs (OIC) » à la première mention, puis « l'OIC ». Majuscule à chaque mot sauf « des ». Dans une URL, tout en minuscules : `https://www.oic.ci`.
- **Les sigles** sont développés la première fois : Bordereau de Suivi de Cargaison (BSC), Document Unique de Transport (DUT).
- **Titres** en minuscules avec majuscule initiale (« Nos services », « Mot du Directeur Général »). Les capitales sont réservées aux onglets de menu (`nav`), aux surtitres (`eyebrow`) et aux citations (`Quote`).
- **Typographie française** : espace avant `: ; ? !`, guillemets « », virgule décimale (« 12,4 »), espace des milliers (« 1 250 »), dates en toutes lettres (« 26 avril 2024 »), heures « 22 h ».
- **Accroche de référence** : « L'OIC, catalyseur d'une logistique nationale moderne et durable, au service des chargeurs et de la compétitivité de la Côte d'Ivoire. »
- Pas d'emoji. Pas de chiffres non sourcés.

## Couleurs

La palette principale de la charte est **Bleu `bleu`, Vert `vert`, Orange `orange`, Blanc `blanc`** ; « elles doivent toutes être utilisées de façon pertinente » et toujours au service de la lisibilité du logo.

| Rôle | Token | Règle |
|---|---|---|
| Couleur de marque | `bleu` #065495 | Barre de navigation, boutons `primary`, titres (`ink-heading`), liens. |
| Fonds pleins | `bleu-nuit` #21468B | Pied de page, citations, bandeaux chiffres clés (`surface-inverse`) ; texte `on-inverse`. |
| Accent | `orange` #F27E2F | Un seul bouton `accent` par écran (texte `on-accent` noir), filets, surlignage du surtitre. |
| Drapeau | `orange` + `vert` | `FlagLine` uniquement, en écho à la vague du logo. |
| Fonds de section | `surface`, `surface-alt`, `bleu-brume` | Alterner blanc et `surface-alt` ; `bleu-brume` pour les puces de sigle et les filigranes. |
| Texte | `ink` (noir), `ink-muted` (`gris`) | Corps de texte et texte secondaire. |

- **Jamais de texte `orange` ou `vert` sur fond clair** : 2.69:1 et 3.22:1. Utiliser `orange-texte` et `vert-texte` (ajouts web conformes WCAG AA).
- **Jamais de texte blanc sur `orange` ou `vert`.**
- Les statuts (`Badge`, `Notice`) se lisent par un mot et une icône, jamais par la couleur seule.
- Correspondances print (charte) : bleu Pantone P 104-16 C · CMJN 100/75/11/1 ; vert P 151-8 C · 76/11/100/1 ; orange P 27-8 C · 0/63/100/0.

## Typographie

- **Futura** (`display`) pour les titres et sous-titres — c'est la police recommandée par la charte. Gras pour le mot fort, léger pour la suite : `SectionTitle`.
- **Futura Condensed** (`condensed`) Medium pour les onglets (`nav`) et surtitres (`eyebrow`), ExtraBold pour les chiffres (`stat`).
- **Montserrat** (`body`) pour le texte courant — c'est la police de mise en page de la charte elle-même.
- Futura est une police commerciale : en production, servez Futura PT (Adobe Fonts ou licence web). En attendant, les piles de polices basculent sur **Jost** (titres) et **Barlow Condensed** (libellés), chargées depuis Google Fonts, avec la même graisse.
- « Ne chargez pas la grille et n'utilisez pas trop de tailles différentes » : on s'en tient à l'échelle `display` → `caption`. Texte courant `body` 16/26, longueur de ligne `measure`.

## Mise en page et espacements

- Grille de 12 colonnes, contenu centré dans `container-max` (1200px), gouttières `space-6`, marges mobiles `space-4`.
- Sections : padding vertical `space-16` sur ordinateur, `space-12` sur mobile ; `space-24` pour les bandeaux pleins.
- En-tête `header-height` : logo à gauche, barre pilule `bleu` (`NavBar`) avec **6 onglets maximum**.
- Rayons : `radius-sm` champs et badges, `radius-md` boutons et cartes d'actualité, `radius-lg` cartes de service et slider (l'arrondi des pictos et du rabat d'enveloppe de la charte), `radius-pill` navigation et puces.
- Ombres discrètes teintées de bleu (`shadow-sm` → `shadow-lg`) ; **jamais d'ombre sur le logo**.
- Mouvement : transitions de 200 ms `ease-out` sur couleurs et ombres ; slider en fondu, sans parallaxe. Respecter `prefers-reduced-motion`.
- Focus : contour 2px `focus-ring` (`focus-ring-inverse` sur fond bleu), décalé de 2px, sur tous les éléments interactifs.

## Logo

- Utiliser uniquement les fichiers vectoriels du groupe **Logos**. Le logo « ne doit être ni déformé, ni amputé, ni penché » et ne doit pas être redessiné.
- **Zone de sécurité** : un espace libre égal à X (la hauteur des lettres « geurs » de « Chargeurs ») tout autour.
- **Taille minimale** : 60 px de large à l'écran (`logo-min-web`), 20 mm à l'impression.
- `oic-logo.svg` (quadrichromie) sur fond blanc ou clair ; `oic-logo-blanc.svg` sur `bleu-nuit` ; `oic-logo-noir.svg` quand la couleur n'est pas disponible.
- Interdits de la charte : modifier les couleurs ou les proportions, effacer un élément, pivoter, empiéter sur la zone de sécurité, ajouter une ombre portée, déformer, changer la typographie, couper le logo.

## Imagerie et motifs

- **Photos réelles** de la chaîne logistique ivoirienne : ports d'Abidjan et de San Pedro, porte-conteneurs, camions, entrepôts, équipes de l'OIC. Lumière naturelle, sujets nets. Le slider pose son texte sur un bandeau `bleu-nuit` translucide.
- **Photo en cercle** avec arcs blancs (`CircleFrame`) pour les visuels d'accroche, comme les visuels réseaux sociaux de la charte (« + 40 ans au service des opérateurs économiques de la chaîne des transports »).
- **Motif transports** (`motif-transports.svg`, version blanche sur fond bleu) : en fond de slider sans photo, de bandeau ou de page d'erreur, à faible opacité.
- **Filigrane** (`oic-filigrane.svg`) : le « O » aux pictogrammes, en très grand et à fond perdu, comme sur la papeterie ; aussi en vignette d'actualité sans photo.

## Iconographie

- Icônes d'interface au trait 2px du jeu **Lucide** (`Icon`) : la charte ne définit pas d'icônes d'interface, Lucide est retenu pour s'accorder au dessin au trait du motif transports. Tailles 16 / 20 / 24, en `bleu` sur fond clair, `blanc` sur fond bleu.
- Les services sont identifiés par leur **sigle** (BSC, DUT, FRET) dans une puce `bleu-brume`, pas par des illustrations.
- Pas d'emoji ni d'icônes en couleur pleine.

## Composants

`NavBar`, `Hero`, `SectionTitle`, `ServiceCard`, `NewsCard`, `StatTile`, `Timeline`, `CircleFrame`, `Quote`, `Notice`, `FormField`, `Button`, `Badge`, `Icon`, `FlagLine`, `Footer`. Chacun a sa fiche avec les données à fournir et ses règles d'usage.
