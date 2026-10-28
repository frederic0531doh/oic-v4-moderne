# Traductions anglaises manquantes (site public, /en)

Le site public est bilingue comme la v3 : les textes français passent par `__()` et sont traduits dans
`lang/en.json` (repris de la v3) ; les contenus de `config/oic.php` et `config/oic-content.php` sont
traduits par `App\Support\Localization::translateConfig()` avec le même fichier ; les libellés d'interface
sont dans `lang/en/oic.php`.

Les textes de la maquette moderne absents de la v3 (88 textes, liste du 27/10/2026) ont reçu le 28/10/2026
une **traduction proposée, à valider par l'OIC** : la page /en s'affiche désormais entièrement en anglais.

Où les trouver pour les relire ou les corriger :

- textes passés à `__()` et contenus de configuration : entrées ajoutées à la fin de `lang/en.json`
  (de « Diapositives » à « « À jamais dans nos cœurs » ») ;
- clés `oic.*` : `lang/en/oic.php`, lignes commentées « traductions proposées, à valider par l'OIC »
  (`header.online`, `nav_label`, `lang_label`, `cta`, `close_menu`, `footer.hook`, `footer.hook_accent`,
  `placeholder.text`) ;
- actualités et séminaires déjà en base : version anglaise complétée depuis `lang/en.json` par la migration
  `2026_10_28_090000_fill_missing_translations_of_articles_and_seminars` ; elle se modifie ensuite dans
  l'administration (formulaire « Version anglaise »).

Le libellé court du menu « Données » n'est volontairement pas traduit : en /en, le libellé complet de la v3
« Data & Statistics » est affiché (voir section 1).

Pour remplacer une traduction proposée par celle de l'OIC : modifier la valeur anglaise dans `lang/en.json`
(le texte français, à gauche, doit rester identique, apostrophes comprises) ou dans `lang/en/oic.php`.
Les textes avec `:nom` contiennent une valeur calculée : garder `:nom` dans la traduction.

## 1. Traductions reprises de la v3 sous une forme voisine (à valider par l'OIC)

Ces textes de la maquette moderne n'existent pas mot pour mot dans la v3 ; la traduction affichée en /en
est celle de la v3 pour le message équivalent. Elle est à confirmer, ou à remplacer par une traduction fournie.

