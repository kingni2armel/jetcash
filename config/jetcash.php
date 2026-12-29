<?php

// Informations de JetCash. Une valeur à null n'est affichée nulle part sur le site.
return [

    'url' => 'https://jetcash.cm', // adresse officielle, la même que dans public/sitemap.xml

    'phone' => '+237 693 387 644',

    // Chiffres seulement, indicatif compris (exemple : 237600000000).
    'whatsapp' => env('JETCASH_WHATSAPP'),

    // Adresse affichée sur le site et qui reçoit les messages du formulaire.
    'email' => env('CONTACT_TO', 'business@jetcash.cm'),

    // Jours (norme schema.org), ouverture, fermeture. Les noms des jours sont dans lang/*/site.php.
    'hours' => [
        'week' => [['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], '08:00', '17:00'],
        'saturday' => [['Saturday'], '08:00', '15:00'],
    ],

    // À confirmer avec le client avant de les remplir.
    'licence' => null, // ['fr' => '…', 'en' => '…']
    'company' => null, // raison sociale complète
    'register' => null, // numéro au registre du commerce
    'host' => null, // hébergeur : nom et adresse

    // Les adresses sont dans lang/*/site.php. À remplacer par les liens exacts des fiches Google.
    'offices' => [
        'bali' => 'https://www.google.com/maps/search/?api=1&query='.rawurlencode('Hôtel La Solidarité, Bali, Douala'),
        'akwa' => null,
    ],

    'social' => [
        'Facebook' => 'https://www.facebook.com/JetCash-108761691800970',
        'X' => 'https://twitter.com/JetCashOfficiel',
    ],

    // Code => symbole dessiné sur le billet. Les noms et les zones sont dans lang/*/site.php.
    'currencies' => ['EUR' => '€', 'USD' => '$', 'GBP' => '£', 'JPY' => '¥', 'XOF' => 'F'],

    // Nom => fichier de public/img/partenaires.
    'partners' => [
        'NFC Bank' => 'nfc-bank.webp', 'CEDIC SA' => 'cedic.webp', 'MagmaSend' => 'magmasend.webp',
        'Flutterwave' => 'flutterwave.svg', 'Juba Express' => 'juba-express.webp', 'Kori Money Transfer' => 'kori.webp',
    ],

];
