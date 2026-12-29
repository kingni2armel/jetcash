@props(['page'])
@php
    $l = app()->getLocale();
    [$title, $description] = __("site.meta.$page");
    $official = fn (string $locale, ?string $name = null) => config('jetcash.url').rtrim(route("$locale.".($name ?? $page), absolute: false), '/').($locale === 'fr' && ($name ?? $page) === 'home' ? '/' : '');
    $other = $l === 'fr' ? 'en' : 'fr';
    $exists = $page !== 'error';
    $phone = 'tel:'.str_replace(' ', '', config('jetcash.phone'));
    $css = fn (string $file) => asset($file).'?v='.filemtime(public_path($file));
@endphp
<!DOCTYPE html>
<html lang="{{ $l }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | JetCash</title>
    <meta name="description" content="{{ $description }}">
    @if (! $exists || ! app()->isProduction())
        <meta name="robots" content="noindex">
    @endif
    @if ($exists)
        <link rel="canonical" href="{{ $official($l) }}">
        <link rel="alternate" hreflang="fr" href="{{ $official('fr') }}">
        <link rel="alternate" hreflang="en" href="{{ $official('en') }}">
        <link rel="alternate" hreflang="x-default" href="{{ $official('fr') }}">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="JetCash">
        <meta property="og:title" content="{{ $title }}">
        <meta property="og:description" content="{{ $description }}">
        <meta property="og:url" content="{{ $official($l) }}">
        <meta property="og:locale" content="{{ $l === 'fr' ? 'fr_FR' : 'en_GB' }}">
        <meta property="og:image" content="{{ config('jetcash.url') }}/img/partage.png">
        <meta property="og:image:width" content="1200">
        <meta property="og:image:height" content="630">
        <meta property="og:image:alt" content="JetCash, la nouvelle vision du change">
        <meta name="twitter:card" content="summary_large_image">
        <x-structured :page="$page" :title="$title" :url="$official($l)" :home="$official($l, 'home')"/>
    @endif
    <meta name="theme-color" content="#0a2a1b">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="preload" href="{{ asset('fonts/saira-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/figtree-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ $css('css/site.css') }}">
    <script type="speculationrules">{"prefetch":[{"where":{"and":[{"href_matches":"/*"},{"not":{"href_matches":["/taux-du-jour*","/en/rate*"]}}]},"eagerness":"moderate"}]}</script>
    <script src="{{ $css('js/site.js') }}" defer></script>
</head>
<body>
<a class="skip" href="#contenu">{{ __('site.skip') }}</a>
<header class="top">
    <div class="wrap top-row">
        <a class="brand" href="{{ route("$l.home") }}" aria-label="{{ __('site.home_link') }}"><img src="{{ asset('img/jetcash.webp') }}" width="360" height="129" alt=""></a>
        <button class="menu-button" type="button" popovertarget="menu">{{ __('site.menu') }}</button>
        <nav id="menu" class="menu" popover aria-label="{{ __('site.menu') }}">
            @foreach (__('site.nav') as $name => $label)
                <a href="{{ route("$l.$name") }}" @if ($page === $name) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
            <a href="{{ route($other.'.'.($exists ? $page : 'home')) }}" hreflang="{{ $other }}" lang="{{ $other }}">{{ __('site.other_language') }}</a>
            <a class="button" href="{{ route("$l.home") }}#taux">{{ __('site.ask_rate') }}</a>
        </nav>
    </div>
</header>
<main id="contenu" tabindex="-1">
    {{ $slot }}
</main>
<footer class="foot">
    <div class="wrap foot-grid">
        <img class="foot-logo" src="{{ asset('img/jetcash-complet.webp') }}" width="440" height="486" alt="JetCash, la nouvelle vision du change" loading="lazy">
        <div>
            <p class="foot-about">{{ __('site.foot.about') }}</p>
            @if (config('jetcash.licence'))<p>{{ __('site.legal.labels.licence') }} {{ config("jetcash.licence.$l") }}</p>@endif
            <h2>{{ __('site.hours.title') }}</h2>
            <x-hours/>
        </div>
        <nav aria-labelledby="plan">
            <h2 id="plan">{{ __('site.foot.site') }}</h2>
            @foreach (__('site.nav') as $name => $label)<a href="{{ route("$l.$name") }}">{{ $label }}</a>@endforeach
            <a href="{{ route("$l.legal") }}">{{ __('site.foot.legal') }}</a>
            <a href="{{ route("$l.legal") }}#vie-privee">{{ __('site.foot.privacy') }}</a>
        </nav>
        <div>
            <h2>{{ __('site.foot.reach') }}</h2>
            <a href="{{ $phone }}">{{ config('jetcash.phone') }}</a>
            @if ($whatsapp = config('jetcash.whatsapp'))<a href="https://wa.me/{{ $whatsapp }}">WhatsApp</a>@endif
            <a href="mailto:{{ config('jetcash.email') }}">{{ config('jetcash.email') }}</a>
            @foreach (config('jetcash.social') as $name => $url)<a href="{{ $url }}">{{ $name }}</a>@endforeach
        </div>
    </div>
    <p class="wrap foot-end">© {{ date('Y') }} JetCash. {{ __('site.foot.by') }} <a href="https://slabtech.dev">Slabtech</a></p>
</footer>
</body>
</html>
