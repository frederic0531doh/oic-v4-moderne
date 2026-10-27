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

];
