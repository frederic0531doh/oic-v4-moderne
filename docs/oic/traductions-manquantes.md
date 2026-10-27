# Traductions anglaises manquantes (site public, /en)

Le site public est bilingue comme la v3 : les textes français passent par `__()` et sont traduits dans
`lang/en.json` (repris de la v3) ; les contenus de `config/oic.php` et `config/oic-content.php` sont
traduits par `App\Support\Localization::translateConfig()` avec le même fichier ; les libellés d'interface
sont dans `lang/en/oic.php`.

Les textes ci-dessous **n'ont pas de traduction dans la v3** : ils restent affichés en français sous /en.
Conformément à CLAUDE.md, ils n'ont pas été traduits ici. Pour les traduire, l'OIC fournit le texte
anglais, à ajouter :

- pour un texte passé à `__()` ou un contenu de configuration : une ligne `"texte français": "English text"`
  dans `lang/en.json` (le texte français doit être recopié à l'identique, apostrophes comprises) ;
- pour une clé `oic.*` : la même clé dans `lang/en/oic.php`.

Les textes avec `:nom` contiennent une valeur calculée : garder `:nom` dans la traduction.

**88 textes distincts** à traduire (liste générée le 27/10/2026 ; à régénérer après chaque ajout).

## 1. Vues et composants (textes passés à `__()`)

| Texte français | Fichier : ligne | Clé / mécanisme |
| --- | --- | --- |
| Saisissez votre numéro de ticket, par exemple TCK-2026-0000. | `app/Http/Controllers/Site/FormController.php:52` | `__()` → lang/en.json |
| Une question sur vos opérations ? | `resources/views/components/oic/footer.blade.php:20` | `oic.footer.hook` (lang/fr/oic.php) |
| Parlons-en. | `resources/views/components/oic/footer.blade.php:20` | `oic.footer.hook_accent` (lang/fr/oic.php) |
| Plateformes en ligne 24h/7 | `resources/views/components/oic/header.blade.php:34` | `oic.header.online` (lang/fr/oic.php) |
| Navigation principale | `resources/views/components/oic/header.blade.php:46` | `oic.header.nav_label` (lang/fr/oic.php) |
| Découvrez SYSANEV | `resources/views/components/oic/header.blade.php:77` | `oic.header.cta` (lang/fr/oic.php) |
| Navigation principale | `resources/views/components/oic/header.blade.php:84` | `oic.header.nav_label` (lang/fr/oic.php) |
| Découvrez SYSANEV | `resources/views/components/oic/header.blade.php:106` | `oic.header.cta` (lang/fr/oic.php) |
| Diapositives | `resources/views/components/oic/hero.blade.php:26` | `__()` → lang/en.json |
| Ne pas remplir ce champ | `resources/views/components/oic/honeypot.blade.php:6` | `__()` → lang/en.json |
| Langue du site | `resources/views/components/oic/lang-switch.blade.php:11` | `oic.header.lang_label` (lang/fr/oic.php) |
| M. SIDIBE Issoufou, Directeur général | `resources/views/pages/about/governance.blade.php:36` | `__()` → lang/en.json |
| De la CNUCED de 1968 au lancement de SYSANEV en 2026, l’histoire de l’OIC en neuf dates. | `resources/views/pages/about/history.blade.php:34` | `__()` → lang/en.json |
| Logo :name | `resources/views/pages/about/partners.blade.php:31` | `__()` → lang/en.json |
| La candidature n’a pas été envoyée | `resources/views/pages/careers.blade.php:73` | `__()` → lang/en.json |
| Corrigez les champs signalés ci-dessous. | `resources/views/pages/careers.blade.php:73` | `__()` → lang/en.json |
| Le rendez-vous n’a pas été enregistré | `resources/views/pages/contact/appointment.blade.php:58` | `__()` → lang/en.json |
| Corrigez les champs signalés ci-dessous. | `resources/views/pages/contact/appointment.blade.php:58` | `__()` → lang/en.json |
| Le message n’a pas été envoyé | `resources/views/pages/contact/index.blade.php:73` | `__()` → lang/en.json |
| Corrigez les champs signalés ci-dessous. | `resources/views/pages/contact/index.blade.php:73` | `__()` → lang/en.json |
| Office Ivoirien des Chargeurs : le catalyseur d’une logistique nationale moderne et durable, au service des chargeurs et de la compétitivité de la Côte d’Ivoire. | `resources/views/pages/home.blade.php:13` | `__()` → lang/en.json |
| Navigation principale | `resources/views/pages/home.blade.php:39` | `oic.header.nav_label` (lang/fr/oic.php) |
| Découvrez SYSANEV | `resources/views/pages/home.blade.php:73` | `oic.header.cta` (lang/fr/oic.php) |
| Découvrez SYSANEV | `resources/views/pages/home.blade.php:101` | `oic.header.cta` (lang/fr/oic.php) |
| Découvrir l'OIC | `resources/views/pages/home.blade.php:124` | `__()` → lang/en.json |
| Suivi express | `resources/views/pages/home.blade.php:142` | `__()` → lang/en.json |
| Plateformes en ligne 24h/7 | `resources/views/pages/home.blade.php:143` | `oic.header.online` (lang/fr/oic.php) |
| Où en est votre cargaison ? | `resources/views/pages/home.blade.php:145` | `__()` → lang/en.json |
| Type de document | `resources/views/pages/home.blade.php:146` | `__()` → lang/en.json |
| Lancer la recherche | `resources/views/pages/home.blade.php:160` | `__()` → lang/en.json |
| Recherche de démonstration : le branchement aux plateformes BSC, DUT et SYSANEV reste à définir avec l'OIC. | `resources/views/pages/home.blade.php:163` | `__()` → lang/en.json |
| En mémoire de M. Issoufou SIDIBÉ | `resources/views/pages/home.blade.php:173` | `__()` → lang/en.json |
| Voir l'hommage | `resources/views/pages/home.blade.php:175` | `__()` → lang/en.json |
| Domaines d'intervention | `resources/views/pages/home.blade.php:180` | `__()` → lang/en.json |
| 01 — Services en ligne | `resources/views/pages/home.blade.php:195` | `__()` → lang/en.json |
| Toute votre chaîne logistique, | `resources/views/pages/home.blade.php:196` | `__()` → lang/en.json |
| digitalisée. | `resources/views/pages/home.blade.php:196` | `__()` → lang/en.json |
| Nouveau · depuis le 19 mai 2026 | `resources/views/pages/home.blade.php:207` | `__()` → lang/en.json |
| Système d'Analyse et d'Évaluation des Opérations d'Importation : prévision, évaluation des risques douaniers, simulation du coût total. | `resources/views/pages/home.blade.php:211` | `__()` → lang/en.json |
| Coût total d'importation | `resources/views/pages/home.blade.php:213` | `__()` → lang/en.json |
| Aperçu illustratif | `resources/views/pages/home.blade.php:213` | `__()` → lang/en.json |
| 02 — Notre réseau | `resources/views/pages/home.blade.php:262` | `__()` → lang/en.json |
| Aux côtés des chargeurs, sur tout le territoire. | `resources/views/pages/home.blade.php:263` | `__()` → lang/en.json |
| Route, rail et mer : l'OIC accompagne les chargeurs du port jusqu'aux frontières, depuis Abidjan et ses implantations régionales. | `resources/views/pages/home.blade.php:264` | `__()` → lang/en.json |
| siège à Abidjan | `resources/views/pages/home.blade.php:268` | `__()` → lang/en.json |
| délégations régionales | `resources/views/pages/home.blade.php:272` | `__()` → lang/en.json |
| Schéma du réseau OIC : siège d'Abidjan, délégations de San Pedro et Bouaké, antennes reliées par la route, le rail et la mer | `resources/views/pages/home.blade.php:288` | `__()` → lang/en.json |
| Siège · Zone portuaire | `resources/views/pages/home.blade.php:310` | `__()` → lang/en.json |
| Schéma indicatif : la position des :count antennes sera reprise de la Cartographie OIC. | `resources/views/pages/home.blade.php:325` | `__()` → lang/en.json |
| Depuis | `resources/views/pages/home.blade.php:336` | `__()` → lang/en.json |
| depuis le 28 mars 2024 | `resources/views/pages/home.blade.php:343` | `__()` → lang/en.json |
| Certifications AFNOR | `resources/views/pages/home.blade.php:346` | `__()` → lang/en.json |
| ISO 9001 (qualité) et ISO 27001 (sécurité de l'information) | `resources/views/pages/home.blade.php:351` | `__()` → lang/en.json |
| Nos engagements | `resources/views/pages/home.blade.php:352` | `__()` → lang/en.json |
| 03 — En mémoire de notre Directeur Général | `resources/views/pages/home.blade.php:367` | `__()` → lang/en.json |
| « L'OIC s'est engagé dans une perspective nouvelle : être le catalyseur d'une logistique nationale moderne et durable au service des chargeurs. » | `resources/views/pages/home.blade.php:368` | `__()` → lang/en.json |
| Voir l'hommage | `resources/views/pages/home.blade.php:371` | `__()` → lang/en.json |
| 04 — Actualités | `resources/views/pages/home.blade.php:383` | `__()` → lang/en.json |
| Besoin d'accompagnement pour vos opérations ? | `resources/views/pages/home.blade.php:439` | `__()` → lang/en.json |
| Hommage à Monsieur Issoufou SIDIBÉ | `resources/views/pages/news/tribute.blade.php:12` | `__()` → lang/en.json |
| Hommage | `resources/views/pages/news/tribute.blade.php:34` | `__()` → lang/en.json |
| Hommage | `resources/views/pages/news/tribute.blade.php:37` | `__()` → lang/en.json |
| :count photos | `resources/views/pages/news/tribute.blade.php:38` | `__()` → lang/en.json |
| Les obsèques en images | `resources/views/pages/news/tribute.blade.php:64` | `__()` → lang/en.json |
| Cliquez sur une photo pour l'agrandir | `resources/views/pages/news/tribute.blade.php:65` | `__()` → lang/en.json |
| Agrandir la photo :number sur :count des obsèques de M. Issoufou SIDIBÉ | `resources/views/pages/news/tribute.blade.php:71` | `__()` → lang/en.json |
| Visionneuse de photos | `resources/views/pages/news/tribute.blade.php:90` | `__()` → lang/en.json |
| Obsèques de M. Issoufou SIDIBÉ, photo :number sur :count | `resources/views/pages/news/tribute.blade.php:91` | `__()` → lang/en.json |
| Photo précédente | `resources/views/pages/news/tribute.blade.php:93` | `__()` → lang/en.json |
| Photo suivante | `resources/views/pages/news/tribute.blade.php:95` | `__()` → lang/en.json |
| Fermer | `resources/views/pages/news/tribute.blade.php:96` | `__()` → lang/en.json |
| Le contenu de cette page sera repris de la maquette lors de son intégration. | `resources/views/pages/partials/pending.blade.php:12` | `oic.placeholder.text` (lang/fr/oic.php) |
| Le ticket n’a pas été envoyé | `resources/views/pages/services/ticketing.blade.php:51` | `__()` → lang/en.json |
| Corrigez les champs signalés ci-dessous. | `resources/views/pages/services/ticketing.blade.php:51` | `__()` → lang/en.json |
| Le signalement n’a pas été envoyé | `resources/views/pages/transparency.blade.php:79` | `__()` → lang/en.json |
| Corrigez les champs signalés ci-dessous. | `resources/views/pages/transparency.blade.php:79` | `__()` → lang/en.json |

## 2. Contenus de configuration (`config/oic.php`, `config/oic-content.php`)

| Texte français | Fichier : ligne | Clé / mécanisme |
| --- | --- | --- |
| Données | `config/oic.php` | `oic.menu.3.short` |
| Le catalyseur d’une logistique nationale moderne et durable | `config/oic-content.php` | `oic-content.home.slides.0.title` |
| Au service des chargeurs et de la compétitivité de la Côte d’Ivoire. | `config/oic-content.php` | `oic-content.home.slides.0.subtitle` |
| Numéro de BSC | `config/oic-content.php` | `oic-content.home.tracks.0.field` |
| Ex. BSC-2026-000000 | `config/oic-content.php` | `oic-content.home.tracks.0.placeholder` |
| Numéro de DUT | `config/oic-content.php` | `oic-content.home.tracks.1.field` |
| Ex. DUT-2026-000000 | `config/oic-content.php` | `oic-content.home.tracks.1.placeholder` |
| Ex. TCK-000000 | `config/oic-content.php` | `oic-content.home.tracks.2.placeholder` |
| 1 siège · :delegations délégations · :antennas antennes | `config/oic-content.php` | `oic-content.home.ticker.5` |
| Accéder | `config/oic-content.php` | `oic-content.home.services.2.cta` |
| Séminaires, ateliers et colloques. | `config/oic-content.php` | `oic-content.home.services.3.text` |
| Calendrier | `config/oic-content.php` | `oic-content.home.services.3.cta` |
| Créez une demande et suivez son traitement. | `config/oic-content.php` | `oic-content.home.services.4.text` |
| Haie d’honneur lors des obsèques de M. Issoufou SIDIBÉ | `config/oic-content.php` | `oic-content.home.tribute_news.alt` |
| Hommage | `config/oic-content.php` | `oic-content.home.tribute_news.cat` |
| Octobre 2026 | `config/oic-content.php` | `oic-content.home.tribute_news.date` |
| Hommage à Monsieur Issoufou SIDIBÉ, Directeur Général de l’OIC | `config/oic-content.php` | `oic-content.home.tribute_news.title` |
| L’OIC rend hommage à son Directeur Général à travers les images des différentes étapes de ses obsèques. | `config/oic-content.php` | `oic-content.home.tribute_news.text` |
| :named antennes sont nommées ; les :unnamed dernières restent à préciser, ainsi que les adresses et horaires de chaque site. | `config/oic-content.php` | `oic-content.map.note` |
| Octobre 2026 | `config/oic-content.php` | `oic-content.tribute.date` |
| Hommage à Monsieur Issoufou SIDIBÉ, Directeur Général de l'OIC | `config/oic-content.php` | `oic-content.tribute.title` |
| Portrait de M. Issoufou SIDIBÉ, Directeur Général de l'OIC | `config/oic-content.php` | `oic-content.tribute.portrait_alt` |
| L’Office Ivoirien des Chargeurs (OIC) rend hommage à son Directeur Général, Monsieur Issoufou SIDIBÉ, à travers les images des différentes étapes de ses obsèques. | `config/oic-content.php` | `oic-content.tribute.lead` |
| De la cérémonie de levée de corps, tenue le 21 octobre 2026 à la mosquée de la Riviera 3, à Abidjan, à la prière mortuaire suivie de la haie d’honneur, le 23 octobre à Daloa, ces moments ont été marqués par le recueillement et de nombreux témoignages d’hommage. | `config/oic-content.php` | `oic-content.tribute.paragraphs.0` |
| L’OIC s’incline devant la mémoire du défunt et renouvelle ses sincères condoléances à sa famille, à ses proches et à l’ensemble de ses collaborateurs. | `config/oic-content.php` | `oic-content.tribute.paragraphs.1` |
| « À jamais dans nos cœurs » | `config/oic-content.php` | `oic-content.tribute.closing_quote` |

## 3. Traductions reprises de la v3 sous une forme voisine (à valider par l'OIC)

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

## 4. Textes identiques dans les deux langues (aucune traduction nécessaire, sauf avis contraire de l'OIC)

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

## 5. Contenus en base (administration)

Les actualités et les séminaires ont une « Version anglaise » saisie dans l'administration
(/admin/actualites, /admin/seminaires). Un champ anglais vide affiche le français. Les contenus initiaux
reçoivent les traductions de la v3 au moment du seeding (`Localization::knownTranslations()`).
