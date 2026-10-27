<?php

/*
|--------------------------------------------------------------------------
| Validation messages (English version of the public site, /en)
|--------------------------------------------------------------------------
|
| The generic messages come from Laravel (framework lang/en/validation.php);
| this file only adds the site's own messages and the field names.
|
*/

return [

    'accepted' => 'You must tick the :attribute box.',
    'accepted_if' => 'You must tick the :attribute box.',

    'custom' => [
        'creneau' => [
            'taken' => 'This time slot is already booked for this location. Please choose another time or date.',
        ],
        'date' => [
            'weekday' => 'Appointments take place Monday to Friday.',
        ],
    ],

    'attributes' => [
        'nom' => 'full name',
        'raison_sociale' => 'company name',
        'email' => 'email address',
        'telephone' => 'phone',
        'objet' => 'subject',
        'message' => 'message',
        'consentement' => 'consent',
        'service' => 'service concerned',
        'type' => 'type',
        'reference' => 'file reference',
        'description' => 'description',
        'site' => 'location',
        'date' => 'date',
        'creneau' => 'time slot',
        'entreprise' => 'company',
        'session_id' => 'session',
        'profil' => 'profile',
        'contact' => 'email or phone',
        'nature' => 'type of report',
        'piece_jointe' => 'attachment',
        'domaine' => 'field',
        'contrat' => 'contract type',
        'cv' => 'CV',
        'lettre' => 'cover letter',
        'site_web' => 'website',
    ],

];
