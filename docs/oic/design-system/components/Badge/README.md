# Badge

Étiquette de statut pour les déclarations BSC/DUT, les tickets et les notifications.

**Le consommateur fournit** `children` (« DUT · Traité ») et `tone` : `info` (bleu, en cours), `succes` (`vert-texte`), `attente` (`orange-texte`), `danger` (`rouge`), `neutre` (`gris`). L'icône par défaut se retire avec `icon={false}`.

- Le statut se lit toujours par le mot ET l'icône, jamais par la couleur seule.
- Pas de badge plein orange ou vert : les teintes de la charte ne passent pas en texte, on utilise leurs versions `-texte`.
