<?php

/*
|--------------------------------------------------------------------------
| Site oic.ci — configuration de la version moderne
|--------------------------------------------------------------------------
|
| Coordonnées, plateformes externes, menu principal et colonnes du pied de
| page. Les libellés viennent de la maquette (docs/oic/maquette/Header.dc.html
| et Footer.dc.html). Les liens internes sont des noms de routes
| (docs/oic/routes.md) ; « params » sert aux routes à paramètre.
|
*/

return [

    // Langues du site (sélecteur FR | EN). Le français est la langue par défaut.
    'locales' => ['fr', 'en'],
    'default_locale' => 'fr',

    'contact' => [
        'name' => 'Office Ivoirien des Chargeurs',
        'short_name' => 'OIC',
        'address' => 'Treichville, rue Le Havre, Zone portuaire',
        'postal' => '01 BP 3709 Abidjan 01',
        'city' => 'Abidjan',
        'phone' => '+225 27 21 25 99 33',
        'phone_href' => '+2252721259933',
        'email' => 'info@oic.ci',
    ],

    // Destinataire des alertes « nouvelle demande » (formulaires du site), repris de la v3. À défaut : contact.email.
    'forms_recipient' => env('OIC_FORMS_RECIPIENT'),

    // Chatbot « Assistant virtuel » (x-oic.chatbot, Site\ChatbotController), repris de l'Assistant OIC (oic-gpt).
    // Il ne consulte que les documents publics de resources/chatbot/documents et ne garde aucune conversation.
    // Les réponses sont rédigées par un modèle Ollama, appelé par Laravel seulement (la clé n'est jamais envoyée au navigateur) :
    //   Ollama Cloud : OIC_CHATBOT_OLLAMA_URL=https://ollama.com, OIC_CHATBOT_API_KEY=… (https://ollama.com/settings/keys)
    //   Ollama local : OIC_CHATBOT_OLLAMA_URL=http://localhost:11434, OIC_CHATBOT_API_KEY vide
    'chatbot' => [
        // false = pas de chatbot sur le site
        'enabled' => (bool) env('OIC_CHATBOT', true),

        'ollama_url' => env('OIC_CHATBOT_OLLAMA_URL', 'https://ollama.com'),
        'api_key' => env('OIC_CHATBOT_API_KEY'),
        'model' => env('OIC_CHATBOT_MODEL', 'gemma4:31b'),

        // Rôle et règles de l'assistant ; {phone} et {email} sont remplacés par les coordonnées du siège
        'instructions' => resource_path('chatbot/consignes.txt'),

        // Documents .txt (en-tête + titres « ## »), format décrit dans App\Support\OicDocumentSearch
        'documents' => resource_path('chatbot/documents'),
        // Index de recherche, recalculé automatiquement quand un document change
        'index' => storage_path('app/private/chatbot-index.json'),
        // Seuls les documents de ces niveaux de confidentialité sont consultés
        'classifications' => ['Non classifié'],

        // Passages des documents envoyés au modèle pour chaque question
        'excerpts' => 5,
        // Messages précédents (gardés par le navigateur du visiteur) renvoyés au modèle
        'history' => 8,
        'question_max' => 1000,
        // Questions par minute et par visiteur (adresse IP)
        'per_minute' => (int) env('OIC_CHATBOT_LIMIT', 8),

        // Mémoire de travail du modèle, en tokens (consignes + extraits + historique)
        'context' => (int) env('OIC_CHATBOT_CONTEXT', 16384),
        // Attente maximale d'une réponse, en secondes
        'timeout' => (int) env('OIC_CHATBOT_TIMEOUT', 120),
        // Ollama local uniquement : durée pendant laquelle le modèle reste en mémoire (-1 = toujours)
        'keep_alive' => env('OIC_CHATBOT_KEEP_ALIVE', '-1'),
    ],

    // Plateformes externes. Valeurs par défaut : URL de la v3 (oic-v3/config/oic.php, « platforms ») ;
    // chacune peut être remplacée par sa variable OIC_URL_* (« # » tant que l'OIC n'a pas fourni l'adresse).
    'platforms' => [
        'bsc' => env('OIC_URL_BSC', 'https://bsci.sgs.com/Pages/Public/Default.aspx'),
        'dut' => env('OIC_URL_DUT', 'https://dut-oic.ci/themes.g5plus.net/mowasalat/home-02/index.html'),
        // La v3 n'a pas encore d'adresse pour SYSANEV.
        'sysanev' => env('OIC_URL_SYSANEV', '#'),
        'bourse_fret' => env('OIC_URL_BOURSE_FRET', 'https://www.boursedefret.ci/'),
        // La v3 n'a pas encore d'adresse pour l'Observatoire.
        'observatoire' => env('OIC_URL_OBSERVATOIRE', '#'),
        // Ajout (Portail Chargeurs) : suivi des convois par géolocalisation (pas d'adresse dans la v3).
        'geolocalisation' => env('OIC_URL_GEOLOCALISATION', '#'),
    ],

    // Sections de la page « Informations légales » (route legal/{section?}).
    'legal_sections' => [
        'mentions-legales' => 'Mentions légales',
        'confidentialite' => 'Politique de confidentialité',
        'cgu' => 'Conditions générales d’utilisation',
        'cookies' => 'Gestion des cookies',
    ],

    /*
    | Menu principal (Header.dc.html, tableau « base »).
    | - label : nom de la rubrique, utilisé pour la prop « active » de l'en-tête ;
    | - short : libellé affiché dans le menu moderne (« Données », « Contact ») ;
    | - le lien d'une rubrique à sous-pages pointe vers sa première sous-page.
    */
    'menu' => [
        [
            'label' => 'Accueil',
            'short' => 'Accueil',
            'route' => 'home',
        ],
        [
            'label' => 'À propos',
            'short' => 'À propos',
            'title' => 'L’Office',
            'description' => 'Missions, gouvernance et histoire de l’Office Ivoirien des Chargeurs.',
            'children' => [
                ['label' => 'Missions & Vision', 'route' => 'about.missions', 'description' => 'Le rôle de l’OIC auprès des chargeurs'],
                ['label' => 'Valeurs & Engagements', 'route' => 'about.values', 'description' => '7 valeurs, politiques et certifications'],
                ['label' => 'Mot du Directeur Général', 'route' => 'about.dg', 'description' => 'L’engagement de la Direction générale'],
                ['label' => 'Histoire & Chiffres clés', 'route' => 'about.history', 'description' => 'Depuis la création du CIC en 1969'],
                ['label' => 'Gouvernance & Équipe dirigeante', 'route' => 'about.governance', 'description' => 'Organes, directions et instances'],
                ['label' => 'Partenaires & Institutions', 'route' => 'about.partners', 'description' => 'Partenaires stratégiques et opérationnels'],
            ],
        ],
        [
            'label' => 'Services',
            'short' => 'Services',
            'title' => 'Nos services',
            'description' => 'Les offres numériques et de terrain de l’OIC pour les chargeurs, importateurs et transporteurs.',
            'children' => [
                ['label' => 'Portail Chargeurs', 'route' => 'services.portal', 'description' => 'BSC, DUT, Bourse de Fret, parcs, entrepôt, escorte'],
                ['label' => 'SYSANEV', 'route' => 'services.sysanev', 'description' => 'Analyse et évaluation des importations'],
                ['label' => 'Séminaires & formations', 'route' => 'services.seminars', 'description' => 'Calendrier et inscriptions'],
                ['label' => 'Ticketing & Support', 'route' => 'services.ticketing', 'description' => 'Créer et suivre une demande'],
            ],
            'featured' => [
                'eyebrow' => 'Nouveau',
                'title' => 'SYSANEV',
                'text' => 'Anticipez et maîtrisez le coût de vos importations.',
                'cta' => 'Découvrir SYSANEV',
                'route' => 'services.sysanev',
            ],
        ],
        [
            'label' => 'Données & Statistiques',
            'short' => 'Données',
            'title' => 'Données & statistiques',
            'description' => 'Les chiffres du transport et de la logistique en Côte d’Ivoire.',
            'children' => [
                ['label' => 'Indicateurs clés', 'route' => 'data.indicators', 'description' => 'Trafic maritime, portuaire et routier'],
                ['label' => 'Observatoire logistique', 'route' => 'data.observatory', 'description' => 'Observatoire des transports et de la logistique'],
            ],
        ],
        [
            'label' => 'Ressources',
            'short' => 'Ressources',
            'title' => 'Ressources',
            'description' => 'Documentation et aide pour vos démarches.',
            'children' => [
                ['label' => 'Centre de documentation', 'route' => 'resources.docs', 'description' => 'Guides, réglementations, bulletins'],
                ['label' => 'FAQ & Tutoriels', 'route' => 'resources.faq', 'description' => 'Questions fréquentes, vidéos, fiches'],
            ],
        ],
        [
            'label' => 'Contact & Support',
            'short' => 'Contact',
            'title' => 'Contact & support',
            // :delegations et :antennas : chiffres des implantations publiées (OicDirectory::applyToConfig()).
            'description' => 'Un siège, :delegations délégations régionales et :antennas antennes à votre service.',
            'children' => [
                ['label' => 'Nous contacter', 'route' => 'contact.index', 'description' => 'Formulaire, WhatsApp, e-mail'],
                ['label' => 'Rendez-vous en ligne', 'route' => 'contact.appointment', 'description' => 'Réserver un créneau'],
                ['label' => 'Cartographie OIC', 'route' => 'contact.map', 'description' => 'Siège, délégations, antennes, parcs'],
            ],
        ],
    ],

    // Colonnes du pied de page moderne (Footer.dc.html, tableau « columns »).
    'footer_columns' => [
        [
            'title' => 'À propos',
            'links' => [
                ['label' => 'Missions & Vision', 'route' => 'about.missions'],
                ['label' => 'Valeurs & Engagements', 'route' => 'about.values'],
                ['label' => 'Mot du Directeur', 'route' => 'about.dg'],
                ['label' => 'Histoire', 'route' => 'about.history'],
                ['label' => 'Gouvernance', 'route' => 'about.governance'],
                ['label' => 'Partenaires', 'route' => 'about.partners'],
            ],
        ],
        [
            'title' => 'Transparence',
            'links' => [
                ['label' => 'Rapports annuels', 'route' => 'transparency'],
                ['label' => 'Rapport RSE', 'route' => 'transparency'],
                ['label' => 'Certifications', 'route' => 'about.values'],
                ['label' => 'Signaler un manquement', 'route' => 'transparency'],
            ],
        ],
        [
            'title' => 'Actualités',
            'links' => [
                ['label' => 'Actualités', 'route' => 'news.index'],
                ['label' => 'Communiqués', 'route' => 'news.index'],
                ['label' => 'Événements', 'route' => 'services.seminars'],
                ['label' => 'Espace presse', 'route' => 'press'],
            ],
        ],
        [
            'title' => 'Recrutement & légal',
            'links' => [
                ['label' => 'Offres d’emploi', 'route' => 'careers'],
                ['label' => 'Candidature spontanée', 'route' => 'careers'],
                ['label' => 'Mentions légales', 'route' => 'legal', 'params' => ['section' => 'mentions-legales']],
                ['label' => 'Confidentialité', 'route' => 'legal', 'params' => ['section' => 'confidentialite']],
                ['label' => 'CGU', 'route' => 'legal', 'params' => ['section' => 'cgu']],
            ],
        ],
    ],

];
