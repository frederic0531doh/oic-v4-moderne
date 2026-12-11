<?php

/*
|--------------------------------------------------------------------------
| Actualités ajoutées après le lancement du site (ArticleSeeder::seedAddedArticles)
|--------------------------------------------------------------------------
|
| Contrairement aux contenus initiaux (contenus-initiaux.php), chaque actualité est ajoutée
| à une base déjà remplie si son slug n'y est pas encore : elle arrive ainsi au déploiement
| (migrations 2026_12_07_112940_seed_sysanev_san_pedro_article,
| 2026_12_11_091529_seed_comite_chargeurs_korhogo_article et
| 2026_12_11_092407_seed_comite_chargeurs_man_article) comme sur une base neuve.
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
    [
        'slug' => 'transporteurs-assemblee-generale-comite-chargeurs-korhogo',
        'category' => 'Événement',
        'date' => '9 décembre 2026',
        'published_at' => '2026-12-09 10:00:00',
        'title' => 'Korhogo : les transporteurs exposent leurs difficultés au comité des chargeurs',
        'excerpt' => 'Tracasseries routières, surcharge des camions, manque d’aires de repos : les transporteurs ont fait entendre leurs préoccupations à l’assemblée générale du comité des chargeurs de Korhogo.',
        'image' => 'images/oic/photos/assemblee-generale-comite-chargeurs-korhogo.jpg',
        'image_alt' => 'Photo de groupe des participants à l’assemblée générale du comité des chargeurs, devant la préfecture de Korhogo',
        'source' => [
            'name' => 'Agence Ivoirienne de Presse (AIP)',
            'url' => 'https://www.aip.ci/cote-divoire-aip-transport-routier-les-transporteurs-exposent-leurs-difficultes-a-lassemblee-generale-du-comite-des-chargeurs-a-korhogo/',
        ],
        'article' => [
            'crumb' => 'Comité des chargeurs de Korhogo',
            'title' => 'Transport routier : les transporteurs exposent leurs difficultés à l’assemblée générale du comité des chargeurs à Korhogo',
            'reading_time' => 'Lecture 3 min',
            'lead' => 'Korhogo, 9 déc 2026 (AIP) – Les acteurs du transport routier ont présenté leurs difficultés, notamment les tracasseries routières, la surcharge des camions et l’insuffisance des aires de repos, mardi 8 décembre 2026 à la préfecture de Korhogo, lors de l’assemblée générale annuelle du comité des chargeurs organisée à l’initiative de l’Office ivoirien des chargeurs (OIC).',
            'image_alt' => 'Photo de groupe des participants à l’assemblée générale du comité des chargeurs, devant la préfecture de Korhogo',
            'image_caption' => 'Photo de groupe au terme de l’assemblée générale du comité des chargeurs, mardi 8 décembre 2026, à Korhogo. Photo : AIP',
            'body' => [
                ['type' => 'p', 'text' => 'La rencontre était présidée par le préfet de région, Karim Diarrassouba, en présence des forces de défense et de sécurité et des acteurs du secteur. Le maire de Korhogo y était représenté par son adjoint, Fanioro Coulibaly.'],
                ['type' => 'p', 'text' => 'Le préfet a souligné l’importance de cette assemblée générale dans la recherche de solutions durables. Il a mis en garde contre la surcharge, qui menace la sécurité routière et la préservation des infrastructures : le passage de centaines de camions surchargés dégrade les routes et accroît le risque d’accidents.'],
                ['type' => 'p', 'text' => 'Porte-parole des transporteurs, Coulibaly Enza, secrétaire général adjoint du Haut Conseil du patronat des entreprises de transport routier (délégation régionale du Poro), a indiqué que les tracasseries routières coûtent entre 150 000 et 200 000 FCFA par mois à chaque poids lourd.'],
                ['type' => 'p', 'text' => 'Il a également déploré le manque d’aires de repos, qui contraint les chauffeurs à stationner dans des endroits improvisés et peu sûrs.'],
                ['type' => 'p', 'text' => 'Sur la question de la surcharge, il a estimé que la responsabilité est partagée entre plusieurs acteurs de la chaîne de transport, et a dénoncé la circulation en Côte d’Ivoire de camions de plus de 80 tonnes, alors que le Mali respecte une limite de 54 tonnes.'],
                ['type' => 'p', 'text' => 'Représentant le directeur général de l’OIC, Nelly Rolande s’est félicitée de la mise en place effective du comité des chargeurs de Korhogo et a rappelé le rôle de facilitation de l’Office.'],
                ['type' => 'p', 'text' => 'Elle a présenté le document unique de transport (DUT) et la bourse électronique de fret comme des outils destinés à améliorer les opérations des chargeurs et des transporteurs, et a réaffirmé l’engagement de l’OIC à poursuivre la sensibilisation et à offrir de meilleurs services aux acteurs du secteur.'],
                ['type' => 'p', 'text' => 'Au terme des travaux, des mesures visant à faciliter l’activité des transporteurs ont été annoncées, ainsi que des sessions de formation destinées à renforcer leurs capacités et à améliorer leurs pratiques professionnelles.'],
            ],
            'cta' => [
                'text' => 'Découvrez les services en ligne de l’OIC',
                'label' => 'Accéder au Portail Chargeurs',
                'route' => 'services.portal',
            ],
            'related' => [
                'sysanev-et-bourse-de-fret',
                'comite-chargeurs-man-qualification-conducteurs-routiers',
                'sysanev-presente-aux-operateurs-economiques-de-san-pedro',
            ],
        ],
        'translations' => [
            'en' => [
                'title' => 'Korhogo: carriers set out their difficulties to the shippers’ committee',
                'date_label' => '9 December 2026',
                'excerpt' => 'Roadside harassment, overloaded trucks, a lack of rest areas: carriers voiced their concerns at the general assembly of the Korhogo shippers’ committee.',
                'headline' => 'Road transport: carriers set out their difficulties at the general assembly of the shippers’ committee in Korhogo',
                'crumb' => 'Korhogo shippers’ committee',
                'reading_time' => '3 min read',
                'lead' => 'Korhogo, 9 Dec 2026 (AIP) – Road transport operators set out their difficulties, including roadside harassment, truck overloading and the lack of rest areas, on Tuesday 8 December 2026 at the Korhogo prefecture, during the annual general assembly of the shippers’ committee organised at the initiative of the Office Ivoirien des Chargeurs (OIC).',
                'body' => "The meeting was chaired by the regional prefect, Karim Diarrassouba, in the presence of the defence and security forces and sector stakeholders. The mayor of Korhogo was represented by his deputy, Fanioro Coulibaly.\n\n"
                    ."The prefect stressed the importance of the general assembly in the search for lasting solutions. He warned against overloading, which threatens road safety and the preservation of infrastructure: hundreds of overloaded trucks damage the roads and increase the risk of accidents.\n\n"
                    ."Speaking for the carriers, Coulibaly Enza, deputy secretary general of the High Council of Road Transport Employers (Poro regional delegation), said that roadside harassment costs each heavy truck between 150,000 and 200,000 FCFA a month.\n\n"
                    ."He also deplored the lack of rest areas, which forces drivers to park in improvised and unsafe places.\n\n"
                    ."On overloading, he said that responsibility is shared between several players in the transport chain, and denounced the circulation in Côte d’Ivoire of trucks of more than 80 tonnes, whereas Mali respects a 54-tonne limit.\n\n"
                    ."Representing the Director General of the OIC, Nelly Rolande welcomed the effective establishment of the Korhogo shippers’ committee and recalled the Office’s facilitation role.\n\n"
                    ."She presented the single transport document (DUT) and the electronic freight exchange as tools to improve the operations of shippers and carriers, and reaffirmed the OIC’s commitment to continuing awareness-raising and offering better services to the sector’s players.\n\n"
                    .'At the close of the meeting, measures to make carriers’ work easier were announced, along with training sessions to build their capacity and improve their professional practices.',
                'image_alt' => 'Group photo of the participants in the shippers’ committee general assembly, in front of the Korhogo prefecture',
                'image_caption' => 'Group photo at the end of the shippers’ committee general assembly, Tuesday 8 December 2026, in Korhogo. Photo: AIP',
            ],
        ],
    ],
    [
        'slug' => 'comite-chargeurs-man-qualification-conducteurs-routiers',
        'category' => 'Événement',
        'date' => '10 décembre 2026',
        'published_at' => '2026-12-10 10:59:37',
        'title' => 'Le comité des chargeurs de Man plaide pour une meilleure qualification des conducteurs routiers',
        'excerpt' => 'Réuni en assemblée générale à la préfecture de Man, le comité des chargeurs a appelé les transporteurs à faire de la formation des conducteurs une priorité pour prévenir les accidents.',
        'image' => 'images/oic/photos/autoroute-camions.jpg',
        'image_alt' => 'Camions de marchandises circulant sur une route bordée de végétation',
        'source' => [
            'name' => 'Agence Ivoirienne de Presse (AIP)',
            'url' => 'https://www.aip.ci/cote-divoire-aip-le-comite-des-chargeurs-de-man-plaide-pour-une-meilleure-qualification-des-conducteurs-routiers/',
        ],
        'article' => [
            'crumb' => 'Comité des chargeurs de Man',
            'title' => 'Le Comité des chargeurs de Man plaide pour une meilleure qualification des conducteurs routiers',
            'reading_time' => 'Lecture 3 min',
            'lead' => 'Man, 10 déc 2026 (AIP) – Le Comité des chargeurs de Man a appelé les professionnels du transport à faire de la formation et de la qualification des conducteurs routiers une priorité dans la prévention des accidents de la circulation, lors de son assemblée générale tenue mardi 8 décembre 2026 à la préfecture de Man.',
            'image_alt' => 'Camions de marchandises circulant sur une route bordée de végétation',
            'image_caption' => 'Photo d’illustration.',
            'body' => [
                ['type' => 'p', 'text' => 'Au centre des échanges, le Certificat d’aptitude de conducteur routier (CACR) a été présenté comme un dispositif de formation destiné à renforcer les compétences des conducteurs et à améliorer leur comportement sur les routes. Le directeur régional des Transports du Tonkpi, Djè Bi Irié Wilson, qui a animé cette communication, a mis en avant le rôle de la qualification professionnelle dans la réduction des risques liés à la circulation routière.'],
                ['type' => 'p', 'text' => 'Il a insisté sur la nécessité de former les conducteurs à la maîtrise des règles de conduite et au respect de la réglementation routière, soulignant que ces exigences participent à la protection des personnes et des biens.'],
                ['type' => 'p', 'text' => 'La promotion du CACR s’inscrit ainsi dans la recherche de réponses aux problèmes de sécurité routière auxquels les professionnels du transport sont confrontés. Pour le Comité des chargeurs, la sensibilisation des opérateurs et leur implication dans la formation des conducteurs constituent des leviers pour améliorer les pratiques dans le secteur.'],
                ['type' => 'p', 'text' => 'Cette orientation a constitué l’un des points abordés au cours de l’assemblée générale, qui a également permis de faire le bilan des activités du Comité au titre de l’année 2026.'],
                ['type' => 'p', 'text' => 'La chef d’antenne de l’Office ivoirien des chargeurs (OIC) à Man, Ange Koffi épouse Yao, a indiqué que la structure avait tenu l’ensemble de ses réunions statutaires et organisé plusieurs activités au profit des chargeurs. Elle a toutefois relevé des retards lors de certaines réunions et la méconnaissance de l’existence du Comité par des acteurs de la chaîne logistique, appelant à renforcer la communication autour de ses missions.'],
                ['type' => 'p', 'text' => 'Le représentant de l’OIC, Aba Benecte, a réaffirmé la disponibilité de l’institution à accompagner les opérateurs économiques. Il a évoqué les difficultés liées à l’état des infrastructures, aux coûts du transport et aux contraintes logistiques, tout en préconisant un renforcement du dialogue entre les professionnels et les administrations.'],
                ['type' => 'p', 'text' => 'Représentant le préfet de la région du Tonkpi, préfet du département de Man, le secrétaire général 1 de la préfecture, Stéphane Guiriga, a assuré que l’administration préfectorale reste disposée à accompagner les initiatives visant à améliorer les conditions d’exercice des activités de transport et à promouvoir la sécurité routière. Il a souhaité que les recommandations formulées au cours de cette rencontre se traduisent par des actions concrètes.'],
            ],
            'cta' => [
                'text' => 'Renforcez les compétences de vos équipes',
                'label' => 'Voir les séminaires et formations',
                'route' => 'services.seminars',
            ],
            'related' => [
                'transporteurs-assemblee-generale-comite-chargeurs-korhogo',
                'sysanev-presente-aux-operateurs-economiques-de-san-pedro',
                'sysanev-et-bourse-de-fret',
            ],
        ],
        'translations' => [
            'en' => [
                'title' => 'The Man shippers’ committee calls for better qualification of road drivers',
                'date_label' => '10 December 2026',
                'excerpt' => 'Meeting in general assembly at the Man prefecture, the shippers’ committee called on carriers to make driver training a priority in preventing accidents.',
                'headline' => 'The Man Shippers’ Committee calls for better qualification of road drivers',
                'crumb' => 'Man shippers’ committee',
                'reading_time' => '3 min read',
                'lead' => 'Man, 10 Dec 2026 (AIP) – The Man Shippers’ Committee called on transport professionals to make the training and qualification of road drivers a priority in preventing road accidents, at its general assembly held on Tuesday 8 December 2026 at the Man prefecture.',
                'body' => "At the heart of the discussions, the Road Driver Aptitude Certificate (CACR) was presented as a training scheme designed to strengthen drivers’ skills and improve their behaviour on the roads. The regional director of Transport for Tonkpi, Djè Bi Irié Wilson, who gave the presentation, highlighted the role of professional qualification in reducing road traffic risks.\n\n"
                    ."He stressed the need to train drivers to master driving rules and comply with road regulations, pointing out that these requirements help protect people and goods.\n\n"
                    ."Promoting the CACR is thus part of the search for answers to the road safety problems facing transport professionals. For the Shippers’ Committee, raising operators’ awareness and involving them in driver training are levers for improving practices in the sector.\n\n"
                    ."This was one of the points discussed during the general assembly, which also reviewed the Committee’s activities for 2026.\n\n"
                    ."The head of the Office Ivoirien des Chargeurs (OIC) branch in Man, Ange Koffi épouse Yao, said that the Committee had held all its statutory meetings and organised several activities for shippers. She noted, however, delays at some meetings and that some players in the logistics chain were unaware of the Committee’s existence, and called for better communication about its missions.\n\n"
                    ."The OIC representative, Aba Benecte, reaffirmed the institution’s readiness to support economic operators. He mentioned the difficulties related to the state of infrastructure, transport costs and logistics constraints, while calling for stronger dialogue between professionals and the administrations.\n\n"
                    .'Representing the prefect of the Tonkpi region, prefect of the Man department, the first secretary general of the prefecture, Stéphane Guiriga, said that the prefectoral administration remains ready to support initiatives to improve the conditions for carrying out transport activities and to promote road safety. He hoped that the recommendations made during the meeting would be turned into concrete actions.',
                'image_alt' => 'Goods trucks driving on a road lined with vegetation',
                'image_caption' => 'Illustration photo.',
            ],
        ],
    ],
];
