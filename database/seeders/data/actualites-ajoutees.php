<?php

/*
|--------------------------------------------------------------------------
| Actualités ajoutées après le lancement du site (ArticleSeeder::seedAddedArticles)
|--------------------------------------------------------------------------
|
| Contrairement aux contenus initiaux (contenus-initiaux.php), chaque actualité est ajoutée
| à une base déjà remplie si son slug n'y est pas encore : elle arrive ainsi au déploiement
| (migration 2026_12_07_112940_seed_sysanev_san_pedro_article) comme sur une base neuve.
| Même forme que « articles » de contenus-initiaux.php, plus « source », « published_at »
| et « translations » (version anglaise). Les articles repris d'un média citent leur source :
| « source.url » est l'URL canonique de la page article.
|
*/

return [
    [
        'slug' => 'sysanev-presente-aux-operateurs-economiques-de-san-pedro',
        'category' => 'Actualité',
        'date' => '6 décembre 2026',
        'published_at' => '2026-12-06 09:21:11',
        'title' => 'Le SYSANEV présenté aux opérateurs économiques de San Pedro',
        'excerpt' => 'L’OIC a présenté sa plateforme d’anticipation des coûts et des risques d’importation aux acteurs privés et publics de San Pedro.',
        'image' => 'images/oic/photos/sysanev-sensibilisation-san-pedro.jpg',
        'image_alt' => 'Photo de groupe des participants à la séance de sensibilisation au SYSANEV, à San Pedro',
        'source' => [
            'name' => 'Agence Ivoirienne de Presse (AIP)',
            'url' => 'https://www.aip.ci/cote-divoire-aip-le-sysanev-presente-aux-operateurs-economiques-de-san-pedro-pour-mieux-maitriser-les-couts-dimportation/',
        ],
        'article' => [
            'crumb' => 'Le SYSANEV à San Pedro',
            'title' => 'Le SYSANEV présenté aux opérateurs économiques de San Pedro pour mieux maîtriser les coûts d’importation',
            'reading_time' => 'Lecture 3 min',
            'lead' => 'San Pedro, 6 déc 2026 (AIP) – L’Office ivoirien des chargeurs (OIC) a présenté aux opérateurs économiques de San Pedro une plateforme numérique destinée à améliorer l’anticipation des coûts et des risques liés aux opérations d’importation, en vue de renforcer la transparence et la compétitivité des activités commerciales.',
            'image_alt' => 'Photo de groupe des participants à la séance de sensibilisation au SYSANEV, à San Pedro',
            'image_caption' => 'Les participants à l’atelier de sensibilisation au SYSANEV, jeudi 3 décembre 2026, à San Pedro. Photo : AIP',
            'body' => [
                ['type' => 'p', 'text' => 'Dénommé Système d’analyse et d’évaluation des opérations d’importation (SYSANEV), cet outil a été présenté jeudi 3 décembre 2026 aux acteurs du secteur privé et de l’administration publique, au cours d’une séance de sensibilisation organisée par l’OIC.'],
                ['type' => 'p', 'text' => 'La présentation, assurée par Loukou Fulgence Kouamé, du cabinet partenaire de l’OIC, a permis aux participants de découvrir les fonctionnalités de la plateforme, notamment à travers un cas pratique portant sur l’optimisation du coût de revient des marchandises importées.'],
                ['type' => 'p', 'text' => 'Le SYSANEV permet notamment de simuler les coûts d’importation, d’intégrer les droits et taxes douaniers, les Incoterms et les frais logistiques, ainsi que d’effectuer des analyses prévisionnelles et d’évaluer les risques liés aux opérations commerciales.'],
                ['type' => 'p', 'text' => 'Il offre également des fonctionnalités de vérification des valeurs déclarées des marchandises, de leur classement tarifaire et des procédures douanières, ainsi que des tableaux de bord et des indicateurs de suivi logistique.'],
                ['type' => 'p', 'text' => 'S’exprimant à cette occasion, le conseiller technique chargé de la logistique à l’OIC, Luc Kambou, a souligné l’importance de disposer d’informations fiables sur la structure des coûts pour les importateurs, les commerçants et les industriels.'],
                ['type' => 'p', 'text' => 'Il a indiqué que la plateforme vise à leur offrir une meilleure visibilité sur les dépenses liées à leurs opérations, tout en contribuant à la transparence des échanges commerciaux. Il a invité les acteurs concernés à s’approprier cet outil.'],
                ['type' => 'p', 'text' => 'Le premier vice-président du comité régional des chargeurs, Arnaud Sahifo, a salué cette initiative, estimant qu’une meilleure connaissance de la composition des coûts permettrait aux acteurs de la chaîne logistique de mieux cerner leurs contraintes et d’identifier des pistes d’amélioration de leur compétitivité.'],
                ['type' => 'p', 'text' => 'La rencontre s’est déroulée en présence de représentants d’entreprises privées, d’organisations professionnelles et de plusieurs administrations publiques, notamment les Douanes, les Affaires maritimes, la Gendarmerie, les Eaux et Forêts et la Police.'],
                ['type' => 'p', 'text' => 'Destiné notamment aux importateurs, transitaires, commissionnaires en douane, transporteurs et administrations publiques, le SYSANEV a été officiellement lancé le 19 mai 2026 à Abidjan, en présence de membres de la Confédération générale des entreprises de Côte d’Ivoire (CGECI).'],
            ],
            'cta' => [
                'text' => 'Découvrez la plateforme',
                'label' => 'En savoir plus sur SYSANEV',
                'route' => 'services.sysanev',
            ],
            'related' => [
                'lancement-de-sysanev',
                'sysanev-et-bourse-de-fret',
                'renforcer-transparence-efficacite-importations',
            ],
        ],
        'translations' => [
            'en' => [
                'title' => 'SYSANEV presented to economic operators in San Pedro',
                'date_label' => '6 December 2026',
                'excerpt' => 'The OIC presented its platform for anticipating import costs and risks to private and public stakeholders in San Pedro.',
                'headline' => 'SYSANEV presented to economic operators in San Pedro to better control import costs',
                'crumb' => 'SYSANEV in San Pedro',
                'reading_time' => '3 min read',
                'lead' => 'San Pedro, 6 Dec 2026 (AIP) – The Office Ivoirien des Chargeurs (OIC) presented to economic operators in San Pedro a digital platform designed to improve the anticipation of costs and risks related to import operations, in order to strengthen the transparency and competitiveness of commercial activities.',
                'body' => "Called the Import Operations Analysis and Evaluation System (SYSANEV), the tool was presented on Thursday 3 December 2026 to private-sector and public-administration stakeholders, during an awareness session organised by the OIC.\n\n"
                    ."The presentation, given by Loukou Fulgence Kouamé of the OIC’s partner firm, allowed participants to discover the platform’s features, in particular through a case study on optimising the cost price of imported goods.\n\n"
                    ."SYSANEV makes it possible to simulate import costs, to factor in customs duties and taxes, Incoterms and logistics fees, and to carry out forecasts and assess the risks related to commercial operations.\n\n"
                    ."It also offers features for checking the declared value of goods, their tariff classification and customs procedures, as well as dashboards and logistics monitoring indicators.\n\n"
                    ."Speaking on the occasion, the OIC’s technical adviser for logistics, Luc Kambou, stressed the importance for importers, traders and manufacturers of having reliable information on the structure of their costs.\n\n"
                    ."He explained that the platform aims to give them better visibility of the expenses related to their operations, while contributing to the transparency of trade. He invited the stakeholders concerned to make the tool their own.\n\n"
                    ."The first vice-president of the regional shippers’ committee, Arnaud Sahifo, welcomed the initiative, saying that a better understanding of how costs are made up would help players in the logistics chain to better identify their constraints and ways of improving their competitiveness.\n\n"
                    ."The meeting was attended by representatives of private companies, professional organisations and several public administrations, including Customs, Maritime Affairs, the Gendarmerie, Water and Forestry and the Police.\n\n"
                    .'Intended in particular for importers, freight forwarders, customs brokers, carriers and public administrations, SYSANEV was officially launched on 19 May 2026 in Abidjan, in the presence of members of the General Confederation of Enterprises of Côte d’Ivoire (CGECI).',
                'image_alt' => 'Group photo of the participants in the SYSANEV awareness session in San Pedro',
                'image_caption' => 'Participants in the SYSANEV awareness workshop, Thursday 3 December 2026, in San Pedro. Photo: AIP',
            ],
        ],
    ],
];
