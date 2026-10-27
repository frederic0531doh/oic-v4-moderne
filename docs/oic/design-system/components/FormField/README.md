# FormField

Champ de formulaire étiqueté : contact, inscription au séminaire, création de ticket, rendez-vous.

**Le consommateur fournit** `label`, `as` (`input` · `select` · `textarea`), `options` (select), `hint`, `error`, `required`, plus les attributs natifs (`type`, `placeholder`, `value`, `onChange`…).

- L'étiquette est toujours visible au-dessus du champ ; le placeholder ne la remplace jamais.
- Le message d'erreur dit comment corriger : « Saisissez une adresse e-mail valide, par exemple nom@entreprise.ci ».
- Contour `border-strong` (3:1), focus `focus-ring`, erreur `rouge` en 2px.
