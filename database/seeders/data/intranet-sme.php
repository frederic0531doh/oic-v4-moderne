<?php

/*
| Contenu initial de l'intranet SME, repris du TDR « Intranet système de management d'entreprise (SME) OIC »
| (version du 24/11/2026) : termes, sections, objectifs, finalités et reconnaissances des diapositives.
|
| Les liens vers le Cloud Maîtrise, les certificats et les vidéos « Oui Mais Moi » ne figurent pas dans le TDR :
| ils sont laissés vides et se renseignent dans l'administration (Intranet SME). Il en va de même pour les
| info-bulles des sigles dont la définition n'est pas donnée (EEPI, PSD, AAS…) et la composition des instances.
|
| Forme : page => [section => [élément, …]] ; clés d'un élément : label, tooltip, details, tags, source.
*/

$maitrise = 'maitrise';
$enregistrement = 'enregistrement';

return [
    'composantes' => [
        'Analyse amont des parties prenantes' => [
            ['label' => 'EEPI', 'source' => $maitrise],
        ],
        'Mission, vision et valeurs' => [
            ['label' => 'Charte management responsable intégré', 'source' => $enregistrement, 'tooltip' => 'Engagements de la direction pour un management responsable, intégrant l’ensemble des thèmes du SME.'],
        ],
        'Arbre d’alignement stratégique' => [
            ['label' => 'PSD', 'source' => $maitrise],
            ['label' => 'Contrat de performance avec l’État', 'source' => $enregistrement, 'tooltip' => 'Engagements de performance de l’OIC envers l’État et indicateurs associés.'],
            ['label' => 'Rapports de performance semestriels', 'source' => $enregistrement, 'tooltip' => 'Bilan, chaque semestre, de l’atteinte des objectifs de performance.'],
            ['label' => 'AAS', 'source' => $maitrise],
        ],
        'Analyse d’énergie (sécurité, risques)' => [
            ['label' => 'AdRO', 'source' => $maitrise, 'tooltip' => 'Analyse des risques et opportunités : identifie et évalue les risques et opportunités des processus et les actions pour les traiter.'],
            ['label' => 'AdR basée sur les actifs', 'source' => $maitrise, 'tooltip' => 'Analyse des risques portant sur les actifs (information, systèmes, locaux) : menaces, vulnérabilités et mesures de sécurité.'],
        ],
        'Dispositions de maîtrise (méthodes, main-d’œuvre, moyens)' => [
            ['label' => 'Fiche processus', 'source' => $maitrise, 'tooltip' => 'Description d’un processus : finalité, pilote, activités, ressources, indicateurs et risques.'],
            ['label' => 'Cloud Maîtrise', 'source' => $enregistrement, 'tooltip' => 'Espace documentaire qui rassemble les documents de référence du système de management.'],
            ['label' => 'Fiche de poste', 'source' => $maitrise, 'tooltip' => 'Missions, responsabilités et compétences attendues pour un poste.'],
            ['label' => 'Contrat d’objectif', 'source' => $maitrise, 'tooltip' => 'Objectifs individuels fixés à un agent, déclinés des objectifs de sa direction.'],
        ],
        'Consolidation, analyse et revue' => [
            ['label' => 'Revues de processus', 'source' => $enregistrement, 'tooltip' => 'Analyse périodique des résultats d’un processus par son pilote : indicateurs, risques et actions.'],
            ['label' => 'Revue de management', 'source' => $enregistrement, 'tooltip' => 'Examen par la direction de l’efficacité du système de management et décisions d’amélioration.'],
        ],
        'Manuels et focus du système de management' => [
            ['label' => 'Manuel de management d’entreprise', 'source' => $maitrise, 'tooltip' => 'Document de référence qui décrit l’ensemble du système de management de l’OIC.'],
            ['label' => 'Manuel d’engagement continuité', 'source' => $maitrise, 'tooltip' => 'Engagements et dispositions de l’OIC pour la continuité de ses activités.'],
            ['label' => 'Manuel d’engagement RSE', 'source' => $maitrise, 'tooltip' => 'Engagements de l’OIC en matière de responsabilité sociétale.'],
            ['label' => 'Focus Qualité et ISO 9001', 'source' => $maitrise, 'tooltip' => 'Présentation du volet qualité du SME et des exigences de la norme ISO 9001.'],
            ['label' => 'Focus Sécurité de l’information et ISO 27001', 'source' => $maitrise, 'tooltip' => 'Présentation du volet sécurité de l’information du SME et des exigences de la norme ISO 27001.'],
        ],
    ],

    'themes' => [
        'Documents clés communs aux thèmes' => [
            ['label' => 'Engagement de la direction', 'source' => $maitrise, 'tags' => '[Q] [SI] [SS] [E] [RS] [C]'],
            ['label' => 'EEPI', 'source' => $maitrise, 'tags' => '[Q] [SI] [SS] [E] [RS] [C]'],
            ['label' => 'Fiche processus', 'source' => $maitrise, 'tags' => '[Q] [SI] [SS] [E] [RS] [C]', 'tooltip' => 'Description d’un processus : finalité, pilote, activités, ressources, indicateurs et risques.'],
            ['label' => 'AdRO', 'source' => $maitrise, 'tags' => '[Q] [SI] [SS] [E] [RS] [C]', 'tooltip' => 'Analyse des risques et opportunités des processus.'],
            ['label' => 'Manuel d’engagement continuité', 'source' => $maitrise, 'tags' => '[C]'],
            ['label' => 'Manuel d’engagement RSE', 'source' => $maitrise, 'tags' => '[RS]'],
            ['label' => 'Focus Qualité et ISO 9001', 'source' => $maitrise, 'tags' => '[Q]'],
            ['label' => 'Focus Sécurité de l’information et ISO 27001', 'source' => $maitrise, 'tags' => '[SI]'],
        ],
        'Thèmes intégrés au management de l’OIC' => [
            ['label' => 'Engagement de la direction', 'tooltip' => 'La direction porte et s’engage sur l’ensemble des thèmes du système de management.'],
            ['label' => 'Responsabilité sociétale', 'tags' => '[RS]', 'tooltip' => 'Objectif : appliquer 100 % des principes de bonne gouvernance, social, environnemental, économie responsable, communautés locales… Finalité : contribuer au développement durable.', 'details' => 'Reconnaissance : déclaration de conformité ISO 26000 / ODD ONU (Beeznet).'],
            ['label' => 'Environnement', 'tags' => '[E]', 'tooltip' => 'Objectif : 0 impact sur l’environnement (air, eau, sol, énergie, écosystème : faune, flore…). Finalité : réduire les consommations et limiter les rejets.'],
            ['label' => 'Qualité', 'tags' => '[Q]', 'tooltip' => 'Objectif : 0 non-conformité, satisfaire les chargeurs. Finalité : répondre aux attentes des chargeurs, chauffeurs et transporteurs.', 'details' => 'Reconnaissance : certifié ISO 9001 (AFNOR Certification).'],
            ['label' => 'Santé-sécurité au travail', 'tags' => '[SS]', 'tooltip' => 'Objectif : 0 accident et 0 maladie professionnelle. Finalité : protéger les travailleurs.'],
            ['label' => 'Sécurité de l’information', 'tags' => '[SI]', 'tooltip' => 'Objectif : 0 incident (intrusion, faille…). Finalité : protéger l’information sensible.', 'details' => 'Reconnaissance : certifié ISO 27001 (AFNOR Certification).'],
            ['label' => 'Continuité d’activité', 'tags' => '[C]', 'tooltip' => 'Objectifs : perte de données tolérable et délai d’interruption admissible en cas de perturbation. Finalité : assurer la continuité des activités prioritaires.', 'details' => 'Reconnaissance : déclaration de conformité ISO 22301 (Beeznet).'],
        ],
    ],

    'processus' => [
        'Stratégie' => [
            ['label' => 'PSD', 'source' => $maitrise, 'tags' => 'Par processus · par thème'],
            ['label' => 'Contrat de performance avec l’État', 'source' => $maitrise, 'tags' => 'Par processus', 'tooltip' => 'Engagements de performance de l’OIC envers l’État et indicateurs associés.'],
            ['label' => 'EEPI', 'source' => $maitrise, 'tags' => 'Par processus · par thème · par site'],
        ],
        'Offres opérationnelles terrain' => [
            ['label' => 'Plan d’intervention et d’évacuation', 'source' => $maitrise, 'tooltip' => 'Consignes et organisation à suivre en cas d’urgence et d’évacuation d’un site.'],
        ],
        'Ressources humaines' => [
            ['label' => 'Charte management responsable intégré', 'source' => $maitrise, 'tooltip' => 'Engagements de la direction pour un management responsable, intégrant l’ensemble des thèmes du SME.'],
            ['label' => 'Fiches de poste', 'source' => $maitrise, 'tooltip' => 'Missions, responsabilités et compétences attendues pour chaque poste.'],
            ['label' => 'Contrat d’objectif', 'source' => $maitrise, 'tooltip' => 'Objectifs individuels fixés à un agent, déclinés des objectifs de sa direction.'],
        ],
        'Systèmes d’information' => [
            ['label' => 'AdR basée sur les actifs', 'source' => $maitrise, 'tooltip' => 'Analyse des risques portant sur les actifs (information, systèmes, locaux) : menaces, vulnérabilités et mesures de sécurité.'],
            ['label' => 'Plan de reprise informatique', 'source' => $maitrise, 'tooltip' => 'Procédures pour rétablir les systèmes d’information après un sinistre ou une panne majeure.'],
        ],
        'Pilotage stratégie et management de la performance' => [
            ['label' => 'Fiche processus', 'source' => $maitrise, 'tags' => 'Par processus · par thème · par site', 'tooltip' => 'Description d’un processus : finalité, pilote, activités, ressources, indicateurs et risques.'],
            ['label' => 'AdRO', 'source' => $maitrise, 'tags' => 'Par processus · par thème · par site', 'tooltip' => 'Analyse des risques et opportunités des processus.'],
        ],
    ],

    'organisation' => [
        'Gouvernance' => [
            ['label' => 'Assemblée générale', 'tags' => '1 fois par an'],
            ['label' => 'Conseil d’administration', 'tags' => '4 fois par an'],
            ['label' => 'Comité d’audit'],
            ['label' => 'Comité stratégique'],
            ['label' => 'Comité de rémunération'],
        ],
        'Direction générale' => [
            ['label' => 'Comité de direction', 'tags' => '2 fois par mois'],
        ],
        'Directions et correspondants' => [
            ['label' => 'DACCSL'],
            ['label' => 'DPESTL'],
            ['label' => 'DSI'],
            ['label' => 'DRH'],
            ['label' => 'DOPPL'],
            ['label' => 'DFC'],
            ['label' => 'Correspondants SM', 'tags' => '1 par direction'],
        ],
        'Pilotes et comités transverses' => [
            ['label' => 'Pilotes de processus', 'tags' => '1 par processus', 'details' => 'Stratégie · Études et projets · Offres numériques · Offres terrain · Ressources humaines · Système d’information · Gestion financière et comptable · Pilotage et conformité · Performance.'],
            ['label' => 'Correspondants continuité d’activité', 'tags' => '1 par activité prioritaire'],
            ['label' => 'Comité d’éthique', 'tags' => '3 fois par an ou sur demande'],
            ['label' => 'Comité de recrutement'],
            ['label' => 'Comité projet', 'tags' => 'Trimestriel'],
        ],
        'Revues' => [
            ['label' => 'Revue de processus', 'tags' => 'Trimestrielle', 'tooltip' => 'Analyse périodique des résultats d’un processus par son pilote : indicateurs, risques et actions.'],
            ['label' => 'Revue de management', 'tags' => '1 fois par an', 'tooltip' => 'Examen par la direction de l’efficacité du système de management et décisions d’amélioration.'],
            ['label' => 'Revue stratégique', 'tags' => 'Tous les 2 ans'],
        ],
    ],
];
