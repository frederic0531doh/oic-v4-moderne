# Hero

Slider de la page d'accueil : grande photo plein cadre, titre `display` posé sur un bandeau `bleu-nuit` translucide en bas à gauche, puces de navigation entre diapositives.

**Le consommateur fournit** `title`, `subtitle`, `eyebrow`, `actions` ou `children` (des `Button`), `image` (URL de la photo) ou à défaut `patternSrc` (`motif-transports-blanc.svg` sur fond `bleu-nuit`), `slides` (nombre de diapositives) et `current` ; avec `onSelect(index)` le slider devient contrôlé : la page change elle-même `image` et `title` à chaque diapositive (défilement automatique conseillé : 6 s).

- Photos réelles des activités de l'OIC : ports d'Abidjan et de San Pedro, camions, entrepôts, équipes au travail. Pas d'images génériques de bourse ou de bureaux.
- Une seule phrase forte par diapositive, reprise du positionnement : « L'OIC, catalyseur d'une logistique nationale moderne et durable ».
- Le bandeau translucide garantit la lisibilité du texte blanc quelle que soit la photo.
