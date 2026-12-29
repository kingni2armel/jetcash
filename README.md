# JetCash

Site du bureau de change JetCash (Douala), en français et en anglais. Laravel 13, PHP 8.3 ou plus, sans base de données.

## Où modifier

- Téléphone, WhatsApp, horaires, agrément, raison sociale, bureaux, réseaux, devises, partenaires : `config/jetcash.php`. Une valeur à `null` n'est pas affichée.
- Ajouter une devise : son code et son symbole dans `config/jetcash.php`, son nom et son usage dans les deux fichiers de textes.
- Ajouter un partenaire : son nom et son fichier dans `config/jetcash.php`, le logo dans `public/img/partenaires`.
- Textes : `lang/fr/site.php` et `lang/en/site.php` (mêmes clés dans les deux fichiers).
- Couleurs : au début de `public/css/site.css`, reprises du logo du pied de page.
- Adresses des pages : `routes/web.php`, à répercuter dans `public/sitemap.xml`.

## Variables d'environnement

Voir `.env.example`. En ligne, `APP_ENV=production` est indispensable : sinon les pages demandent aux moteurs de recherche de les ignorer.

## Vérifier et installer

- Tests : `php artisan test`
- Production : `composer install --no-dev --optimize-autoloader`, puis `php artisan optimize`
