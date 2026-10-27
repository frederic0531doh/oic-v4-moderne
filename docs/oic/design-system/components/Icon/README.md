# Icon

Pictogrammes d'interface au trait (jeu Lucide, licence ISC), cohérents avec les pictos au trait du motif transports de la charte.

**Le consommateur fournit** `name` (voir `Icon.names`), `size` (20 par défaut), et `label` quand l'icône porte seule un sens (sinon elle est masquée aux lecteurs d'écran). La couleur suit `currentColor`.

- Trait 2px, extrémités arrondies ; tailles 16 / 20 / 24.
- En `bleu` sur fond clair, en `blanc` sur fond bleu. Une icône seule qui porte un sens doit tenir 3:1 — donc jamais `orange` ou `vert` sur blanc pour une icône d'état : utiliser `orange-texte` / `vert-texte`.
