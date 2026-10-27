# NewsCard

Carte d'actualité, de communiqué ou d'événement : image, catégorie, date, titre, résumé.

**Le consommateur fournit** `title`, `href`, `date` (« 26 avril 2024 », mois en toutes lettres), `category` (Actualité · Communiqué · Événement), `excerpt` (2 lignes max), `image` + `imageAlt`, ou `placeholderSrc` (`oic-filigrane.svg`) quand il n'y a pas de photo, `layout="row"` pour les listes compactes.

- Format vertical en grille sur l'accueil, `row` dans les listes et la barre latérale.
- Le titre est le seul lien de la carte.
