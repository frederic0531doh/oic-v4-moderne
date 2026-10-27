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

        // Bandeau plein écran : 4 diapositives (tableau « base »).
        'slides' => [
            [
                'image' => 'images/oic/photos/port-abidjan.jpg',
                'eyebrow' => 'Office Ivoirien des Chargeurs',
                'title' => 'Le catalyseur d’une logistique nationale moderne et durable',
                'subtitle' => 'Au service des chargeurs et de la compétitivité de la Côte d’Ivoire.',
                'cta' => 'Découvrir nos services',
                'route' => 'services.portal',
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
                'image' => 'images/oic/photos/corridor-rail-route.jpg',
                'eyebrow' => 'Route · Rail · Mer',
                'title' => 'Aux côtés des chargeurs sur toute la chaîne des transports',
                'subtitle' => 'Un siège, 2 délégations régionales et 23 antennes sur le territoire.',
                'cta' => 'Trouver une antenne',
                'route' => 'contact.map',
            ],
            [
                'image' => 'images/oic/photos/autoroute-camions.jpg',
                'eyebrow' => 'Bourse de Fret',
                'title' => 'Chargeurs et transporteurs routiers, mis en relation',
                'subtitle' => 'Trouvez un transporteur ou du fret en quelques clics.',
                'cta' => 'Portail Chargeurs',
                'route' => 'services.portal',
            ],
        ],

        // Carte « Suivi express » (tableau « trackDefs »).
        'tracks' => [
            ['label' => 'BSC', 'field' => 'Numéro de BSC', 'placeholder' => 'Ex. BSC-2026-000000'],
            ['label' => 'DUT', 'field' => 'Numéro de DUT', 'placeholder' => 'Ex. DUT-2026-000000'],
            ['label' => 'Ticket', 'field' => 'Numéro de ticket', 'placeholder' => 'Ex. TCK-000000'],
        ],

        // Bandeau défilant (tableau « ticker »).
        'ticker' => [
            'Bordereau de Suivi des Cargaisons',
            'Document Unique de Transport',
            'SYSANEV',
            'Bourse de Fret',
            'Route · Rail · Mer',
            '1 siège · 2 délégations · 23 antennes',
            'Certifié ISO 9001 et ISO 27001',
            'Séminaires & formations',
            'Observatoire logistique',
        ],

        // Mosaïque des services (hors tuile SYSANEV). « icon » : doc, truck, link, cap, help.
        'services' => [
            ['sigle' => 'BSC', 'title' => 'Bordereau de Suivi des Cargaisons', 'text' => 'Traçabilité des marchandises à l’import et à l’export, arrimée au GUCE.', 'cta' => 'Accéder au BSC', 'route' => 'services.portal', 'span' => 'span 2', 'icon' => 'doc'],
            ['sigle' => 'DUT', 'title' => 'Document Unique de Transport', 'text' => 'Suivi du transport routier de marchandises, en vigueur depuis 2018.', 'cta' => 'Éditer un DUT', 'route' => 'services.portal', 'span' => 'span 2', 'icon' => 'truck'],
            ['sigle' => 'FRET', 'title' => 'Bourse de Fret', 'text' => 'Mise en relation des chargeurs et des transporteurs routiers.', 'cta' => 'Accéder', 'route' => 'services.portal', 'span' => 'span 1', 'icon' => 'link'],
            ['sigle' => 'FORM', 'title' => 'Séminaires & formations', 'text' => 'Séminaires, ateliers et colloques.', 'cta' => 'Calendrier', 'route' => 'services.seminars', 'span' => 'span 1', 'icon' => 'cap'],
            ['sigle' => 'AIDE', 'title' => 'Ticketing & Support', 'text' => 'Créez une demande et suivez son traitement.', 'cta' => 'Créer un ticket', 'route' => 'services.ticketing', 'span' => 'span 2', 'icon' => 'help'],
        ],

        // Schéma « Notre réseau » : positions indicatives des 23 antennes (tableau « pts »).
        // À remplacer par les positions de la Cartographie OIC.
        'antennas' => [
            [200, 250], [230, 300], [260, 330], [300, 300], [360, 320], [390, 270], [420, 230], [350, 230],
            [230, 210], [190, 180], [330, 120], [380, 150], [430, 180], [180, 330], [160, 260], [120, 200],
            [90, 160], [250, 120], [310, 70], [200, 90], [440, 300], [410, 360], [230, 370],
        ],

        // Actualités « À la une » (l'hommage en premier).
        // Les identifiants (slug) des deux articles sont provisoires, en attendant les articles réels.
        'news' => [
            ['route' => 'news.tribute', 'image' => 'images/oic/hommage/obseques-03.jpg', 'alt' => 'Haie d’honneur lors des obsèques de M. Issoufou SIDIBÉ', 'cat' => 'Hommage', 'date' => 'Octobre 2026', 'title' => 'Hommage à Monsieur Issoufou SIDIBÉ, Directeur Général de l’OIC', 'text' => 'L’OIC rend hommage à son Directeur Général à travers les images des différentes étapes de ses obsèques.'],
            ['route' => 'news.show', 'params' => ['slug' => 'lancement-sysanev'], 'image' => 'images/oic/photos/abidjan-multimodal.jpg', 'alt' => 'Corridor multimodal à Abidjan', 'cat' => 'Communiqué', 'date' => '20 mai 2026', 'title' => 'L’OIC lance officiellement SYSANEV, une plateforme au service des importateurs', 'text' => 'Un outil moderne d’aide à la décision pour mieux maîtriser et anticiper le coût des importations.'],
            ['route' => 'news.show', 'params' => ['slug' => 'sysanev-bourse-de-fret'], 'image' => 'images/oic/photos/train-camions.jpg', 'alt' => 'Train de conteneurs et camions', 'cat' => 'Actualité', 'date' => 'Mai 2026', 'title' => 'SYSANEV et Bourse de Fret : des outils de digitalisation de l’importation et du transport', 'text' => 'Deux plateformes numériques pour moderniser la chaîne logistique ivoirienne.'],
        ],
    ],

    // PortailChargeurs.dc.html
    'portal' => [

        // Onglet « Offres numériques » (tableau « digital ») ; « platform » = clé de config('oic.platforms').
        'digital' => [
            [
                'sigle' => 'BSC',
                'title' => 'Bordereau de Suivi des Cargaisons',
                'since' => 'Arrimé au GUCE depuis le 18 septembre 2020',
                'text' => 'Outil électronique de traçabilité des marchandises en provenance et à destination de la Côte d’Ivoire, qui facilite et anticipe la procédure de dédouanement.',
                'points' => ['Collecte de données pour les statistiques d’import et d’export', 'Fenêtre « Navire-équipage » : sûreté et sécurité des marchandises et du navire', 'Obtention en ligne, 24h/7'],
                'cta' => 'Accéder au BSC en ligne',
                'platform' => 'bsc',
            ],
            [
                'sigle' => 'DUT',
                'title' => 'Document Unique de Transport',
                'since' => 'En vigueur depuis le 1er juin 2018',
                'text' => 'Outil de suivi du trafic routier de marchandises, il remplace la lettre de voiture nationale, internationale et la feuille de route.',
                'points' => ['Traçabilité du voyage et matérialisation du contrat', 'Sécurisation des relations entre transporteur et affréteur', 'Statistiques sur le trafic de marchandises et de camions'],
                'cta' => 'Éditer un DUT',
                'platform' => 'dut',
            ],
            [
                'sigle' => 'FRET',
                'title' => 'Bourse de Fret électronique',
                'since' => 'Projet de l’OIC',
                'text' => 'Plateforme de mise en relation des chargeurs et des transporteurs routiers pour une gestion rationnelle du fret.',
                'points' => ['Offres de fret et capacités de transport', 'Mise en relation chargeurs et transporteurs', '[Fonctionnalités détaillées à confirmer]'],
                'cta' => 'Accéder à la Bourse de Fret',
                'platform' => 'bourse_fret',
            ],
            [
                'sigle' => 'GEO',
                'title' => 'Géolocalisation des convois',
                'since' => 'Suivi du transport routier',
                'text' => 'Suivi en temps réel des camions de transport de marchandises sur le territoire ivoirien.',
                'points' => ['Position de l’ensemble des camions du convoi', 'Historique des déplacements et points d’intérêt', 'Zones de geofencing et corridors'],
                'cta' => 'Se connecter au suivi',
                'platform' => 'geolocalisation',
            ],
        ],

        // Onglet « Offres de terrain » (tableau « field »).
        'field' => [
            ['kind' => 'Infrastructure', 'title' => 'Parcs de stationnement des camions', 'text' => 'Dans les zones portuaires d’Abidjan et de San Pedro, ils fluidifient les axes routiers et offrent des espaces de repos aux équipages.', 'points' => ['Formalités avant le départ des camions', 'Espaces de repos pour les chauffeurs', 'Gardiennage 24h/24'], 'cta' => 'Voir sur la carte', 'route' => 'contact.map'],
            ['kind' => 'Infrastructure', 'title' => 'Entrepôt réel sous douane', 'text' => 'Infrastructure d’appui au commerce pour les opérateurs économiques à l’import.', 'points' => ['Dédouanement fractionné des marchandises', 'Stockage de longue durée', 'Tarifs préférentiels'], 'cta' => 'Demander une réservation', 'route' => 'contact.index'],
            ['kind' => 'Service', 'title' => 'Transit', 'text' => 'Facilite et sécurise le transfert et la mise en entrepôt des marchandises à l’import, conformément au régime douanier IM 7 (ex D11).', 'points' => ['Transfert sécurisé', 'Mise en entrepôt conforme'], 'cta' => 'Nous contacter', 'route' => 'contact.index'],
            ['kind' => 'Service', 'title' => 'Escorte', 'text' => 'Suivi physique des véhicules de transport de marchandises, du départ à l’arrivée, avec la participation des forces de défense et de sécurité.', 'points' => ['Sur tout le territoire ivoirien', 'Couplée à la géolocalisation'], 'cta' => 'Demander une escorte', 'route' => 'contact.index'],
            ['kind' => 'Adhésion', 'title' => 'Carte du chargeur', 'text' => 'Service d’adhésion qui identifie le chargeur auprès de l’OIC et facilite l’accès à ses services.', 'points' => ['[Modalités d’adhésion à confirmer]', 'Accès facilité aux offres'], 'cta' => 'Prendre rendez-vous', 'route' => 'contact.appointment'],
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

    // Sysanev.dc.html — questions fréquentes (tableau « qs »).
    'sysanev' => [
        'faq' => [
            ['q' => 'SYSANEV remplace-t-il le simulateur de coûts ?', 'a' => 'Oui. SYSANEV reprend la simulation du coût total d’une importation et y ajoute la prévision, l’évaluation des risques douaniers et l’optimisation.'],
            ['q' => 'Qui peut utiliser SYSANEV ?', 'a' => 'Les importateurs, les commissionnaires en douane, les institutions publiques, les banques et les organes de régulation.'],
            ['q' => 'Le service est-il payant ?', 'a' => '[Conditions d’accès et tarifs à confirmer par l’OIC.]'],
            // La maquette cite aussi « (ISO 27701) » pour la protection des données personnelles : mention retirée,
            // l’OIC n’étant certifié qu’ISO 9001 et ISO 27001 (AFNOR). À confirmer par l’OIC.
            ['q' => 'Mes données sont-elles protégées ?', 'a' => 'Oui. SYSANEV relève de la politique de sécurité de l’information (ISO 27001) et de protection des données personnelles de l’OIC.'],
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
        // Sessions (tableau « list ») : dates et lieux à fournir par la DACCSL.
        // « id » : identifiant transmis par le formulaire d'inscription (champ session_id).
        'sessions' => [
            ['id' => 'commerce-international-abidjan', 'month' => '[Mois]', 'day' => '[JJ]', 'kind' => 'Séminaire', 'place' => 'Abidjan', 'title' => 'Techniques du commerce international pour les chargeurs', 'audience' => 'Importateurs, exportateurs, transitaires'],
            ['id' => 'bsc-dut-san-pedro', 'month' => '[Mois]', 'day' => '[JJ]', 'kind' => 'Atelier', 'place' => 'San Pedro', 'title' => 'Maîtriser le BSC en ligne et le DUT', 'audience' => 'Chargeurs, commissionnaires en douane'],
            ['id' => 'sysanev-abidjan', 'month' => '[Mois]', 'day' => '[JJ]', 'kind' => 'Atelier', 'place' => 'Abidjan', 'title' => 'Anticiper ses coûts d’importation avec SYSANEV', 'audience' => 'Importateurs, banques'],
            ['id' => 'logistique-durable-bouake', 'month' => '[Mois]', 'day' => '[JJ]', 'kind' => 'Colloque', 'place' => 'Bouaké', 'title' => 'Logistique durable et responsabilité sociétale', 'audience' => 'Acteurs de la chaîne logistique'],
        ],
        'profiles' => ['Importateur', 'Exportateur', 'Transitaire', 'Commissionnaire en douane', 'Transporteur', 'Autre'],
        // « Supports à télécharger » : liens vers le Centre de documentation.
        'materials' => [
            ['format' => 'PDF', 'name' => '[Support de formation — commerce international]'],
            ['format' => 'PDF', 'name' => '[Support de formation — BSC et DUT]'],
            ['format' => 'PDF', 'name' => '[Support — sensibilisation RSE des chauffeurs]'],
        ],
    ],

];
