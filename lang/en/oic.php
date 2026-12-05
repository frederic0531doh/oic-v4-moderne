<?php

/*
|--------------------------------------------------------------------------
| oic.ci interface strings (English, /en)
|--------------------------------------------------------------------------
|
| Traductions reprises de la v3 (oic-v3/lang/en/oic.php et lang/en.json). Les clés sans
| traduction dans la v3 gardent le texte français de lang/fr/oic.php (array_replace_recursive)
| et sont listées dans docs/oic/traductions-manquantes.md, en attendant la traduction de l'OIC.
|
*/

return array_replace_recursive(require __DIR__.'/../fr/oic.php', [

    'site_name' => 'Office Ivoirien des Chargeurs',

    'back_to_top' => 'Back to top',
    'chatbot_too_many' => 'You have asked many questions in a short time. Please wait a minute before continuing.',

    'header' => [
        'press' => 'Press room',
        'careers' => 'Careers',
        'transparency' => 'Transparency',
        'logo_alt' => 'Office Ivoirien des Chargeurs — home',
        'menu' => 'Menu',
        // Libellés de la maquette moderne, absents de la v3 : traductions proposées, à valider par l'OIC.
        'online' => 'Online platforms 24/7',
        'nav_label' => 'Main navigation',
        'lang_label' => 'Site language',
        'cta' => 'Discover SYSANEV',
        'close_menu' => 'Close menu',
    ],

    'page_head' => [
        'breadcrumb' => 'Breadcrumb',
        'home' => 'Home',
        'badge' => 'Office Ivoirien des Chargeurs',
    ],

    'footer' => [
        // Accroche de la maquette moderne, absente de la v3 : traduction proposée, à valider par l'OIC.
        'hook' => 'Questions about your operations?',
        'hook_accent' => 'Let’s talk.',
        'appointment' => 'Book an appointment',
        'contact' => 'Contact us',
        'logo_alt' => 'Office Ivoirien des Chargeurs',
        // v3 : « ISO 9001 and ISO 27001 certified » + « by AFNOR Certification ».
        'certified' => 'ISO 9001 and ISO 27001 certified by AFNOR Certification',
        // v3 : début de « © 2026 Office Ivoirien des Chargeurs (OIC) · Public limited company with share capital… ».
        'legal' => '© 2026 Office Ivoirien des Chargeurs (OIC) · Public limited company with share capital of CFA F 752,740,000',
    ],

    'common' => [
        'new_tab' => '(new tab)',
        'read_more' => 'Learn more',
    ],

    'forms' => [
        'sent_title' => 'Request sent',
        'sent' => 'Thank you. Your request has been sent under number :reference. An acknowledgement has been emailed to you.',
        'ticket_not_found_title' => 'Ticket not found',
        'ticket_not_found' => 'No ticket matches number :number. Check the number, or contact us at :email or :phone.',
        // Messages de la maquette moderne : traductions v3 équivalentes (sent_title, sent, sent_appointment,
        // sent_ethics, sent_ticket), à valider par l'OIC (docs/oic/traductions-manquantes.md).
        'contact_sent_title' => 'Request sent',
        'contact_sent' => 'Thank you. Your request has been sent under number :reference. An acknowledgement has been emailed to you.',
        'career_sent_title' => 'Request sent',
        'career_sent' => 'Thank you. Your request has been sent under number :reference. An acknowledgement has been emailed to you.',
        'appointment_confirmed' => 'Appointment booked under number :reference. A confirmation has been emailed to you.',
        'ethics_sent_title' => 'Request sent',
        'ethics_sent' => 'Your report has been sent to the Ethics Committee under number :reference. Keep this number if you wish to refer to it.',
        'ticket_created_title' => 'Your ticket :reference has been created',
        'ticket_created' => 'An acknowledgement has been emailed to you. Keep this number to track your request.',
    ],

    'a11y' => [
        'slide' => 'Slide :number',
    ],

    'map' => [
        'site_singular' => 'site',
        'site_plural' => 'sites',
    ],

    'search' => [
        'document_singular' => 'document',
        'document_plural' => 'documents',
    ],

    'share' => [
        'copy' => 'Copy link',
        'copied' => 'Link copied',
    ],

    'placeholder' => [
        'title' => 'Page being integrated',
        'text' => 'The content of this page will be taken from the mock-up when it is integrated.',
    ],

]);
