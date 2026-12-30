<?php

/*
| Diapositives initiales du bandeau de l'accueil (HomeSlideSeeder) : l'avis aux chargeurs sur la TVA
| (« notice » : PDF et affiche dans chaque langue), l'actualité SYSANEV à San Pedro, puis une par offre de l'OIC.
| Elles se modifient ensuite dans l'administration (/admin/slides). Version anglaise : lang/en.json.
| « url » : chemin français, ouvert dans la langue de la page.
*/

return [
    [
        'image' => 'images/oic/photos/port-abidjan.jpg',
        'eyebrow' => 'Avis aux chargeurs',
        'title' => 'TVA de 18 % sur les prestations BSC',
        'subtitle' => 'À compter du lundi 04 janvier 2027, la TVA est appliquée aux prestations imposables relatives au Bordereau de Suivi des Cargaisons (BSC), au taux de droit commun de 18 %.',
        'cta' => 'Lire l’avis (PDF)',
        'notice' => [
            'fr' => ['file' => 'documents/avis/avis-aux-chargeurs-tva-bsc.pdf', 'image' => 'images/oic/avis/avis-aux-chargeurs-tva-bsc.jpg'],
            'en' => ['file' => 'documents/avis/notice-to-shippers-vat-ctn.pdf', 'image' => 'images/oic/avis/notice-to-shippers-vat-ctn.jpg'],
        ],
    ],
    [
        'image' => 'images/oic/photos/sysanev-sensibilisation-san-pedro.jpg',
        'eyebrow' => 'Actualité · San Pedro',
        'title' => 'Le SYSANEV présenté aux opérateurs économiques de San Pedro',
        'subtitle' => 'L’OIC a présenté sa plateforme d’anticipation des coûts et des risques d’importation aux acteurs privés et publics de San Pedro.',
        'cta' => 'Lire l’article',
        'url' => '/actualites/sysanev-presente-aux-operateurs-economiques-de-san-pedro',
    ],
    [
        'image' => 'images/oic/photos/sysanev-donnees.jpg',
        'eyebrow' => 'Nouveau · SYSANEV',
        'title' => 'Anticipez et maîtrisez le coût de vos importations',
        'subtitle' => 'Système d’Analyse et d’Évaluation des Opérations d’Importation.',
        'cta' => 'Découvrir SYSANEV',
        'url' => '/services/sysanev',
    ],
    [
        'image' => 'images/oic/photos/dut-camion-conteneur.jpg',
        'eyebrow' => 'DUT',
        'title' => 'Document Unique de Transport',
        'subtitle' => 'Suivi du transport routier de marchandises, en vigueur depuis 2018.',
        'cta' => 'Éditer un DUT',
        'url' => '/services/portail-chargeurs',
    ],
    [
        'image' => 'images/oic/photos/port-grue.jpg',
        'eyebrow' => 'BSC',
        'title' => 'Bordereau de Suivi des Cargaisons',
        'subtitle' => 'Traçabilité des marchandises à l’import et à l’export, arrimée au GUCE.',
        'cta' => 'Accéder au BSC',
        'url' => '/services/portail-chargeurs',
    ],
    [
        'image' => 'images/oic/photos/convoi-savane.jpg',
        'eyebrow' => 'Bourse de Fret',
        'title' => 'Chargeurs et transporteurs routiers, mis en relation',
        'subtitle' => 'Trouvez un transporteur ou du fret en quelques clics.',
        'cta' => 'Portail Chargeurs',
        'url' => '/services/portail-chargeurs',
    ],
    [
        'image' => 'images/oic/photos/parc-stationnement-camions.jpg',
        'eyebrow' => 'Parcs de stationnement',
        'title' => 'Parcs de stationnement des camions',
        'subtitle' => 'Dans les zones portuaires d’Abidjan et de San Pedro, ils fluidifient les axes routiers et offrent des espaces de repos aux équipages.',
        'cta' => 'Voir sur la carte',
        'url' => '/contact/cartographie',
    ],
    [
        'image' => 'images/oic/photos/abidjan-multimodal.jpg',
        'eyebrow' => 'Services logistiques',
        'title' => 'Aux côtés des chargeurs sur toute la chaîne des transports',
        'subtitle' => 'Entrepôt réel sous douane, transit, escorte et géolocalisation des convois.',
        'cta' => 'Découvrir nos services',
        'url' => '/services/portail-chargeurs',
    ],
    [
        // Même photo que l'en-tête de la page Séminaires & formations.
        'image' => 'images/oic/photos/seminaire-formation.jpg',
        'eyebrow' => 'Séminaires & formations',
        'title' => 'Séminaires de formation',
        'subtitle' => 'L’OIC encadre les chargeurs et renforce leurs capacités par la formation continue, des ateliers et des colloques sur le commerce international, la logistique et le management.',
        'cta' => 'Voir le calendrier',
        'url' => '/services/seminaires',
    ],
];
