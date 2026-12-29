<?php

return [
    'skip' => 'Aller au contenu',
    'home_link' => 'JetCash, accueil',
    'menu' => 'Menu',
    'nav' => ['currencies' => 'Devises', 'transfer' => 'Transfert d’argent', 'contact' => 'Bureaux et contact'],
    'other_language' => 'English',
    'ask_rate' => 'Demander un taux',
    'call' => 'Appeler le :phone',
    'write' => 'Écrire à JetCash',
    'whatsapp' => 'Écrire sur WhatsApp',

    'meta' => [
        'home' => ['Change de devises à Douala', 'JetCash, bureau de change à Bali et Akwa, Douala : euro, dollar, livre sterling, yen, franc CFA d’Afrique de l’Ouest. Demandez un taux avant de passer.'],
        'currencies' => ['Euro, dollar, livre : devises à Douala', 'Les devises que JetCash achète et vend à Douala. Choisissez la vôtre, dites-nous si vous achetez ou vendez, et recevez le taux de l’équipe.'],
        'transfer' => ['Envoyer de l’argent depuis Douala', 'JetCash envoie votre argent depuis Douala vers l’Afrique de l’Ouest, le Tchad, l’Afrique du Sud, l’Europe et la Turquie. Demandez les conditions.'],
        'contact' => ['Bureaux de Bali et Akwa, horaires', 'Les bureaux JetCash à Douala : Bali, en face de l’hôtel La Solidarité, et Akwa. Horaires, téléphone, e-mail et formulaire de contact.'],
        'legal' => ['Informations légales et vie privée', 'L’éditeur du site JetCash, la valeur des taux demandés en ligne et l’usage des données envoyées par le formulaire.'],
        'error' => ['Page introuvable', 'Cette page n’existe pas ou a changé d’adresse.'],
    ],

    'home' => [
        'title' => 'La nouvelle vision du change, à Douala',
        'lead' => 'Avant un voyage, au retour ou pour vos affaires, JetCash change vos devises et envoie votre argent à l’étranger.',
        'currencies_title' => 'Quelle devise vous faut-il ?',
        'currencies_text' => 'Prenez le billet qui correspond : la demande s’écrit toute seule.',
        'services_title' => 'Deux façons de compter sur nous',
        'services' => [
            'currencies' => ['Changer', 'Vous apportez vos francs CFA ou vos devises, vous repartez avec la monnaie qu’il vous faut. L’équipe vous accompagne à chaque opération.', 'Voir les devises'],
            'transfer' => ['Envoyer', 'Vous confiez une somme à Douala, elle est remise à votre proche ou à votre fournisseur à l’étranger.', 'Voir les pays'],
        ],
        'steps_title' => 'Trois gestes, et c’est réglé',
        'steps' => [
            ['Dites-nous ce qu’il vous faut', 'La devise, et le montant si vous le connaissez.'],
            ['Nous vous donnons le taux', 'Vous le connaissez avant de vous déplacer. Libre à vous d’accepter.'],
            ['Venez faire l’échange', 'Au bureau, pendant les heures d’ouverture.'],
        ],
        'offices_title' => 'Deux bureaux à Douala',
        'partners_title' => 'Ils travaillent avec JetCash',
    ],

    'rate' => [
        'title' => 'Demandez votre taux',
        'direction' => 'Que voulez-vous faire ?',
        'buy' => 'acheter',
        'sell' => 'vendre',
        'buy_label' => 'J’achète',
        'sell_label' => 'Je vends',
        'currency' => 'Devise',
        'amount_label' => 'Montant dans cette devise (facultatif)',
        'amount_error' => 'Écrivez un nombre, par exemple 500.',
        'note' => 'Gratuit et sans engagement. Une personne de l’équipe vous répond.',
        'subject' => 'Demande de taux',
        'message' => 'Bonjour JetCash, je voudrais :action : :currency. Quel est votre taux ?',
        'message_empty' => 'Bonjour JetCash, quels sont vos taux aujourd’hui ?',
        'amount' => 'Montant : :amount.',
        'ask_buy' => 'Acheter, demander le taux : :currency',
        'ask_sell' => 'Vendre, demander le taux : :currency',
        'buy_short' => 'Acheter',
        'sell_short' => 'Vendre',
    ],

    'currencies' => [
        'EUR' => ['Euro', 'Pour la France, l’Espagne, la Belgique et le reste de la zone euro.'],
        'USD' => ['Dollar américain', 'Pour les États-Unis et de nombreux paiements à l’étranger.'],
        'GBP' => ['Livre sterling', 'Pour l’Angleterre et tout le Royaume-Uni.'],
        'JPY' => ['Yen', 'Pour le Japon.'],
        'XOF' => ['Franc CFA d’Afrique de l’Ouest', 'Pour le Sénégal, la Côte d’Ivoire, le Mali, le Bénin et le Togo.'],
    ],

    'currencies_page' => [
        'title' => 'Vos devises, à l’achat et à la vente',
        'lead' => 'Un taux bouge tous les jours. Demandez-le avant de venir : vous saurez exactement à quoi vous attendre.',
        'other_title' => 'Une devise manque ?',
        'other_text' => 'Posez-nous la question : le stock du bureau change régulièrement.',
    ],

    'transfer' => [
        'title' => 'Envoyer de l’argent depuis Douala',
        'lead' => 'Choisissez le pays, puis demandez-nous les frais, le délai et les pièces à apporter.',
        'subject' => 'Envoi d’argent',
        'action' => 'Demander les conditions',
        'countries_title' => 'Les pays où nous envoyons',
        'countries' => [
            'Afrique de l’Ouest' => ['Bénin', 'Côte d’Ivoire', 'Guinée', 'Mali', 'Nigeria', 'Sénégal', 'Togo'],
            'Afrique centrale et australe' => ['Afrique du Sud', 'Tchad'],
            'Europe et Turquie' => ['Angleterre', 'Belgique', 'Espagne', 'France', 'Turquie'],
        ],
        'other' => 'Votre pays n’est pas là ? Demandez-nous, la liste n’est pas complète.',
        'bring_title' => 'À préparer avant de venir',
        'bring' => ['Le nom complet du bénéficiaire, comme sur sa pièce d’identité', 'Le pays et la ville où il recevra l’argent', 'Le montant à envoyer', 'Votre propre pièce d’identité'],
    ],

    'contact' => [
        'title' => 'Passez nous voir, ou écrivez-nous',
        'lead' => 'Deux bureaux à Douala, un numéro, une adresse e-mail.',
        'directions' => 'Voir le quartier sur Google Maps',
        'ask_way' => 'Appelez-nous pour l’adresse exacte.',
        'offices' => ['bali' => ['Bali', 'En face de l’hôtel La Solidarité, Bali, Douala'], 'akwa' => ['Akwa', 'Akwa, Douala']],
        'labels' => ['address' => 'Adresse', 'phone' => 'Téléphone', 'email' => 'E-mail'],
    ],

    'hours' => [
        'title' => 'Heures d’ouverture',
        'week' => 'Lundi à vendredi',
        'saturday' => 'Samedi',
        'sunday' => 'Dimanche et jours fériés',
        'closed' => 'Fermé',
        'range' => ':from à :to',
        'format' => 'G \h i',
    ],

    'form' => [
        'title' => 'Votre message',
        'lead' => 'Une question sur un taux ou un envoi ? La réponse arrive par e-mail.',
        'name' => 'Nom',
        'email' => 'Adresse e-mail',
        'phone' => 'Téléphone (facultatif)',
        'subject' => 'Objet',
        'message' => 'Message',
        'submit' => 'Envoyer',
        'sending' => 'Envoi en cours…',
        'trap' => 'Ne pas remplir',
        'sent' => 'C’est envoyé, merci. Nous vous répondrons à l’adresse e-mail indiquée.',
        'invalid' => 'Le message n’est pas parti. Corrigez les champs signalés ci-dessous.',
        'failed' => 'Le message n’est pas parti à cause d’un problème de notre côté. Votre texte est conservé : réessayez, ou appelez-nous.',
        'expired' => 'Le message n’est pas parti : la page est restée ouverte trop longtemps. Votre texte est conservé, envoyez-le à nouveau.',
        'too_many' => 'Vous avez envoyé plusieurs messages en peu de temps. Réessayez dans une heure, ou appelez-nous.',
        'errors' => [
            'name' => 'Indiquez votre nom (120 caractères au plus).',
            'email' => 'Indiquez votre adresse e-mail.',
            'email_format' => 'Cette adresse e-mail n’est pas valide. Exemple : nom@exemple.com.',
            'phone' => 'Ce numéro n’est pas valide. Exemple : +237 6 00 00 00 00.',
            'subject' => 'Indiquez l’objet (150 caractères au plus).',
            'message' => 'Écrivez un message de 10 à 5 000 caractères.',
        ],
    ],

    'legal' => [
        'title' => 'Informations légales',
        'sections' => [
            'editeur' => ['L’éditeur du site', ['JetCash, bureau de change à Douala, Cameroun, édite ce site. Slabtech, à Douala, l’a réalisé.']],
            'taux' => ['Les taux', ['Aucun taux n’est publié ici. Seul celui que l’équipe vous communique compte, et il peut changer d’un jour à l’autre.', 'Demander un taux ne réserve pas de devises et ne vous oblige à rien.']],
            'vie-privee' => ['Votre vie privée', ['Le formulaire nous transmet par e-mail votre nom, votre adresse e-mail, votre téléphone si vous le donnez, l’objet et le message. Nous nous en servons pour vous répondre. Le site ne les range dans aucune base de données.', 'Après un envoi, votre adresse IP est gardée une heure au plus, pour bloquer les envois en masse.', 'Seuls les cookies nécessaires au formulaire sont utilisés, sans publicité ni mesure d’audience.', 'Pour consulter, corriger ou effacer vos données, écrivez-nous à l’adresse ci-dessous.']],
        ],
        'labels' => ['company' => 'Raison sociale', 'register' => 'Registre du commerce', 'licence' => 'Agrément', 'host' => 'Hébergement'],
        'credits' => 'Les logos des partenaires appartiennent à leurs propriétaires.',
    ],

    'error' => ['title' => 'Cette page n’existe pas', 'text' => 'Elle a peut-être changé d’adresse.', 'back' => 'Retour à l’accueil'],
    'foot' => ['about' => 'Bureau de change et envoi d’argent à Douala, Cameroun.', 'site' => 'Le site', 'reach' => 'Nous joindre', 'legal' => 'Informations légales', 'privacy' => 'Vie privée', 'by' => 'Site réalisé par'],
];
