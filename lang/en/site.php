<?php

return [
    'skip' => 'Skip to content',
    'home_link' => 'JetCash, home',
    'menu' => 'Menu',
    'nav' => ['currencies' => 'Currencies', 'transfer' => 'Money transfer', 'contact' => 'Offices and contact'],
    'other_language' => 'Français',
    'ask_rate' => 'Ask for a rate',
    'call' => 'Call :phone',
    'write' => 'Write to JetCash',
    'whatsapp' => 'Message us on WhatsApp',

    'meta' => [
        'home' => ['Currency exchange in Douala', 'JetCash, currency exchange in Bali and Akwa, Douala: euros, dollars, pounds, yen and West African CFA francs. Ask for a rate before you visit.'],
        'currencies' => ['Euros, dollars, pounds in Douala', 'The currencies JetCash buys and sells in Douala. Pick yours, tell us whether you are buying or selling, and get a rate from the team.'],
        'transfer' => ['Send money from Douala', 'JetCash sends your money from Douala to West Africa, Chad, South Africa, Europe and Turkey. Ask us for the terms.'],
        'contact' => ['Bali and Akwa offices, opening hours', 'JetCash offices in Douala: Bali, opposite Hôtel La Solidarité, and Akwa. Opening hours, phone, email and contact form.'],
        'legal' => ['Legal information and privacy', 'Who publishes the JetCash website, what a rate requested online is worth and how the form uses your data.'],
        'error' => ['Page not found', 'This page does not exist or has moved.'],
    ],

    'home' => [
        'title' => 'The new vision of currency exchange, in Douala',
        'lead' => 'Before a trip, after it or for your business, JetCash exchanges your currency and sends your money abroad.',
        'currencies_title' => 'Which currency do you need?',
        'currencies_text' => 'Pick the matching note: your request writes itself.',
        'services_title' => 'Two ways to count on us',
        'services' => [
            'currencies' => ['Exchange', 'Bring your CFA francs or foreign currency and leave with the money you need. The team helps you with every transaction.', 'See the currencies'],
            'transfer' => ['Send', 'Hand over an amount in Douala, and it reaches your relative or supplier abroad.', 'See the countries'],
        ],
        'steps_title' => 'Three steps and it’s done',
        'steps' => [
            ['Tell us what you need', 'The currency, and the amount if you know it.'],
            ['We give you the rate', 'You know it before you travel. You are free to say no.'],
            ['Come and exchange', 'At the office, during opening hours.'],
        ],
        'offices_title' => 'Two offices in Douala',
        'partners_title' => 'They work with JetCash',
    ],

    'rate' => [
        'title' => 'Ask for your rate',
        'direction' => 'What would you like to do?',
        'buy' => 'buy',
        'sell' => 'sell',
        'buy_label' => 'I’m buying',
        'sell_label' => 'I’m selling',
        'currency' => 'Currency',
        'amount_label' => 'Amount in that currency (optional)',
        'amount_error' => 'Enter a number, for example 500.',
        'note' => 'Free, with no obligation. Someone from the team replies.',
        'subject' => 'Rate request',
        'message' => 'Hello JetCash, I would like to :action: :currency. What is your rate?',
        'message_empty' => 'Hello JetCash, what are your rates today?',
        'amount' => 'Amount: :amount.',
        'ask_buy' => 'Buy, ask for the rate: :currency',
        'ask_sell' => 'Sell, ask for the rate: :currency',
        'buy_short' => 'Buy',
        'sell_short' => 'Sell',
    ],

    'currencies' => [
        'EUR' => ['Euro', 'For France, Spain, Belgium and the rest of the euro area.'],
        'USD' => ['US dollar', 'For the United States and many payments abroad.'],
        'GBP' => ['Pound sterling', 'For England and the whole United Kingdom.'],
        'JPY' => ['Yen', 'For Japan.'],
        'XOF' => ['West African CFA franc', 'For Senegal, Côte d’Ivoire, Mali, Benin and Togo.'],
    ],

    'currencies_page' => [
        'title' => 'Your currencies, bought and sold',
        'lead' => 'Rates move every day. Ask for one before you come, so you know exactly what to expect.',
        'other_title' => 'Is a currency missing?',
        'other_text' => 'Ask us: the office’s stock changes regularly.',
    ],

    'transfer' => [
        'title' => 'Send money from Douala',
        'lead' => 'Choose the country, then ask us about fees, timing and the documents to bring.',
        'subject' => 'Sending money',
        'action' => 'Ask for the terms',
        'countries_title' => 'The countries we send to',
        'countries' => [
            'West Africa' => ['Benin', 'Côte d’Ivoire', 'Guinea', 'Mali', 'Nigeria', 'Senegal', 'Togo'],
            'Central and southern Africa' => ['Chad', 'South Africa'],
            'Europe and Turkey' => ['Belgium', 'England', 'France', 'Spain', 'Turkey'],
        ],
        'other' => 'Can’t see your country? Ask us, this is not the full list.',
        'bring_title' => 'What to prepare before you come',
        'bring' => ['The recipient’s full name, as on their ID', 'The country and city where they will collect the money', 'The amount to send', 'Your own ID'],
    ],

    'contact' => [
        'title' => 'Visit us or write to us',
        'lead' => 'Two offices in Douala, one phone number, one email address.',
        'directions' => 'See the area on Google Maps',
        'ask_way' => 'Call us for the exact address.',
        'offices' => ['bali' => ['Bali', 'Opposite Hôtel La Solidarité, Bali, Douala'], 'akwa' => ['Akwa', 'Akwa, Douala']],
        'labels' => ['address' => 'Address', 'phone' => 'Phone', 'email' => 'Email'],
    ],

    'hours' => [
        'title' => 'Opening hours',
        'week' => 'Monday to Friday',
        'saturday' => 'Saturday',
        'sunday' => 'Sunday and public holidays',
        'closed' => 'Closed',
        'range' => ':from to :to',
        'format' => 'g:i a',
    ],

    'form' => [
        'title' => 'Your message',
        'lead' => 'A question about a rate or a transfer? We reply by email.',
        'name' => 'Name',
        'email' => 'Email address',
        'phone' => 'Phone (optional)',
        'subject' => 'Subject',
        'message' => 'Message',
        'submit' => 'Send',
        'sending' => 'Sending…',
        'trap' => 'Leave empty',
        'sent' => 'Sent, thank you. We will reply to the email address you gave.',
        'invalid' => 'Your message was not sent. Correct the fields marked below.',
        'failed' => 'Your message was not sent because of a problem on our side. Your text is still here: try again, or call us.',
        'expired' => 'Your message was not sent: the page was open for too long. Your text is still here, send it again.',
        'too_many' => 'You have sent several messages in a short time. Try again in an hour, or call us.',
        'errors' => [
            'name' => 'Enter your name (up to 120 characters).',
            'email' => 'Enter your email address.',
            'email_format' => 'This email address is not valid. Example: name@example.com.',
            'phone' => 'This number is not valid. Example: +237 6 00 00 00 00.',
            'subject' => 'Enter a subject (up to 150 characters).',
            'message' => 'Write a message of 10 to 5,000 characters.',
        ],
    ],

    'legal' => [
        'title' => 'Legal information',
        'sections' => [
            'editeur' => ['Who publishes this site', ['JetCash, a currency exchange office in Douala, Cameroon, publishes this site. Slabtech, in Douala, built it.']],
            'taux' => ['Rates', ['No rate is published here. Only the one our team gives you counts, and it can change from one day to the next.', 'Asking for a rate does not reserve any currency and does not commit you to anything.']],
            'vie-privee' => ['Your privacy', ['The form sends us your name, email address, phone number if you give it, subject and message by email. We use them to reply to you. The site does not keep them in any database.', 'After you send a message, your IP address is kept for up to one hour to block mass sending.', 'Only the cookies the form needs are used, with no advertising or audience tracking.', 'To see, correct or delete your data, write to us at the address below.']],
        ],
        'labels' => ['company' => 'Company name', 'register' => 'Trade register', 'licence' => 'Licence', 'host' => 'Hosting'],
        'credits' => 'Partner logos belong to their owners.',
    ],

    'error' => ['title' => 'This page does not exist', 'text' => 'It may have moved.', 'back' => 'Back to the home page'],
    'foot' => ['about' => 'Currency exchange and money transfer in Douala, Cameroon.', 'site' => 'Site', 'reach' => 'Contact us', 'legal' => 'Legal information', 'privacy' => 'Privacy', 'by' => 'Website by'],
];
