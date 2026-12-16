<?php

/*
|--------------------------------------------------------------------------
| Site oic.ci — contenus de la version moderne
|--------------------------------------------------------------------------
|
| Listes reprises à l'identique de renderVals() des écrans de la maquette
| (docs/oic/maquette/*.dc.html), en attendant les modèles Eloquent.
| Liens : noms de routes (docs/oic/routes.md) ; images : chemins sous
| public/ (docs/oic/asset-map.json).
|
*/

return [

    // AccueilModerne.dc.html
    'home' => [

        // Bandeau plein écran : 8 diapositives. D'abord l'actualité SYSANEV à San Pedro (article repris de l'AIP,
        // database/seeders/data/actualites-ajoutees.php), puis une par offre de l'OIC (SYSANEV, DUT, BSC, Bourse de Fret,
        // parcs de stationnement, services logistiques, séminaires de formation) ; textes repris du Portail Chargeurs
        // (« portal » ci-dessous) et de la page Séminaires & formations.
        // :delegations et :antennas restent disponibles dans « subtitle » (chiffres du réseau, HomeController).
        'slides' => [
            [
                'image' => 'images/oic/photos/sysanev-sensibilisation-san-pedro.jpg',
                'eyebrow' => 'Actualité · San Pedro',
                'title' => 'Le SYSANEV présenté aux opérateurs économiques de San Pedro',
                'subtitle' => 'L’OIC a présenté sa plateforme d’anticipation des coûts et des risques d’importation aux acteurs privés et publics de San Pedro.',
                'cta' => 'Lire l’article',
                'route' => 'news.show',
                'params' => ['slug' => 'sysanev-presente-aux-operateurs-economiques-de-san-pedro'],
            ],
            [
                'image' => 'images/oic/photos/sysanev-donnees.jpg',
                'eyebrow' => 'Nouveau · SYSANEV',
                'title' => 'Anticipez et maîtrisez le coût de vos importations',
                'subtitle' => 'Système d’Analyse et d’Évaluation des Opérations d’Importation.',
                'cta' => 'Découvrir SYSANEV',
                'route' => 'services.sysanev',
            ],
            [
                'image' => 'images/oic/photos/dut-camion-conteneur.jpg',
                'eyebrow' => 'DUT',
                'title' => 'Document Unique de Transport',
                'subtitle' => 'Suivi du transport routier de marchandises, en vigueur depuis 2018.',
                'cta' => 'Éditer un DUT',
                'route' => 'services.portal',
            ],
            [
                'image' => 'images/oic/photos/port-grue.jpg',
                'eyebrow' => 'BSC',
                'title' => 'Bordereau de Suivi des Cargaisons',
                'subtitle' => 'Traçabilité des marchandises à l’import et à l’export, arrimée au GUCE.',
                'cta' => 'Accéder au BSC',
                'route' => 'services.portal',
            ],
            [
                'image' => 'images/oic/photos/convoi-savane.jpg',
                'eyebrow' => 'Bourse de Fret',
                'title' => 'Chargeurs et transporteurs routiers, mis en relation',
                'subtitle' => 'Trouvez un transporteur ou du fret en quelques clics.',
                'cta' => 'Portail Chargeurs',
                'route' => 'services.portal',
            ],
            [
                'image' => 'images/oic/photos/parc-stationnement-camions.jpg',
                'eyebrow' => 'Parcs de stationnement',
                'title' => 'Parcs de stationnement des camions',
                'subtitle' => 'Dans les zones portuaires d’Abidjan et de San Pedro, ils fluidifient les axes routiers et offrent des espaces de repos aux équipages.',
                'cta' => 'Voir sur la carte',
                'route' => 'contact.map',
            ],
            [
                'image' => 'images/oic/photos/abidjan-multimodal.jpg',
                'eyebrow' => 'Services logistiques',
                'title' => 'Aux côtés des chargeurs sur toute la chaîne des transports',
                'subtitle' => 'Entrepôt réel sous douane, transit, escorte et géolocalisation des convois.',
                'cta' => 'Découvrir nos services',
                'route' => 'services.portal',
            ],
            [
                // Même photo que l'en-tête de la page Séminaires & formations.
                'image' => 'images/oic/photos/seminaire-formation.jpg',
                'eyebrow' => 'Séminaires & formations',
                'title' => 'Séminaires de formation',
                'subtitle' => 'L’OIC encadre les chargeurs et renforce leurs capacités par la formation continue, des ateliers et des colloques sur le commerce international, la logistique et le management.',
                'cta' => 'Voir le calendrier',
                'route' => 'services.seminars',
            ],
        ],

        // Carte « Suivi express » (tableau « trackDefs »).
        'tracks' => [
            ['label' => 'BSC', 'title' => 'Où en est votre cargaison ?', 'field' => 'Numéro de BSC', 'placeholder' => 'Ex. BSC-2026-000000'],
            ['label' => 'DUT', 'title' => 'Où en est votre document ?', 'field' => 'Numéro de DUT', 'placeholder' => 'Ex. DUT-2026-000000'],
            ['label' => 'Ticket', 'title' => 'Où en est votre demande ?', 'field' => 'Numéro de ticket', 'placeholder' => 'Ex. TCK-000000'],
        ],

        // Bandeau défilant (tableau « ticker »).
        'ticker' => [
            'Bordereau de Suivi des Cargaisons',
            'Document Unique de Transport',
            'SYSANEV',
            'Bourse de Fret',
            'Route · Rail · Mer',
            // :delegations et :antennas : chiffres du réseau calculés à partir des implantations (HomeController).
            '1 siège · :delegations délégations · :antennas antennes',
            'Certifié ISO 9001 et ISO 27001',
            'Séminaires & formations',
            'Observatoire logistique',
        ],

        // Mosaïque des services (hors tuile SYSANEV). « icon » : doc, truck, link, cap, help.
        'services' => [
            ['sigle' => 'BSC', 'title' => 'Bordereau de Suivi des Cargaisons', 'text' => 'Traçabilité des marchandises à l’import et à l’export, arrimée au GUCE.', 'cta' => 'Accéder au BSC', 'route' => 'services.portal', 'span' => 'span 2', 'icon' => 'ship'],
            ['sigle' => 'DUT', 'title' => 'Document Unique de Transport', 'text' => 'Suivi du transport routier de marchandises, en vigueur depuis 2018.', 'cta' => 'Éditer un DUT', 'route' => 'services.portal', 'span' => 'span 2', 'icon' => 'doc'],
            ['sigle' => 'FRET', 'title' => 'Bourse de Fret', 'text' => 'Mise en relation des chargeurs et des transporteurs routiers.', 'cta' => 'Accéder', 'route' => 'services.portal', 'span' => 'span 1', 'icon' => 'link'],
            ['sigle' => 'FORM', 'title' => 'Séminaires & formations', 'text' => 'Séminaires, ateliers et colloques.', 'cta' => 'Calendrier', 'route' => 'services.seminars', 'span' => 'span 1', 'icon' => 'cap'],
            ['sigle' => 'AIDE', 'title' => 'Ticketing & Support', 'text' => 'Créez une demande et suivez son traitement.', 'cta' => 'Créer un ticket', 'route' => 'services.ticketing', 'span' => 'span 2', 'icon' => 'help'],
        ],

        // Schéma « Notre réseau » : positions indicatives des 23 points d'antenne de la maquette (tableau « pts »).
        // À remplacer par les positions de la Cartographie OIC.
        'antennas' => [
            [200, 250], [230, 300], [260, 330], [300, 300], [360, 320], [390, 270], [420, 230], [350, 230],
            [230, 210], [190, 180], [330, 120], [380, 150], [430, 180], [180, 330], [160, 260], [120, 200],
            [90, 160], [250, 120], [310, 70], [200, 90], [440, 300], [410, 360], [230, 370],
        ],

        // Actualités « À la une » : l'hommage en premier (page dédiée, hors administration), puis les articles placés
        // sur l'accueil dans l'administration (OicNews::home(), positions 1 à 3), dans la limite des 3 cartes de la maquette.
        'tribute_news' => ['route' => 'news.tribute', 'image' => 'images/oic/hommage/obseques-03.jpg', 'alt' => 'Haie d’honneur lors des obsèques de M. Issoufou SIDIBÉ', 'cat' => 'Hommage', 'date' => 'Octobre 2026', 'title' => 'Hommage à Monsieur Issoufou SIDIBÉ, Directeur Général de l’OIC', 'text' => 'L’OIC rend hommage à son Directeur Général à travers les images des différentes étapes de ses obsèques.'],
    ],

    // PortailChargeurs.dc.html
    'portal' => [

        // Onglet « Offres numériques » (tableau « digital ») ; « platform » = clé de config('oic.platforms').
        'digital' => [
            [
                'id' => 'bsc',
                'sigle' => 'BSC',
                'title' => 'Bordereau de Suivi des Cargaisons',
                'image' => 'images/oic/photos/port-grue.jpg',
                'since' => 'Arrimé au GUCE depuis le 18 septembre 2020',
                'text' => 'Outil électronique de traçabilité des marchandises en provenance et à destination de la Côte d’Ivoire, qui facilite et anticipe la procédure de dédouanement.',
                'points' => ['Collecte de données pour les statistiques d’import et d’export', 'Fenêtre « Navire-équipage » : sûreté et sécurité des marchandises et du navire', 'Obtention en ligne, 24h/7'],
                'cta' => 'Accéder au BSC en ligne',
                'platform' => 'bsc',
            ],
            [
                'id' => 'dut',
                'sigle' => 'DUT',
                'title' => 'Document Unique de Transport',
                'image' => 'images/oic/photos/dut-camion-conteneur.jpg',
                'since' => 'En vigueur depuis le 1er juin 2018',
                'text' => 'Outil de suivi du trafic routier de marchandises, il remplace la lettre de voiture nationale, internationale et la feuille de route.',
                'points' => ['Traçabilité du voyage et matérialisation du contrat', 'Sécurisation des relations entre transporteur et affréteur', 'Statistiques sur le trafic de marchandises et de camions'],
                'cta' => 'Éditer un DUT',
                'platform' => 'dut',
            ],
            [
                'id' => 'bourse-fret',
                'sigle' => 'FRET',
                'title' => 'Bourse de Fret électronique',
                'image' => 'images/oic/photos/convoi-savane.jpg',
                'since' => 'Projet de l’OIC',
                'text' => 'Plateforme de mise en relation des chargeurs et des transporteurs routiers pour une gestion rationnelle du fret.',
                'points' => ['Offres de fret et capacités de transport', 'Mise en relation chargeurs et transporteurs', '[Fonctionnalités détaillées à confirmer]'],
                'cta' => 'Accéder à la Bourse de Fret',
                'platform' => 'bourse_fret',
            ],
            [
                'id' => 'geolocalisation',
                'sigle' => 'GEO',
                'title' => 'Géolocalisation des convois',
                'image' => 'images/oic/photos/autoroute-camions.jpg',
                'since' => 'Suivi du transport routier',
                'text' => 'Suivi en temps réel des camions de transport de marchandises sur le territoire ivoirien.',
                'points' => ['Position de l’ensemble des camions du convoi', 'Historique des déplacements et points d’intérêt', 'Zones de geofencing et corridors'],
                'cta' => 'Se connecter au suivi',
                'platform' => 'geolocalisation',
            ],
        ],

        // Onglet « Offres de terrain » (tableau « field »).
        'field' => [
            ['id' => 'parcs-stationnement', 'kind' => 'Infrastructure', 'title' => 'Parcs de stationnement des camions', 'image' => 'images/oic/photos/parc-stationnement-camions.jpg', 'text' => 'Dans les zones portuaires d’Abidjan et de San Pedro, ils fluidifient les axes routiers et offrent des espaces de repos aux équipages.', 'points' => ['Formalités avant le départ des camions', 'Espaces de repos pour les chauffeurs', 'Gardiennage 24h/24'], 'cta' => 'Voir sur la carte', 'route' => 'contact.map'],
            ['id' => 'entrepot-sous-douane', 'kind' => 'Infrastructure', 'title' => 'Entrepôt réel sous douane', 'image' => 'images/oic/photos/port-abidjan.jpg', 'text' => 'Infrastructure d’appui au commerce pour les opérateurs économiques à l’import.', 'points' => ['Dédouanement fractionné des marchandises', 'Stockage de longue durée', 'Tarifs préférentiels'], 'cta' => 'Demander une réservation', 'route' => 'contact.index'],
            ['id' => 'transit', 'kind' => 'Service', 'title' => 'Transit', 'image' => 'images/oic/photos/abidjan-multimodal.jpg', 'text' => 'Facilite et sécurise le transfert et la mise en entrepôt des marchandises à l’import, conformément au régime douanier IM 7 (ex D11).', 'points' => ['Transfert sécurisé', 'Mise en entrepôt conforme'], 'cta' => 'Nous contacter', 'route' => 'contact.index'],
            ['id' => 'escorte', 'kind' => 'Service', 'title' => 'Escorte', 'image' => 'images/oic/photos/convoi-savane.jpg', 'text' => 'Suivi physique des véhicules de transport de marchandises, du départ à l’arrivée, avec la participation des forces de défense et de sécurité.', 'points' => ['Sur tout le territoire ivoirien', 'Couplée à la géolocalisation'], 'cta' => 'Demander une escorte', 'route' => 'contact.index'],
            ['id' => 'carte-chargeur', 'kind' => 'Adhésion', 'title' => 'Carte du chargeur', 'image' => 'images/oic/photos/logistique-durable.jpg', 'text' => 'Service d’adhésion qui identifie le chargeur auprès de l’OIC et facilite l’accès à ses services.', 'points' => ['[Modalités d’adhésion à confirmer]', 'Accès facilité aux offres'], 'cta' => 'Prendre rendez-vous', 'route' => 'contact.appointment'],
        ],

        // « Procédures et formulaires » (tableau « forms ») : liens vers le Centre de documentation.
        'forms' => [
            ['name' => 'Procédure d’obtention du BSC en ligne', 'format' => 'PDF'],
            ['name' => 'Guide d’édition du Document Unique de Transport', 'format' => 'PDF'],
            ['name' => 'Formulaire de demande d’escorte', 'format' => 'PDF'],
            ['name' => 'Demande de stockage en entrepôt sous douane', 'format' => 'PDF'],
            ['name' => 'Formulaire d’adhésion — carte du chargeur', 'format' => 'PDF'],
        ],
    ],

    // Sysanev.dc.html — contenus repris de la v3 (clé « sysanev »).
    'sysanev' => [
        // Vidéo de présentation, à côté de l'introduction (même fichier que le tutoriel de la FAQ).
        // « src » et « poster » relatifs à public/ ; « captions » : fichier .vtt (aucun pour l'instant).
        'video' => [
            'src' => 'videos/oic/sysanev-parcours-simulation.mp4',
            'title' => 'Simuler le coût d’une importation avec SYSANEV',
            'duration' => '3 min 36 s',
            'poster' => null,
            'captions' => null,
        ],
        // Bénéfices de la maquette (tone : nuit · brume · bleu). Non affichés : remplacés par la vidéo,
        // comme dans la v3 ; conservés ici pour pouvoir les réafficher.
        'benefits' => [
            ['title' => 'Planification financière', 'text' => 'mieux anticipée', 'tone' => 'nuit'],
            ['title' => 'Risque de variation des coûts', 'text' => 'réduit', 'tone' => 'brume'],
            ['title' => 'Transparence', 'text' => 'de l’information renforcée', 'tone' => 'brume'],
            ['title' => 'Compétitivité', 'text' => 'des importateurs accrue', 'tone' => 'bleu'],
        ],
        // « Quatre fonctions ».
        'functions' => [
            ['title' => 'Prévoir', 'text' => 'Prévision des importations pour planifier les approvisionnements.'],
            ['title' => 'Évaluer', 'text' => 'Évaluation des risques douaniers liés à une opération.'],
            ['title' => 'Simuler', 'text' => 'Simulation du coût total d’une importation, avant engagement.'],
            ['title' => 'Optimiser', 'text' => 'Optimisation des opérations commerciales et des stratégies d’achat.'],
        ],
        // « Pour qui ? ».
        'audiences' => ['Importateurs', 'Commissionnaires en douane', 'Institutions publiques', 'Banques', 'Organes de régulation'],
        // « Comment y accéder ? » (parcours à confirmer par la DSI).
        'steps' => [
            'Créez votre compte sur la plateforme SYSANEV.',
            'Renseignez votre opération d’importation.',
            'Consultez l’analyse, la simulation de coût et l’évaluation des risques.',
        ],
        // Questions fréquentes (tableau « qs », la première ouverte au chargement).
        // ISO 27701 est un référentiel de bonnes pratiques (protection des données personnelles), pas une certification :
        // seules ISO 9001 et ISO 27001 sont certifiées (AFNOR).
        'faq' => [
            ['q' => 'SYSANEV remplace-t-il le simulateur de coûts ?', 'a' => 'Oui. SYSANEV reprend la simulation du coût total d’une importation et y ajoute la prévision, l’évaluation des risques douaniers et l’optimisation.'],
            ['q' => 'Qui peut utiliser SYSANEV ?', 'a' => 'Les importateurs, les commissionnaires en douane, les institutions publiques, les banques et les organes de régulation.'],
            ['q' => 'Le service est-il payant ?', 'a' => '[Conditions d’accès et tarifs à confirmer par l’OIC.]'],
            ['q' => 'Mes données sont-elles protégées ?', 'a' => 'Oui. SYSANEV relève de la politique de sécurité de l’information (ISO 27001) et de protection des données personnelles (ISO 27701) de l’OIC.'],
        ],
    ],

    // Ticketing.dc.html — listes des champs « Service concerné » et « Type de demande ».
    'ticketing' => [
        'services' => ['BSC — Bordereau de Suivi des Cargaisons', 'DUT — Document Unique de Transport', 'SYSANEV', 'Bourse de Fret', 'Géolocalisation / escorte', 'Parcs de stationnement', 'Entrepôt sous douane', 'Autre'],
        'kinds' => ['Demande d’information', 'Demande d’assistance', 'Réclamation', 'Suggestion'],
        // Étapes de suivi d'un ticket (affichées quand le suivi réel sera branché).
        'steps' => ['Reçu', 'En cours', 'Résolu', 'Clôturé'],
    ],

    // Seminaires.dc.html
    'seminars' => [
        // Vidéo de présentation du catalogue des formations 2026-2028, avant le catalogue (fichier dans public/,
        // sans sous-titres pour l'instant).
        'video' => [
            'src' => 'videos/oic/catalogue-formations-2026-2028.mp4',
            'title' => 'Le catalogue des formations de l’OIC 2026-2028 en vidéo',
            'lead' => 'Découvrez en images les axes et les modules du catalogue des formations 2026-2028 de l’Office Ivoirien des Chargeurs, conçus pour renforcer les capacités des opérateurs économiques.',
            'duration' => '6 min 22 s',
            'poster' => null,
            'captions' => null,
        ],
        // Les formations (tableau « list ») sont en base, gérées dans l'administration › Séminaires : les 22 modules
        // du catalogue de l'OIC (database/seeders/data/modules-formation.php), regroupés par axe (Seminar::AXES).
        // « Inscriptions & renseignements » des fiches des modules (numéros au format à 10 chiffres en vigueur).
        'contact' => [
            'phones' => ['+225 27 21 25 99 33', '+225 27 21 25 27 21'],
        ],
        'profiles' => ['Importateur', 'Exportateur', 'Transitaire', 'Commissionnaire en douane', 'Transporteur', 'Autre'],
        // « Supports à télécharger » : liens vers le Centre de documentation.
        'materials' => [
            ['format' => 'PDF', 'name' => '[Support de formation — commerce international]'],
            ['format' => 'PDF', 'name' => '[Support de formation — BSC et DUT]'],
            ['format' => 'PDF', 'name' => '[Support — sensibilisation RSE des chauffeurs]'],
        ],
    ],

    // Missions.dc.html (contenus identiques à la v3, clé « missions »).
    'missions' => [
        // Encadré « L’OIC en bref ». :headquarters, :delegations, :antennas : chiffres des implantations publiées
        // (OicDirectory::applyToConfig()).
        'facts' => [
            ['label' => 'Statut', 'value' => 'Société anonyme à participation financière publique majoritaire'],
            ['label' => 'Capital social', 'value' => '752 740 000 FCFA'],
            ['label' => 'Tutelles', 'value' => 'Ministère des Transports ; Ministère du Patrimoine, du Portefeuille de l’État et des Entreprises publiques'],
            ['label' => 'Réseau', 'value' => 'Membre de l’Union des Conseils des Chargeurs Africains (UCCA)'],
            ['label' => 'Implantations', 'value' => ':headquarters siège, :delegations délégations régionales, :antennas antennes'],
        ],
        // « Nos cinq missions » : intitulé et actions de chaque mission (numérotées 01 à 05 dans la vue).
        'missions' => [
            ['title' => 'Améliorer l’image globale du secteur de la logistique', 'items' => ['Porter une vision globale des chaînes logistiques', 'Promouvoir des gouvernances politiques fortes portant des ambitions logistiques', 'Mesurer la performance logistique']],
            ['title' => 'Accompagner une filière d’avenir créatrice d’emplois', 'items' => ['Identifier les besoins en compétences à moyen et long terme', 'Développer un plan de formation aux métiers de la logistique']],
            ['title' => 'Favoriser la compétitivité de chaque maillon', 'items' => ['Fluidifier le passage aux frontières', 'Établir des conditions d’installation d’entrepôts compétitives en coûts et en délais', 'Fiabiliser la chaîne logistique, notamment pour les ports et les modes massifiés', 'Garantir la compétitivité de tous les modes de transport']],
            ['title' => 'Proposer des solutions pour une logistique durable et innovante', 'items' => ['Améliorer la connaissance des flux et la production des données', 'Intégrer la logistique durable dans le développement de la performance', 'Soutenir une feuille de route pour la logistique urbaine']],
            ['title' => 'Améliorer les performances logistiques', 'items' => ['Organiser des concertations public-privé avec les régions', 'Prioriser les investissements selon les schémas logistiques retenus', 'Accélérer la transformation par la durabilité, la digitalisation et les données']],
        ],
        // « Les axes du PSD 2025-2029 ».
        'axes' => [
            ['name' => 'Acteurs de la logistique', 'text' => 'Faire de l’OIC un outil privilégié et performant au service de la compétitivité de la logistique ivoirienne.'],
            ['name' => 'Actionnaires', 'text' => 'Renforcer l’équilibre financier, assurer la rentabilité et ériger l’OIC en opérateur majeur des infrastructures logistiques.'],
            ['name' => 'Personnel', 'text' => 'Accroître les capacités, la satisfaction, la motivation et la productivité du capital humain.'],
            ['name' => 'Partenaires', 'text' => 'Renforcer l’ancrage institutionnel et mobiliser les ressources publiques et privées pour les projets structurants.'],
        ],
    ],

    // Valeurs.dc.html — tableaux « values », « policies » et « norms » (repris de la v3).
    // Seules ISO 9001 et ISO 27001 sont des certifications (AFNOR, « certified » => true) ;
    // les autres normes sont des référentiels de bonnes pratiques, jamais présentées comme « certifiées ».
    'values' => [
        'values' => [
            ['name' => 'Équité', 'text' => 'Un accès à nos services sans discrimination et un comportement humaniste envers chacun.'],
            ['name' => 'Professionnalisme', 'text' => 'La recherche de la performance, la rigueur au travail et l’adaptation aux évolutions de nos métiers.'],
            ['name' => 'Respect', 'text' => 'Le respect des personnes, du patrimoine, des procédures, des lois et des données personnelles.'],
            ['name' => 'Intégrité', 'text' => 'Être honnête, loyal, juste et responsable en toute circonstance.'],
            ['name' => 'Succès', 'text' => 'Atteindre les objectifs assignés et valoriser la réputation de l’OIC.'],
            ['name' => 'Partage', 'text' => 'Travailler ensemble, partager le savoir-faire et l’information, contribuer à une valeur partagée.'],
            ['name' => 'Bien-être', 'text' => 'Un cadre de travail agréable, convivial et reconnaissant envers le personnel.'],
        ],
        // « iso » : norme de référence de la politique (étiquette), certifiée ou non.
        'policies' => [
            ['name' => 'Qualité', 'iso' => 'ISO 9001', 'items' => ['Renforcer les capacités des chargeurs', 'Accroître leur satisfaction par la proximité des antennes', 'Faire de la satisfaction chargeur un prérequis']],
            ['name' => 'Sécurité de l’information', 'iso' => 'ISO 27001', 'items' => ['Protéger les informations des chargeurs', 'Sécuriser BSC, DUT et les systèmes back-office', 'Faire de la sécurité un réflexe']],
            ['name' => 'Continuité d’activité', 'iso' => 'ISO 22301', 'items' => ['Un système d’information résilient', 'La continuité des services numériques', 'La continuité dans toutes les régions et sur tous les axes']],
            ['name' => 'Numérique', 'iso' => 'ISO 20000-1', 'items' => ['Un catalogue de services avec engagements', 'Un système d’information couvrant le territoire', 'Des services en ligne disponibles 24h/7']],
            ['name' => 'Vie privée', 'iso' => 'ISO 27701', 'items' => ['Protéger les données à caractère personnel', 'Collecter le strict nécessaire', 'Se conformer à la loi de 2013']],
            ['name' => 'Responsabilité sociétale', 'iso' => 'ISO 26000', 'items' => ['Écouter les parties intéressées (double matérialité)', 'Déployer la RSE sur le terrain et en ligne', 'Publier un rapport de performance globale (GRI)']],
            ['name' => 'Santé et sécurité au travail', 'iso' => 'ISO 45001', 'items' => ['Écouter les besoins des agents', 'Inclure la santé-sécurité dans les formations']],
            ['name' => 'Environnement', 'iso' => 'ISO 14001', 'items' => ['Accroître la dématérialisation des offres', 'Des moyens respectueux de l’environnement']],
            ['name' => 'Bonne gouvernance', 'iso' => 'ISO 37001', 'items' => ['Des services transparents et équitables', 'Une gestion des flux financiers conforme', 'Des rapports RSE fidèles à la réalité']],
            ['name' => 'Projets et portefeuille', 'iso' => 'ISO 21502 · 21504', 'items' => ['Des projets à forte valeur ajoutée', 'Un reporting utile à toutes les parties']],
        ],
        // Tuiles du « système de management intégré » : 2 certifications (encadrées en bleu) et 9 autres référentiels.
        'norms' => [
            ['code' => 'ISO 9001:2015', 'label' => 'Qualité · certifié AFNOR', 'certified' => true],
            ['code' => 'ISO 27001:2022', 'label' => 'Sécurité de l’information · certifié AFNOR', 'certified' => true],
            ['code' => 'ISO 22301:2019', 'label' => 'Continuité d’activité', 'certified' => false],
            ['code' => 'ISO 21502:2020', 'label' => 'Management de projets', 'certified' => false],
            ['code' => 'ISO 21504:2022', 'label' => 'Gestion de portefeuille', 'certified' => false],
            ['code' => 'ISO 20000-1:2018', 'label' => 'Gestion de services', 'certified' => false],
            ['code' => 'ISO 27701:2025', 'label' => 'Protection de la vie privée', 'certified' => false],
            ['code' => 'ISO 26000:2010', 'label' => 'Responsabilité sociétale', 'certified' => false],
            ['code' => 'ISO 45001:2018', 'label' => 'Santé et sécurité au travail', 'certified' => false],
            ['code' => 'ISO 14001:2015', 'label' => 'Environnement', 'certified' => false],
            ['code' => 'ISO 37000 · 37001', 'label' => 'Gouvernance et anti-corruption', 'certified' => false],
        ],
    ],

    // Histoire.dc.html — film institutionnel, frise « timeline » (9 dates), chiffres clés et distinctions (repris de la v3).
    'history' => [
        // Film institutionnel 2026 (fichier dans public/, sans sous-titres pour l'instant).
        'film' => [
            'src' => 'videos/oic/film-institutionnel-2026.mp4',
            'title' => 'Film institutionnel de l’OIC (2026)',
            'lead' => 'Découvrez en images les missions de l’Office Ivoirien des Chargeurs et son action au service des opérateurs économiques de la chaîne des transports.',
            'duration' => '5 min 20 s',
            'poster' => null,
            'captions' => null,
        ],
        'timeline' => [
            ['year' => '1968', 'title' => 'CNUCED de New Delhi', 'text' => 'Les pays en développement sont invités à se doter d’un instrument de maîtrise de leurs dessertes maritimes.'],
            ['year' => '1969', 'title' => 'Création du CIC', 'text' => 'Juin 1969 : l’État crée le Conseil Ivoirien des Chargeurs, premier conseil au sud du Sahara.', 'highlight' => true],
            ['year' => '1975', 'title' => 'Le CIC devient l’OIC', 'text' => 'Naissance de l’Office Ivoirien des Chargeurs.'],
            ['year' => '1991', 'title' => 'Société d’économie mixte', 'text' => 'L’EPIC devient une SEM au capital de 500 000 000 FCFA.'],
            ['year' => '2018', 'title' => 'Lancement du DUT', 'text' => '1er juin 2018 : le Document Unique de Transport entre en vigueur.'],
            ['year' => '2020', 'title' => 'BSC au GUCE', 'text' => '18 septembre 2020 : le BSC en ligne est arrimé au Guichet Unique du Commerce Extérieur.'],
            ['year' => '2024', 'title' => 'Société anonyme', 'text' => '28 mars 2024 : capital porté à 752 740 000 FCFA. Trois prix de performance en octobre.'],
            ['year' => '2025', 'title' => 'PSD 2025-2029', 'text' => 'Deuxième Plan Stratégique de Développement.'],
            ['year' => '2026', 'title' => 'Lancement de SYSANEV', 'text' => '19 mai 2026 : analyse et évaluation des opérations d’importation.', 'highlight' => true],
        ],
        // Chiffres clés. :locations (siège + délégations + antennes), :headquarters, :delegations, :antennas :
        // chiffres des implantations publiées (OicDirectory::applyToConfig()).
        'stats' => [
            ['value' => '752,74', 'unit' => 'M FCFA', 'label' => 'Capital social depuis le 28 mars 2024'],
            ['value' => ':locations', 'unit' => 'implantations', 'label' => ':headquarters siège, :delegations délégations régionales et :antennas antennes'],
            ['value' => '42', 'unit' => 'objectifs', 'label' => 'opérationnels déclinés du PSD 2025-2029'],
            ['value' => '2', 'unit' => 'certifications', 'label' => 'AFNOR : ISO 9001 et ISO 27001'],
        ],
        // Distinctions d'octobre 2024 (« featured » : carte mise en avant).
        'awards' => [
            ['rank' => 'Super Prix', 'title' => 'Performance et gouvernance des entreprises publiques', 'note' => 'Assorti de 10 millions de francs CFA', 'featured' => true],
            ['rank' => '2e Prix', 'title' => 'Performance économique et financière des entreprises commerciales', 'note' => null, 'featured' => false],
            ['rank' => '2e Prix', 'title' => 'Efficacité du conseil d’administration', 'note' => null, 'featured' => false],
        ],
    ],

    // Gouvernance.dc.html — tableaux « directions » et « instances ».
    'governance' => [
        'departments' => ['Audit interne', 'Contrôle de gestion', 'Pilotage stratégique et performance', 'Juridique et contentieux', 'Communication, commercial et marketing'],
        // « director » : noms repris de la v3 (organigramme fourni par l'OIC) ; null => « [Nom du directeur] ».
        'directions' => [
            ['code' => 'DFC', 'name' => 'Direction financière et comptable', 'director' => 'Hugues N’CHO', 'depts' => ['Finances et comptabilité', 'Facturation et recouvrement']],
            ['code' => 'DOPPL', 'name' => 'Direction Observatoire, prospective et performance logistique', 'director' => 'COULIBALY Drissa', 'depts' => ['Observatoire des transports et de la logistique', 'Veille, prospective et documentation']],
            ['code' => 'DPESTL', 'name' => 'Direction planification et exploitation des services des transports et logistiques', 'director' => 'Amara TRAORE', 'depts' => ['Exploitation des services des transports et logistiques', 'Planification des projets et maîtrise d’ouvrage logistiques']],
            ['code' => 'DACCSL', 'name' => 'Direction de l’assistance aux chargeurs et de la coordination du secteur logistique', 'director' => 'Nelly C. ROLAND', 'depts' => ['Conseil et coordination du secteur logistique', 'Suivi du trafic maritime']],
            ['code' => 'DSI', 'name' => 'Direction des systèmes d’information', 'director' => 'SANOGO Amoudou', 'depts' => ['Infrastructures et réseaux', 'Transformation digitale']],
            ['code' => 'DRH', 'name' => 'Direction des ressources humaines', 'director' => 'Letto Iny PALE epse YAO', 'depts' => ['Administration et social', 'Développement des ressources humaines', 'Moyens généraux']],
        ],
        'instances' => [
            ['name' => 'Pilotes de processus', 'text' => 'Un pilote et un copilote par processus suivent les objectifs et identifient les améliorations.'],
            ['name' => 'Correspondants système de management', 'text' => 'Un par direction, pour faciliter l’appropriation du système de management.'],
            ['name' => 'Correspondants continuité d’activité', 'text' => 'Un par activité critique, mobilisé en cas de crise.'],
            ['name' => 'Comité d’éthique', 'text' => 'Veille au respect des valeurs et traite en toute indépendance les signalements.'],
            ['name' => 'Comité de recrutement', 'text' => 'Garantit la pertinence des besoins et le traitement conforme des candidatures.'],
            ['name' => 'Comité de sélection du meilleur agent', 'text' => 'Évalue et choisit chaque trimestre le meilleur agent en toute transparence.'],
        ],
    ],

    // Partenaires.dc.html — tableau « strategic » (18 partenaires).
    // « logo » : chemin sous public/ (null = sigle affiché, en attendant le logo officiel) ;
    // « url » : site du partenaire (null tant qu’il n’est pas fourni : la carte n’est alors pas un lien).
    'partners' => [
        'strategic' => [
            ['code' => 'RCI', 'name' => 'État de Côte d’Ivoire — ministères de tutelle', 'logo' => 'images/oic/partenaires/armoiries.jpg', 'url' => null],
            ['code' => 'PAA', 'name' => 'Port Autonome d’Abidjan', 'logo' => 'images/oic/partenaires/paa.jpg', 'url' => null],
            ['code' => 'PASP', 'name' => 'Port Autonome de San-Pedro', 'logo' => 'images/oic/partenaires/pasp.jpg', 'url' => null],
            ['code' => 'DGD', 'name' => 'Douanes ivoiriennes', 'logo' => 'images/oic/partenaires/douanes.jpg', 'url' => null],
            ['code' => 'SITARAIL', 'name' => 'SITARAIL — transport ferroviaire', 'logo' => 'images/oic/partenaires/sitarail.jpg', 'url' => null],
            ['code' => 'AGEROUTE', 'name' => 'AGEROUTE — Agence de Gestion des Routes', 'logo' => 'images/oic/partenaires/ageroute.jpg', 'url' => null],
            ['code' => 'ANSTAT', 'name' => 'ANSTAT — Agence Nationale de la Statistique', 'logo' => 'images/oic/partenaires/anstat.jpg', 'url' => null],
            ['code' => 'CCI-CI', 'name' => 'Chambre de Commerce et d’Industrie de Côte d’Ivoire', 'logo' => 'images/oic/partenaires/cci.jpg', 'url' => null],
            ['code' => 'DGTTC', 'name' => 'Direction Générale des Transports Terrestres et de la Circulation', 'logo' => null, 'url' => null],
            ['code' => 'OFT', 'name' => 'Observatoire de la Fluidité des Transports', 'logo' => null, 'url' => null],
            ['code' => 'DGAMP', 'name' => 'Direction Générale des Affaires Maritimes et Portuaires', 'logo' => null, 'url' => null],
            ['code' => 'OSER', 'name' => 'Office de la Sécurité Routière', 'logo' => null, 'url' => null],
            ['code' => 'ARSTM', 'name' => 'Académie Régionale des Sciences et Techniques de la Mer', 'logo' => null, 'url' => null],
            ['code' => 'CGECI', 'name' => 'Confédération Générale des Entreprises de Côte d’Ivoire', 'logo' => null, 'url' => null],
            ['code' => 'FNISCI', 'name' => 'Fédération Nationale des Industries et Services de Côte d’Ivoire', 'logo' => null, 'url' => null],
            ['code' => 'UCCA', 'name' => 'Conseils des chargeurs membres de l’UCCA', 'logo' => null, 'url' => null],
            ['code' => 'EMACI', 'name' => 'Entrepôts Maliens en Côte d’Ivoire', 'logo' => null, 'url' => null],
            ['code' => 'HCPETRCI', 'name' => 'Haut Conseil du Patronat des Entreprises de Transport Routier de Côte d’Ivoire', 'logo' => null, 'url' => null],
        ],
    ],

    // Contact.dc.html — contenus repris de la v3 (oic-v3/config/oic-content.php, clé « contact », et config/oic.php).
    // Siège et délégations régionales : implantations publiées de l'administration (App\Support\OicDirectory).
    'contact' => [
        // Texte affiché pour une délégation sans adresse ni téléphone en base (v3 : delegation_placeholder).
        'delegation_placeholder' => '[Adresse et téléphone à fournir]',
        // Messagerie WhatsApp (v3 : oic.contact.whatsapp / whatsapp_url) : « # » tant que le lien est inconnu.
        'whatsapp' => [
            'number' => '[numéro à confirmer]',
            'url' => env('OIC_WHATSAPP_URL', '#'),
        ],
        // Liste du champ « Objet ».
        'subjects' => ['Question générale', 'Services aux chargeurs', 'Partenariat', 'Presse et médias', 'Recrutement', 'Autre'],
    ],

    // RendezVous.dc.html — contenus repris de la v3 (clé « appointment »).
    // Lieux proposés : siège, délégations et antennes publiés dans l'administration (OicDirectory::appointmentSites()).
    'appointment' => [
        // Objets du rendez-vous (v3 : « subjects »).
        'services' => ['BSC et DUT', 'SYSANEV', 'Bourse de Fret', 'Entrepôt sous douane', 'Carte du chargeur', 'Autre demande'],
        // Créneaux : disponibilités réelles à brancher sur l'agenda de l'OIC.
        'slots' => ['08:30', '09:30', '10:30', '11:30', '14:30', '15:30'],
        // 10 prochains jours ouvrés, à partir du lendemain (v3 : « days_count »).
        'days' => 10,
        // Sélection par défaut de la maquette : premier objet, premier jour, deuxième créneau (v3 : default_slot 09:30).
        'default' => ['service' => 0, 'day' => 0, 'slot' => 1],
        'opening_hours' => '[à confirmer]',
    ],

    // Cartographie.dc.html — contenus repris de la v3 (clé « map »).
    // Sites : implantations publiées de l'administration (App\Support\OicDirectory), dans l'ordre de la v3 :
    // siège, délégations, parcs, puis antennes. Les chiffres clés sont calculés à partir de ces implantations.
    'map' => [
        // Filtres (clé => libellé).
        'filters' => [
            'tous' => 'Tous',
            'siege' => 'Siège',
            'delegations' => 'Délégations',
            'antennes' => 'Antennes',
            'parcs' => 'Parcs',
        ],
        // Chiffres clés (valeur calculée ; « label » à null : noms des délégations en base).
        'stats' => [
            'siege' => ['unit' => 'siège', 'label' => 'Abidjan, Treichville'],
            'delegations' => ['unit' => 'délégations', 'label' => null],
            'antennes' => ['unit' => 'antennes', 'label' => 'Sur l’ensemble du territoire'],
            'parcs' => ['unit' => 'parcs', 'label' => 'Vridi, Gare de Fret, Noé et Ayebo'],
        ],
        // Textes affichés pour un site sans adresse, téléphone ni horaires en base (v3 : *_placeholder).
        'delegation_placeholder' => '[Adresse à fournir]',
        'antenna_placeholder' => '[Adresse et contact à fournir]',
        // Note sous la liste (maquette, mise à jour d'après la v3). :named et :unnamed sont calculés à partir des
        // antennes publiées (les antennes encore sans nom sont saisies entre crochets dans l'administration).
        'note' => ':named antennes sont nommées ; les :unnamed dernières restent à préciser, ainsi que les adresses et horaires de chaque site.',
        'note_all_named' => 'Les adresses et horaires de chaque site restent à préciser.',
        // Positions [latitude, longitude] de repli, reprises de la v3, APPROXIMATIVES (centre-ville ou zone portuaire),
        // utilisées seulement si l'implantation n'a pas de coordonnées en base (« Siège » pour le siège, sinon le nom).
        // Non affichées tant qu'aucune bibliothèque de carte n'est installée.
        'coordinates' => [
            'Siège' => [5.30625, -4.02178],
            'San Pedro' => [4.7485, -6.6363],
            'Bouaké' => [7.6906, -5.0300],
            'Parc de stationnement Vridi' => [5.27222, -4.00185],
            'Parc de stationnement de la Gare de Fret' => [5.27248, -4.00164],
            'Parc de stationnement de Noé' => [5.29066, -2.79473],
            'Parc de stationnement de Ayebo' => [5.44094, -3.26403],
            'Abidjan Yopougon' => [5.365231, -4.101875],
            'Abidjan Vridi' => [5.27248, -4.00164],
            'Noé' => [5.2875, -2.7950],
            'Korhogo' => [9.4580, -5.6296],
            'Soubré' => [5.7856, -6.6083],
            'Gagnoa' => [6.1319, -5.9506],
            'Daloa' => [6.8774, -6.4502],
            'Duékoué' => [6.7432, -7.3497],
            'Aboisso' => [5.4675, -3.2072],
            'Yamoussoukro' => [6.8276, -5.2893],
            'Abengourou' => [6.7297, -3.4964],
            'Bondoukou' => [8.0402, -2.8000],
            'Ouangolo' => [9.9667, -5.1500],
            'Boundiali' => [9.5217, -6.4869],
            'Bouna' => [9.2700, -3.0000],
            'Odienné' => [9.5100, -7.5692],
            'Man' => [7.4125, -7.5538],
            'Adzopé' => [6.1070, -3.8600],
        ],
    ],

    // Indicateurs.dc.html — contenus repris de la v3 (clé « indicators »).
    // Aucune valeur chiffrée : les indicateurs restent « [—] » tant que l'Observatoire (DOPPL) n'est pas connecté.
    // « id » : clé de l'onglet et du paramètre ?mode=.
    'indicators' => [
        'modes' => [
            [
                'id' => 'maritime',
                'label' => 'Maritime',
                'chart' => 'Trafic maritime — marchandises (tonnes)',
                'breakdown' => 'Port',
                'rows' => ['Port Autonome d’Abidjan', 'Port Autonome de San-Pedro', 'Import', 'Export'],
                'kpis' => [['unit' => 'navires', 'label' => 'Escales enregistrées'], ['unit' => 't', 'label' => 'Marchandises à l’import'], ['unit' => 't', 'label' => 'Marchandises à l’export'], ['unit' => 'BSC', 'label' => 'Bordereaux émis']],
            ],
            [
                'id' => 'portuaire',
                'label' => 'Portuaire',
                'chart' => 'Activité portuaire — conteneurs (EVP)',
                'breakdown' => 'Port',
                'rows' => ['Abidjan — conteneurs', 'Abidjan — vrac', 'San Pedro — conteneurs', 'San Pedro — vrac'],
                'kpis' => [['unit' => 'EVP', 'label' => 'Conteneurs manutentionnés'], ['unit' => 'j', 'label' => 'Séjour moyen des marchandises'], ['unit' => 'camions', 'label' => 'Passages aux parcs de stationnement'], ['unit' => 't', 'label' => 'Stockées en entrepôt sous douane']],
            ],
            [
                'id' => 'routier',
                'label' => 'Routier',
                'chart' => 'Transport routier — camions (DUT)',
                'breakdown' => 'Corridor',
                'rows' => ['National', 'Abidjan – Ouagadougou', 'Abidjan – Bamako', 'San Pedro – Bamako'],
                'kpis' => [['unit' => 'DUT', 'label' => 'Documents uniques émis'], ['unit' => 'camions', 'label' => 'Camions suivis'], ['unit' => 't', 'label' => 'Fret routier transporté'], ['unit' => 'escortes', 'label' => 'Escortes réalisées']],
            ],
        ],
        'periods' => ['12 derniers mois', 'Année 2026', 'Année 2025', 'Trimestre en cours'],
        'placeholder_value' => '[—]',
        // Export CSV : URL à fournir quand les données seront connectées.
        'export_url' => '#',
    ],

    // Observatoire.dc.html — contenus repris de la v3 (clé « observatory »).
    'observatory' => [
        'features' => [
            ['title' => 'Flux de marchandises', 'text' => 'Connaissance des flux à l’import et à l’export, par port et par corridor.'],
            ['title' => 'Performance logistique', 'text' => 'Mesure de la performance de la chaîne : coûts, délais, fluidité.'],
            ['title' => 'Veille et prospective', 'text' => 'Études, rapports de veille et documentation du secteur logistique.'],
            ['title' => 'Logistique durable', 'text' => 'Données utiles à une logistique durable et à la feuille de route de la logistique urbaine.'],
        ],
        // Sources de données (« internal » : services de l'OIC, pastille bleue).
        'sources' => [
            ['name' => 'BSC', 'internal' => true],
            ['name' => 'DUT', 'internal' => true],
            ['name' => 'Géolocalisation', 'internal' => true],
            ['name' => 'Port Autonome d’Abidjan', 'internal' => false],
            ['name' => 'Port Autonome de San-Pedro', 'internal' => false],
            ['name' => 'Douanes ivoiriennes', 'internal' => false],
            ['name' => 'Observatoire de la Fluidité des Transports', 'internal' => false],
            ['name' => 'DGTTC', 'internal' => false],
        ],
    ],

    // Documentation.dc.html — contenus repris de la v3 (clé « docs »).
    // « url » : fichier à télécharger, à fournir par l'OIC (« # » en attendant, aucun PDF fictif).
    // Catégories : « slug » sert à l'onglet et au paramètre ?categorie=.
    'docs' => [
        'categories' => [
            ['slug' => 'tous', 'label' => 'Tous'],
            ['slug' => 'guides', 'label' => 'Guides'],
            ['slug' => 'reglementation', 'label' => 'Réglementation'],
            ['slug' => 'formulaires', 'label' => 'Formulaires'],
            ['slug' => 'bulletins', 'label' => 'Bulletins'],
            ['slug' => 'rapports', 'label' => 'Rapports'],
        ],
        'documents' => [
            ['category' => 'guides', 'title' => 'Guide d’obtention du BSC en ligne', 'format' => 'PDF', 'meta' => '[date] · [taille]', 'url' => '#'],
            ['category' => 'guides', 'title' => 'Guide d’édition du Document Unique de Transport', 'format' => 'PDF', 'meta' => '[date] · [taille]', 'url' => '#'],
            ['category' => 'guides', 'title' => 'Prise en main de SYSANEV', 'format' => 'PDF', 'meta' => '[date] · [taille]', 'url' => '#'],
            ['category' => 'reglementation', 'title' => 'Régime douanier IM 7 (ex D11) — transit et mise en entrepôt', 'format' => 'PDF', 'meta' => '[référence du texte]', 'url' => '#'],
            ['category' => 'reglementation', 'title' => 'Textes relatifs au Document Unique de Transport', 'format' => 'PDF', 'meta' => '[référence du texte]', 'url' => '#'],
            ['category' => 'formulaires', 'title' => 'Demande d’escorte', 'format' => 'PDF', 'meta' => '[date]', 'url' => '#'],
            ['category' => 'formulaires', 'title' => 'Demande de stockage en entrepôt sous douane', 'format' => 'DOCX', 'meta' => '[date]', 'url' => '#'],
            ['category' => 'bulletins', 'title' => 'Bulletin Statistique du Chargeur — [dernier numéro]', 'format' => 'PDF', 'meta' => '[période]', 'url' => '#'],
            ['category' => 'rapports', 'title' => 'Rapport annuel — [année]', 'format' => 'PDF', 'meta' => '[date]', 'url' => '#'],
            ['category' => 'rapports', 'title' => 'Rapport de responsabilité sociétale (GRI) — [année]', 'format' => 'PDF', 'meta' => '[date]', 'url' => '#'],
        ],
        'glossary' => [
            ['term' => 'Chargeur', 'definition' => 'Importateur ou exportateur qui confie l’acheminement de ses marchandises à un transporteur.'],
            ['term' => 'BSC', 'definition' => 'Bordereau de Suivi des Cargaisons : outil électronique de traçabilité des marchandises à l’import et à l’export.'],
            ['term' => 'DUT', 'definition' => 'Document Unique de Transport : outil de suivi du transport routier de marchandises, en vigueur depuis le 1er juin 2018.'],
            ['term' => 'GUCE', 'definition' => 'Guichet Unique du Commerce Extérieur, auquel le BSC est arrimé depuis le 18 septembre 2020.'],
            ['term' => 'IM 7 (ex D11)', 'definition' => 'Régime douanier de mise en entrepôt des marchandises à l’import.'],
            ['term' => 'SYSANEV', 'definition' => 'Système d’Analyse et d’Évaluation des Opérations d’Importation, lancé par l’OIC en mai 2026.'],
            ['term' => 'UCCA', 'definition' => 'Union des Conseils des Chargeurs Africains, dont l’OIC est membre.'],
            ['term' => 'PSD', 'definition' => 'Plan Stratégique de Développement de l’OIC, en cours pour la période 2025-2029.'],
        ],
        // Message affiché quand la recherche ne trouve rien (v3 : lang oic.search.no_documents).
        'no_results' => 'Aucun document ne correspond à votre recherche.',
    ],

    // Faq.dc.html — contenus repris de la v3 (clé « faq »).
    // « :phone » et « :email » sont remplacés par les coordonnées de config('oic.contact').
    // Thèmes : « slug » sert à l'onglet et au paramètre ?theme=.
    'faq' => [
        'themes' => [
            ['slug' => 'general', 'label' => 'Général', 'items' => [
                ['question' => 'Qu’est-ce qu’un conseil de chargeurs ?', 'answer' => 'Un organisme qui représente et défend les intérêts des importateurs et exportateurs, utilisateurs des services de transport, dans l’acheminement de leurs marchandises.'],
                // :delegations, :delegation_names, :antennas : chiffres des implantations publiées (OicDirectory::applyToConfig()).
                ['question' => 'Où se trouvent les bureaux de l’OIC ?', 'answer' => 'Le siège est à Abidjan (Treichville, rue Le Havre, Zone portuaire). L’OIC compte aussi :delegations délégations régionales (:delegation_names) et :antennas antennes : consultez la cartographie.'],
                ['question' => 'Comment contacter l’OIC ?', 'answer' => 'Par le formulaire de contact, par téléphone au :phone, par e-mail à :email ou en prenant rendez-vous en ligne.'],
            ]],
            ['slug' => 'bsc', 'label' => 'BSC', 'items' => [
                ['question' => 'À quoi sert le BSC ?', 'answer' => 'Il assure la traçabilité des marchandises en provenance et à destination de la Côte d’Ivoire et facilite l’anticipation du dédouanement.'],
                ['question' => 'Où obtenir mon BSC ?', 'answer' => 'En ligne, via le site de l’OIC. Le BSC est arrimé au Guichet Unique du Commerce Extérieur (GUCE) depuis le 18 septembre 2020.'],
            ]],
            ['slug' => 'dut', 'label' => 'DUT', 'items' => [
                ['question' => 'Quels documents le DUT remplace-t-il ?', 'answer' => 'La lettre de voiture nationale, la lettre de voiture internationale et la feuille de route.'],
                ['question' => 'Depuis quand le DUT est-il obligatoire ?', 'answer' => 'Il est en vigueur depuis le 1er juin 2018. Il est assujetti à la TVA et aux droits de timbre.'],
            ]],
            ['slug' => 'sysanev', 'label' => 'SYSANEV', 'items' => [
                ['question' => 'Que permet SYSANEV ?', 'answer' => 'Prévoir ses importations, évaluer les risques douaniers, simuler le coût total d’une importation et optimiser ses opérations.'],
                ['question' => 'SYSANEV remplace-t-il le simulateur de coûts ?', 'answer' => 'Oui, il reprend et enrichit la simulation des coûts d’importation.'],
            ]],
            ['slug' => 'services-terrain', 'label' => 'Services terrain', 'items' => [
                ['question' => 'Où sont les parcs de stationnement des camions ?', 'answer' => 'Dans les zones portuaires d’Abidjan et de San Pedro.'],
                ['question' => 'Quels avantages offre l’entrepôt réel sous douane ?', 'answer' => 'Le dédouanement fractionné des marchandises, le stockage de longue durée et des tarifs préférentiels.'],
                ['question' => 'Comment demander une escorte ?', 'answer' => 'En contactant l’OIC ou via le formulaire de demande d’escorte du centre de documentation. L’escorte se fait avec les forces de défense et de sécurité.'],
            ]],
        ],
        // Tutoriels vidéo (v3) : « src » (relatif à public/) les rend lisibles avec le lecteur x-oic.video ;
        // sans « src », le tutoriel reste listé « à produire ». « poster » et « captions » facultatifs.
        'tutorials' => [
            ['kind' => 'Vidéo', 'length' => '3 min 8 s', 'title' => 'Obtenir son BSC en ligne', 'src' => 'videos/oic/obtenir-son-bsc-en-ligne.mp4'],
            ['kind' => 'Vidéo', 'length' => '3 min 8 s', 'title' => 'Éditer un Document Unique de Transport', 'src' => 'videos/oic/editer-un-dut.mp4'],
            ['kind' => 'Vidéo', 'length' => '3 min 36 s', 'title' => 'Simuler le coût d’une importation avec SYSANEV', 'src' => 'videos/oic/sysanev-parcours-simulation.mp4'],
        ],
        // Message affiché quand la recherche ne trouve rien (v3 : lang oic.search.no_questions).
        'no_results' => 'Aucune question ne correspond à votre recherche.',
    ],

    // Actualites.dc.html et Article.dc.html — réglages de la v3 (« news »). Les articles eux-mêmes sont en base
    // (table « articles », gérée dans /admin) et lus par App\Support\OicNews.
    // Catégories : « category » = valeur de Article::CATEGORIES (null = toutes) ; « slug » sert au paramètre ?categorie=.
    'news' => [
        'per_page' => 6,
        'categories' => [
            ['slug' => 'tout', 'label' => 'Tout', 'category' => null],
            ['slug' => 'actualites', 'label' => 'Actualités', 'category' => 'Actualité'],
            ['slug' => 'communiques', 'label' => 'Communiqués', 'category' => 'Communiqué'],
            ['slug' => 'evenements', 'label' => 'Événements', 'category' => 'Événement'],
        ],
        'placeholder_image' => 'images/oic/logos/oic-filigrane.svg',
        'body_placeholder' => '[Contenu de l’article à fournir par la communication]',
        // v3 : lang oic.search.no_news.
        'no_results' => 'Aucune actualité ne correspond à votre recherche.',
    ],

    // ArticleHommage.dc.html — la v3 n'a pas d'hommage : textes repris à l'identique de la maquette.
    // Photos : ordre et formats (« wide » 2 × 2, « tall » 1 × 2) de renderVals() ; aucune légende (non validée).
    'tribute' => [
        'date' => 'Octobre 2026',
        'title' => 'Hommage à Monsieur Issoufou SIDIBÉ, Directeur Général de l\'OIC',
        'dates' => '20/08/1964 — 14/10/2026',
        'portrait' => 'images/oic/hommage/dg-portrait-detoure.png',
        'portrait_alt' => 'Portrait de M. Issoufou SIDIBÉ, Directeur Général de l\'OIC',
        'lead' => 'L’Office Ivoirien des Chargeurs (OIC) rend hommage à son Directeur Général, Monsieur Issoufou SIDIBÉ, à travers les images des différentes étapes de ses obsèques.',
        'paragraphs' => [
            'De la cérémonie de levée de corps, tenue le 21 octobre 2026 à la mosquée de la Riviera 3, à Abidjan, à la prière mortuaire suivie de la haie d’honneur, le 23 octobre à Daloa, ces moments ont été marqués par le recueillement et de nombreux témoignages d’hommage.',
            'L’OIC s’incline devant la mémoire du défunt et renouvelle ses sincères condoléances à sa famille, à ses proches et à l’ensemble de ses collaborateurs.',
        ],
        'closing_name' => 'DG SIDIBE ISSOUFOU',
        'closing_quote' => '« À jamais dans nos cœurs »',
        'photos' => [
            ['src' => 'images/oic/hommage/obseques-03.jpg', 'format' => 'wide'],
            ['src' => 'images/oic/hommage/obseques-01.jpg'],
            ['src' => 'images/oic/hommage/obseques-02.jpg'],
            ['src' => 'images/oic/hommage/obseques-04.jpg'],
            ['src' => 'images/oic/hommage/obseques-05.jpg', 'format' => 'tall'],
            ['src' => 'images/oic/hommage/obseques-06.jpg'],
            ['src' => 'images/oic/hommage/obseques-07.jpg'],
            ['src' => 'images/oic/hommage/obseques-08.jpg'],
            ['src' => 'images/oic/hommage/obseques-09.jpg'],
            ['src' => 'images/oic/hommage/obseques-10.jpg'],
            ['src' => 'images/oic/hommage/obseques-11.jpg'],
            ['src' => 'images/oic/hommage/obseques-12.jpg', 'format' => 'wide'],
            ['src' => 'images/oic/hommage/obseques-13.jpg'],
            ['src' => 'images/oic/hommage/obseques-14.jpg'],
            ['src' => 'images/oic/hommage/obseques-15.jpg'],
            ['src' => 'images/oic/hommage/obseques-16.jpg'],
            ['src' => 'images/oic/hommage/obseques-17.jpg'],
            ['src' => 'images/oic/hommage/obseques-18.jpg'],
            ['src' => 'images/oic/hommage/obseques-19.jpg', 'format' => 'tall'],
            ['src' => 'images/oic/hommage/obseques-20.jpg'],
            ['src' => 'images/oic/hommage/obseques-21.jpg', 'format' => 'wide'],
            ['src' => 'images/oic/hommage/obseques-22.jpg'],
            ['src' => 'images/oic/hommage/obseques-23.jpg'],
            ['src' => 'images/oic/hommage/obseques-24.jpg'],
            ['src' => 'images/oic/hommage/obseques-25.jpg'],
            ['src' => 'images/oic/hommage/obseques-26.jpg'],
            ['src' => 'images/oic/hommage/obseques-27.jpg'],
            ['src' => 'images/oic/hommage/obseques-28.jpg'],
        ],
    ],

    // Presse.dc.html — repris de la v3 (« press »). « url » des fichiers à fournir (« # » en attendant).
    'press' => [
        'releases' => [
            ['date' => '20 mai 2026', 'title' => 'Lancement officiel de SYSANEV', 'url' => '#'],
            ['date' => '25 février 2026', 'title' => 'Engagement de la Direction générale pour 2026', 'url' => '#'],
            ['date' => 'Fin 2024', 'title' => 'Adoption du Plan Stratégique de Développement 2025-2029', 'url' => '#'],
            ['date' => 'Octobre 2024', 'title' => 'L’OIC distingué pour sa performance et sa gouvernance', 'url' => '#'],
        ],
        'press_contact' => 'Département Communication, Commercial et Marketing',
        'press_email' => '[E-mail presse à confirmer]',
        'press_kit_url' => '#',
        // Logos officiels (« inverse » : aperçu sur fond bleu nuit).
        'logos' => [
            ['file' => 'images/oic/logos/oic-logo.svg', 'alt' => 'Logo OIC en couleur', 'label' => 'Logo couleur', 'format' => 'SVG', 'inverse' => false],
            ['file' => 'images/oic/logos/oic-logo-blanc.svg', 'alt' => 'Logo OIC blanc', 'label' => 'Logo blanc sur bleu nuit', 'format' => 'SVG', 'inverse' => true],
        ],
        'photos' => [
            ['file' => 'images/oic/photos/port-abidjan.jpg', 'alt' => 'Terminal portuaire'],
            ['file' => 'images/oic/photos/port-grue.jpg', 'alt' => 'Manutention de conteneurs'],
            ['file' => 'images/oic/photos/corridor-rail-route.jpg', 'alt' => 'Corridor rail et route'],
            ['file' => 'images/oic/photos/autoroute-camions.jpg', 'alt' => 'Camions sur l’autoroute'],
            ['file' => 'images/oic/photos/convoi-savane.jpg', 'alt' => 'Convoi de camions'],
            ['file' => 'images/oic/photos/multimodal-fleuve.jpg', 'alt' => 'Rail, route et voie d’eau'],
        ],
    ],

    // Transparence.dc.html — repris de la v3 (« transparency »). Seules ISO 9001 et ISO 27001 sont des certifications (AFNOR).
    'transparency' => [
        'annual_reports' => [
            ['title' => 'Rapport annuel [2025]', 'url' => '#'],
            ['title' => 'Rapport annuel [2024]', 'url' => '#'],
            ['title' => 'Rapport annuel [2023]', 'url' => '#'],
        ],
        'csr_report_url' => '#',
        'certifications' => [
            ['src' => 'images/oic/certifications/afaq-iso9001.png', 'alt' => 'AFAQ ISO 9001 Qualité'],
            ['src' => 'images/oic/certifications/afaq-iso27001.jpg', 'alt' => 'AFAQ ISO 27001 Sécurité de l’information'],
        ],
        'afnor_url' => 'https://certificats-attestations.afnor.org',
        'ethics_code_url' => '#',
        // Vidéo de présentation du code d'éthique et de conduite (fichier dans public/, sans sous-titres pour l'instant).
        // Reprise telle quelle de la v3 ; affichée aussi par la FAQ (ResourceController@faq).
        'ethics_video' => [
            'src' => 'videos/oic/code-ethique-et-conduite.mp4',
            'title' => 'Le code d’éthique et de conduite de l’OIC en vidéo',
            'duration' => '11 min 36 s',
            'captions' => null,
        ],
        'report_kinds' => ['Corruption ou conflit d’intérêts', 'Fraude', 'Manquement au code d’éthique', 'Discrimination ou harcèlement', 'Atteinte aux données personnelles', 'Autre'],
    ],

    // Recrutement.dc.html — repris de la v3 (« careers »).
    'careers' => [
        'perks' => [
            ['title' => 'Des métiers d’avenir', 'text' => 'Logistique, transport, données, numérique, finance, juridique : une filière créatrice d’emplois.'],
            ['title' => 'Des compétences qui grandissent', 'text' => 'Gestion des carrières et des capacités, formations aux thématiques du management responsable.'],
            ['title' => 'La reconnaissance', 'text' => 'Chaque trimestre, un comité désigne en toute transparence le meilleur agent.'],
            ['title' => 'Un recrutement équitable', 'text' => 'Un comité de recrutement garantit la pertinence des besoins et le traitement conforme des candidatures.'],
        ],
        // Offres d'exemple de la maquette (« tone » du badge : info = emploi, succes = stage).
        'offers' => [
            ['type' => 'Emploi', 'tone' => 'info', 'direction' => 'DSI', 'place' => 'Abidjan', 'title' => '[Intitulé du poste — Transformation digitale]', 'deadline' => '[date]'],
            ['type' => 'Emploi', 'tone' => 'info', 'direction' => 'DOPPL', 'place' => 'Abidjan', 'title' => '[Intitulé du poste — Observatoire des transports]', 'deadline' => '[date]'],
            ['type' => 'Stage', 'tone' => 'succes', 'direction' => 'DACCSL', 'place' => 'San Pedro', 'title' => '[Stage — Assistance aux chargeurs]', 'deadline' => '[date]'],
            ['type' => 'Stage', 'tone' => 'succes', 'direction' => 'Communication', 'place' => 'Abidjan', 'title' => '[Stage — Communication digitale]', 'deadline' => '[date]'],
        ],
        'offers_note' => '[Offres d’exemple : à remplacer par les offres publiées par la DRH]',
        'domains' => ['Logistique et transport', 'Systèmes d’information', 'Finance et comptabilité', 'Ressources humaines', 'Juridique', 'Communication', 'Autre'],
        'contracts' => ['CDI', 'CDD', 'Stage', 'Alternance'],
        'retention' => '[durée]',
    ],

    // Legal.dc.html — repris de la v3 (« legal »). Clés de « documents » = sections de la route « legal »
    // (config('oic.legal_sections')). « :address », « :phone » et « :email » : coordonnées de config('oic.contact').
    'legal' => [
        'updated_at' => '[date]',
        'documents' => [
            'mentions-legales' => ['label' => 'Mentions légales', 'title' => 'Mentions légales', 'sections' => [
                ['heading' => 'Éditeur', 'text' => 'Office Ivoirien des Chargeurs (OIC), société anonyme à participation financière publique majoritaire au capital de 752 740 000 FCFA. Siège : Abidjan, :address. Tél. : :phone — :email. RCCM : [à compléter].'],
                ['heading' => 'Directeur de la publication', 'text' => 'Le Directeur général de l’OIC.'],
                ['heading' => 'Hébergement', 'text' => '[Nom, adresse et contact de l’hébergeur à compléter].'],
                ['heading' => 'Propriété intellectuelle', 'text' => 'Le logo, la charte graphique, les textes et les photos du site sont la propriété de l’OIC ou de leurs auteurs. Toute reproduction sans autorisation est interdite. Les logos officiels sont disponibles dans l’espace presse.'],
            ]],
            'confidentialite' => ['label' => 'Politique de confidentialité', 'title' => 'Politique de confidentialité', 'sections' => [
                // ISO 27701 : référentiel de la politique de protection de la vie privée (pas une certification).
                ['heading' => 'Notre engagement', 'text' => 'Conformément à sa politique de protection de la vie privée (ISO 27701) et à la loi ivoirienne de 2013 relative à la protection des données à caractère personnel, l’OIC ne collecte que les données strictement nécessaires et les protège.'],
                ['heading' => 'Données collectées', 'text' => 'Identité et coordonnées saisies dans les formulaires (contact, ticket, rendez-vous, inscription, candidature, signalement), et données techniques de navigation.'],
                ['heading' => 'Finalités et durée', 'text' => 'Répondre à vos demandes, suivre vos tickets et rendez-vous, gérer les inscriptions et candidatures. Chaque donnée est conservée pendant une durée limitée : [durées à préciser par type de traitement].'],
                ['heading' => 'Vos droits', 'text' => 'Vous disposez d’un droit d’accès, de rectification, d’opposition et de suppression. Pour l’exercer : [adresse du correspondant données personnelles]. Vous pouvez saisir l’ARTCI, autorité de protection des données en Côte d’Ivoire.'],
            ]],
            'cgu' => ['label' => 'Conditions générales d’utilisation', 'title' => 'Conditions générales d’utilisation', 'sections' => [
                ['heading' => 'Objet', 'text' => 'Les présentes conditions encadrent l’accès au site oic.ci et à ses services d’information. Les plateformes BSC, DUT, SYSANEV et Bourse de Fret disposent de leurs propres conditions.'],
                ['heading' => 'Accès au site', 'text' => 'Le site est accessible gratuitement, 24h/24 et 7j/7, sauf interruption pour maintenance ou cas de force majeure.'],
                ['heading' => 'Responsabilité', 'text' => 'L’OIC veille à l’exactitude des informations publiées, qui ont une valeur indicative. Les textes officiels font seuls foi.'],
                ['heading' => 'Liens externes', 'text' => 'Les liens vers des sites tiers sont fournis pour information ; l’OIC n’est pas responsable de leur contenu.'],
            ]],
            'cookies' => ['label' => 'Cookies', 'title' => 'Gestion des cookies', 'sections' => [
                ['heading' => 'Cookies nécessaires', 'text' => 'Indispensables au fonctionnement du site (langue, sécurité des formulaires). Ils ne peuvent pas être désactivés.'],
                ['heading' => 'Mesure d’audience', 'text' => 'Utilisés seulement avec votre accord, pour améliorer le site. [Outil de mesure à préciser].'],
                ['heading' => 'Vos choix', 'text' => 'Vous pouvez modifier vos préférences à tout moment depuis le lien « Cookies » du pied de page.'],
            ]],
        ],
    ],

];