| Texte français (v4) | Clé | Traduction affichée (v3) |
| --- | --- | --- |
| Message envoyé / Candidature envoyée / Signalement transmis | `oic.forms.contact_sent_title`, `career_sent_title`, `ethics_sent_title` | Request sent (v3 `forms.sent_title`) |
| Merci. Votre message a bien été transmis sous le numéro :reference. Un accusé de réception vous a été adressé par e-mail. | `oic.forms.contact_sent` | v3 `forms.sent` (« Thank you. Your request has been sent under number :reference… ») |
| Merci. Votre candidature a bien été transmise sous le numéro :reference. … | `oic.forms.career_sent` | v3 `forms.sent` |
| Rendez-vous confirmé. Une confirmation et un rappel vous seront envoyés. Numéro de référence : :reference. | `oic.forms.appointment_confirmed` | v3 `forms.sent_appointment` (sans mention du rappel) |
| Votre signalement a bien été transmis au Comité d’éthique sous le numéro :reference. … | `oic.forms.ethics_sent` | v3 `forms.sent_ethics` |
| Votre ticket :reference a été créé / Un accusé de réception vous a été envoyé par e-mail. Conservez ce numéro pour suivre votre demande. | `oic.forms.ticket_created_title`, `ticket_created` | v3 `forms.sent_ticket`, coupé en deux phrases |
| Certifié ISO 9001 et ISO 27001 par AFNOR Certification | `oic.footer.certified` | v3 « ISO 9001 and ISO 27001 certified » + « by AFNOR Certification » |
| © 2026 Office Ivoirien des Chargeurs (OIC) · SA au capital de 752 740 000 FCFA | `oic.footer.legal` | début de la mention v3 (sans « · ISO 9001 and ISO 27001 certified ») |
| (nouvel onglet) | `oic.common.new_tab` | v3 « (new tab) » |
| Données (menu court de l'en-tête) | `config('oic.menu.3.short')` | en /en, le libellé complet traduit est affiché : « Data & Statistics » |
| Messages d'erreur des formulaires (« Le champ « :attribute » est obligatoire. »…) | `App\Http\Requests\Oic\OicFormRequest::messages()` | messages anglais de Laravel + `lang/en/validation.php` (v3) ; les messages propres au rendez-vous et aux séminaires (« Choisissez l’une des dates proposées. »…) sont remplacés par les messages génériques anglais |

Chiffres du réseau : la v3 indique « 21 antennes ». Ses traductions ont été reprises avec **23 antennes**
(fait de la v4) ou avec les valeurs calculées à partir des implantations (`:delegations`, `:antennas`), par
exemple « Un siège, :delegations délégations régionales et :antennas antennes à votre service. » →
« A head office, :delegations regional delegations and :antennas branches at your service. » (9 entrées
ajoutées à la fin de `lang/en.json`).

Variantes typographiques ajoutées à `lang/en.json` (même texte que la v3 à l'apostrophe près) :
« M. SIDIBE Issoufou, Directeur Général de l'OIC », « Directeur Général de l'Office Ivoirien des Chargeurs »,
« Une plateforme unique d'information sur la chaîne logistique ivoirienne. » ; messages « Aucun document /
Aucune question / Aucune actualité ne correspond à votre recherche. » repris de la v3 (`lang/en/oic.php`, « search »).

## 2. Textes identiques dans les deux langues (aucune traduction nécessaire, sauf avis contraire de l'OIC)

Noms propres, sigles, chiffres, dates et noms de fichiers : affichés tels quels en /en.

| Texte français | Fichier : ligne | Clé / mécanisme |
| --- | --- | --- |
| Office Ivoirien des Chargeurs | `resources/views/components/oic/footer.blade.php:28` | `oic.footer.logo_alt` (lang/fr/oic.php) |
| AFAQ ISO 9001 | `resources/views/components/oic/footer.blade.php:31` | `oic.footer.iso9001_alt` (lang/fr/oic.php) |
| AFAQ ISO 27001 | `resources/views/components/oic/footer.blade.php:32` | `oic.footer.iso27001_alt` (lang/fr/oic.php) |
| Menu | `resources/views/components/oic/header.blade.php:82` | `oic.header.menu` (lang/fr/oic.php) |
| Office Ivoirien des Chargeurs | `resources/views/components/oic/page-head.blade.php:35` | `oic.page_head.badge` (lang/fr/oic.php) |
| Office Ivoirien des Chargeurs | `resources/views/layouts/oic-moderne.blade.php:17` | `oic.site_name` (lang/fr/oic.php) |
| M. SIDIBE Issoufou | `resources/views/pages/about/dg.blade.php:23` | `__()` → lang/en.json |
| SGS | `resources/views/pages/about/partners.blade.php:49` | `__()` → lang/en.json |
| COCCYX | `resources/views/pages/about/partners.blade.php:50` | `__()` → lang/en.json |
| WhatsApp | `resources/views/pages/contact/index.blade.php:46` | `__()` → lang/en.json |
| sites | `resources/views/pages/contact/map.blade.php:79` | `oic.map.site_plural` (lang/fr/oic.php) |
| site | `resources/views/pages/contact/map.blade.php:79` | `oic.map.site_singular` (lang/fr/oic.php) |
| sites | `resources/views/pages/contact/map.blade.php:79` | `oic.map.site_plural` (lang/fr/oic.php) |
| site | `resources/views/pages/contact/map.blade.php:79` | `oic.map.site_singular` (lang/fr/oic.php) |
| Menu | `resources/views/pages/home.blade.php:79` | `oic.header.menu` (lang/fr/oic.php) |
| , Directeur Général de l'OIC (1964 – 2026) · « À jamais dans nos cœurs » | `resources/views/pages/home.blade.php:173` | `__()` → lang/en.json |
| Abidjan | `resources/views/pages/home.blade.php:309` | `__()` → lang/en.json |
| Bouaké | `resources/views/pages/home.blade.php:315` | `__()` → lang/en.json |
| San Pedro | `resources/views/pages/home.blade.php:321` | `__()` → lang/en.json |
| AFAQ ISO 9001 | `resources/views/pages/home.blade.php:348` | `__()` → lang/en.json |
| AFAQ ISO 27001 | `resources/views/pages/home.blade.php:349` | `__()` → lang/en.json |
| M. SIDIBE Issoufou | `resources/views/pages/home.blade.php:369` | `__()` → lang/en.json |
| PDF | `resources/views/pages/press.blade.php:26` | `__()` → lang/en.json |
| documents | `resources/views/pages/resources/docs.blade.php:51` | `oic.search.document_plural` (lang/fr/oic.php) |
| document | `resources/views/pages/resources/docs.blade.php:51` | `oic.search.document_singular` (lang/fr/oic.php) |
| documents | `resources/views/pages/resources/docs.blade.php:51` | `oic.search.document_plural` (lang/fr/oic.php) |
| document | `resources/views/pages/resources/docs.blade.php:51` | `oic.search.document_singular` (lang/fr/oic.php) |
| TCK-2026-0000 | `resources/views/pages/services/ticketing.blade.php:84` | `__()` → lang/en.json |
| PDF | `resources/views/pages/transparency.blade.php:34` | `__()` → lang/en.json |
| 26 | `config/oic-content.php` | `oic-content.history.stats.1.value` |
| 42 | `config/oic-content.php` | `oic-content.history.stats.2.value` |
| 2 | `config/oic-content.php` | `oic-content.history.stats.3.value` |
| Hugues N’CHO | `config/oic-content.php` | `oic-content.governance.directions.0.director` |
| COULIBALY Drissa | `config/oic-content.php` | `oic-content.governance.directions.1.director` |
| Amara TRAORE | `config/oic-content.php` | `oic-content.governance.directions.2.director` |
| Nelly C. ROLAND | `config/oic-content.php` | `oic-content.governance.directions.3.director` |
| SANOGO Amoudou | `config/oic-content.php` | `oic-content.governance.directions.4.director` |
| Letto Iny PALE epse YAO | `config/oic-content.php` | `oic-content.governance.directions.5.director` |
| Abidjan – Ouagadougou | `config/oic-content.php` | `oic-content.indicators.modes.2.rows.1` |
| Abidjan – Bamako | `config/oic-content.php` | `oic-content.indicators.modes.2.rows.2` |
| San Pedro – Bamako | `config/oic-content.php` | `oic-content.indicators.modes.2.rows.3` |
| [—] | `config/oic-content.php` | `oic-content.indicators.placeholder_value` |
| 20/08/1964 — 14/10/2026 | `config/oic-content.php` | `oic-content.tribute.dates` |
| DG SIDIBE ISSOUFOU | `config/oic-content.php` | `oic-content.tribute.closing_name` |
| DSI | `config/oic-content.php` | `oic-content.careers.offers.0.direction` |
| Abidjan | `config/oic-content.php` | `oic-content.careers.offers.0.place` |
| DOPPL | `config/oic-content.php` | `oic-content.careers.offers.1.direction` |
| Abidjan | `config/oic-content.php` | `oic-content.careers.offers.1.place` |
| DACCSL | `config/oic-content.php` | `oic-content.careers.offers.2.direction` |
| San Pedro | `config/oic-content.php` | `oic-content.careers.offers.2.place` |
| Abidjan | `config/oic-content.php` | `oic-content.careers.offers.3.place` |

## 3. Contenus en base (administration)

Les actualités et les séminaires ont une « Version anglaise » saisie dans l'administration
(/admin/actualites, /admin/seminaires). Un champ anglais vide affiche le français. Les contenus initiaux
reçoivent les traductions de la v3 au moment du seeding (`Localization::knownTranslations()`).
