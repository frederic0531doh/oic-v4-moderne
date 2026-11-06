<?php

/*
|--------------------------------------------------------------------------
| Contenus initiaux de la base (seeders SiteSeeder, ArticleSeeder, SeminarSeeder)
|--------------------------------------------------------------------------
|
| Repris tels quels de la v3 (oic-v3/config/oic.php « contact » et « network »,
| oic-v3/config/oic-content.php « home.news », « news.articles » et « seminars.sessions »).
| Seule différence : les 2 antennes non nommées par la v3 sont ajoutées entre crochets
| (23 antennes, CLAUDE.md), comme dans config/oic-content.php « map.antennas ».
| Ces contenus ne servent qu'au premier remplissage : ils se gèrent ensuite dans l'administration.
|
*/

return [
    'headquarters' => [
        'city' => 'Abidjan',
        'address' => 'Treichville, rue Le Havre, Zone portuaire',
        'postal_box' => '01 BP 3709 Abidjan 01',
        'phone' => '+225 27 21 25 99 33',
        'email' => 'info@oic.ci',
    ],
    'delegations' => ['San Pedro', 'Bouaké'],
    'parks' => [
        [
            'name' => 'Parc de stationnement Vridi',
            'info' => 'Formalités avant départ, repos des équipages',
        ],
        [
            'name' => 'Parc de stationnement de la Gare de Fret',
            'info' => 'Formalités avant départ, repos des équipages',
        ],
        [
            'name' => 'Parc de stationnement de Noé',
            'info' => 'Formalités avant départ, repos des équipages',
        ],
        [
            'name' => 'Parc de stationnement de Ayebo',
            'info' => 'Formalités avant départ, repos des équipages',
        ],
    ],
    'antennas' => [
        'Abidjan Yopougon',
        'Abidjan Vridi',
        'Noé',
        'Korhogo',
        'Soubré',
        'Gagnoa',
        'Daloa',
        'Duékoué',
        'Aboisso',
        'Yamoussoukro',
        'Abengourou',
        'Bondoukou',
        'Takikro',
        'Pogo',
        'Ouangolo',
        'Boundiali',
        'Bouna',
        'Odienné',
        'Man',
        'Adzopé',
        'Nigouni (Tengréla)',
        '[Antenne 22 à préciser]',
        '[Antenne 23 à préciser]',
    ],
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
    'home_news' => ['lancement-de-sysanev', 'sysanev-et-bourse-de-fret', 'trois-distinctions-performance-gouvernance'],
    'articles' => [
        [
            'slug' => 'lancement-de-sysanev',
            'featured' => true,
            'category' => 'Communiqué',
            'date' => '20 mai 2026',
            'title' => 'L’OIC lance officiellement SYSANEV, une plateforme au service des importateurs',
            'excerpt' => 'Un outil moderne d’aide à la décision pour mieux maîtriser et anticiper le coût des importations.',
            'image' => 'images/oic/photos/sysanev-lancement.jpg',
            'image_alt' => 'Tableaux de bord de données sur tablette, devant un port, un avion et un camion',
            'article' => [
                'crumb' => 'Lancement de SYSANEV',
                'title' => 'L’OIC lance officiellement SYSANEV, une plateforme au service des importateurs ivoiriens',
                'reading_time' => 'Lecture 3 min',
                'lead' => 'Le 19 mai 2026 à Abidjan, l’Office Ivoirien des Chargeurs a présenté son Système d’Analyse et d’Évaluation des Opérations d’Importation, un outil moderne d’aide à la décision.',
                'image_alt' => 'Tableaux de bord de données sur tablette, devant un port, un avion et un camion',
                'image_caption' => '[Légende et crédit photo à préciser]',
                'body' => [
                    [
                        'type' => 'p',
                        'text' => 'Face à l’imprévisibilité des coûts d’importation, SYSANEV met à la disposition des chargeurs, et en premier lieu des importateurs, un espace d’intelligence économique pour piloter leur chaîne d’approvisionnement de façon efficace et rentable.',
                    ],
                    [
                        'type' => 'h2',
                        'text' => 'Prévoir, évaluer, simuler, optimiser',
                    ],
                    [
                        'type' => 'p',
                        'text' => 'La plateforme permet de prévoir les importations, d’évaluer les risques douaniers, de simuler le coût total d’une opération et d’optimiser les opérations commerciales. Elle vise une meilleure planification financière, une réduction du risque lié aux variations de coûts et une compétitivité accrue des importateurs.',
                    ],
                    [
                        'type' => 'quote',
                        'text' => '« [Citation de la Direction générale lors du lancement, à fournir par la communication] »',
                    ],
                    [
                        'type' => 'h2',
                        'text' => 'Pour toute la chaîne du commerce',
                    ],
                    [
                        'type' => 'p',
                        'text' => 'SYSANEV s’adresse aux importateurs, aux commissionnaires en douane, aux institutions publiques, aux banques et aux organes de régulation. Il remplace le simulateur de coûts et s’inscrit dans l’orientation du PSD 2025-2029 qui mise sur le digital pour mieux servir les chargeurs.',
                    ],
                ],
                'cta' => [
                    'text' => 'Découvrez la plateforme',
                    'label' => 'En savoir plus sur SYSANEV',
                    'route' => 'services.sysanev',
                ],
                'related' => [
                    'sysanev-et-bourse-de-fret',
                    'renforcer-transparence-efficacite-importations',
                    'trois-distinctions-performance-gouvernance',
                ],
            ],
        ],
        [
            'slug' => 'renforcer-transparence-efficacite-importations',
            'category' => 'Actualité',
            'date' => '23 mai 2026',
            'title' => 'Renforcer la transparence et l’efficacité des importations grâce aux outils technologiques',
            'excerpt' => 'Les autorités misent sur le numérique pour fluidifier les opérations d’importation.',
            'image' => 'images/oic/photos/multimodal-fleuve.jpg',
            'image_alt' => 'Rail, route et voie d’eau',
        ],
        [
            'slug' => 'sysanev-et-bourse-de-fret',
            'category' => 'Actualité',
            'date' => 'Mai 2026',
            'title' => 'SYSANEV et Bourse de Fret : des outils de digitalisation de l’importation et du transport',
            'excerpt' => 'Deux plateformes numériques pour moderniser la chaîne logistique ivoirienne.',
            'image' => 'images/oic/photos/train-camions.jpg',
            'image_alt' => 'Train de conteneurs et camions',
        ],
        [
            'slug' => 'engagement-direction-generale-2026',
            'category' => 'Communiqué',
            'date' => '25 février 2026',
            'title' => 'La Direction générale renouvelle son engagement pour une logistique moderne et durable',
            'excerpt' => 'Gouvernance, qualité de service, responsabilité sociétale et performance au cœur de l’engagement.',
            'image' => 'images/oic/photos/port-abidjan.jpg',
            'image_alt' => 'Terminal portuaire',
        ],
        [
            'slug' => 'plan-strategique-developpement-2025-2029',
            'category' => 'Communiqué',
            'date' => 'Fin 2024',
            'title' => 'L’OIC adopte son Plan Stratégique de Développement 2025-2029',
            'excerpt' => 'Un deuxième PSD qui fixe la vision et les nouvelles ambitions de l’Office.',
            'image' => 'images/oic/photos/corridor-rail-route.jpg',
            'image_alt' => 'Corridor rail et route',
        ],
        [
            'slug' => 'trois-distinctions-performance-gouvernance',
            'category' => 'Événement',
            'date' => 'Octobre 2024',
            'title' => 'Trois distinctions pour la performance et la gouvernance de l’OIC',
            'excerpt' => 'Super Prix de la performance et de la gouvernance des entreprises publiques, et deux 2es prix.',
            'home_excerpt' => 'Dont le Super Prix de la performance et de la gouvernance des entreprises publiques.',
            'image' => 'images/oic/photos/port-grue.jpg',
            'image_alt' => 'Terminal portuaire',
        ],
        [
            'slug' => 'seminaire-formation-chargeurs-compte-rendu',
            'category' => 'Événement',
            'date' => '[Date]',
            'title' => '[Séminaire de formation des chargeurs — compte rendu]',
            'excerpt' => '[Résumé à rédiger]',
            'image' => null,
            'image_alt' => '',
        ],
    ],
    'seminars' => [
        [
            'id' => 'commerce-international',
            'kind' => 'Séminaire',
            'place' => 'Abidjan',
            'title' => 'Techniques du commerce international pour les chargeurs',
            'audience' => 'Importateurs, exportateurs, transitaires',
        ],
        [
            'id' => 'bsc-dut',
            'kind' => 'Atelier',
            'place' => 'San Pedro',
            'title' => 'Maîtriser le BSC en ligne et le DUT',
            'audience' => 'Chargeurs, commissionnaires en douane',
        ],
        [
            'id' => 'sysanev',
            'kind' => 'Atelier',
            'place' => 'Abidjan',
            'title' => 'Anticiper ses coûts d’importation avec SYSANEV',
            'audience' => 'Importateurs, banques',
        ],
        [
            'id' => 'logistique-durable',
            'kind' => 'Colloque',
            'place' => 'Bouaké',
            'title' => 'Logistique durable et responsabilité sociétale',
            'audience' => 'Acteurs de la chaîne logistique',
        ],
    ],
];
