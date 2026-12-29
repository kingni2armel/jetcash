@props(['page', 'title', 'url', 'home'])
@php
    // Fiche de l'établissement pour les moteurs de recherche : uniquement des faits affichés sur le site.
    $site = config('jetcash.url');
    $graph = [array_filter([
        '@type' => 'FinancialService',
        '@id' => "$site/#bureau",
        'name' => 'JetCash',
        'legalName' => config('jetcash.company'),
        'slogan' => 'La nouvelle vision du change',
        'description' => __('site.foot.about'),
        'url' => "$site/",
        'logo' => "$site/img/logo-512.png",
        'image' => "$site/img/partage.png",
        'telephone' => config('jetcash.phone'),
        'email' => config('jetcash.email'),
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => __('site.contact.offices.bali.1'), 'addressLocality' => 'Douala', 'addressCountry' => 'CM'],
        'openingHoursSpecification' => array_map(fn ($h) => ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => $h[0], 'opens' => $h[1], 'closes' => $h[2]], array_values(config('jetcash.hours'))),
        'sameAs' => array_values(config('jetcash.social')),
    ])];
    if ($page === 'home') {
        $graph[] = ['@type' => 'WebSite', '@id' => "$site/#site", 'name' => 'JetCash', 'url' => "$site/", 'inLanguage' => ['fr', 'en'], 'publisher' => ['@id' => "$site/#bureau"]];
    } else {
        $graph[] = ['@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'JetCash', 'item' => $home],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $title, 'item' => $url],
        ]];
    }
@endphp
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
