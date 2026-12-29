@php($l = app()->getLocale())
<x-layout page="home">
    <section class="opening">
        <div class="wrap opening-row">
            <div class="opening-text">
                <h1>{{ __('site.home.title') }}</h1>
                <p class="lead">{{ __('site.home.lead') }}</p>
                <x-direct/>
            </div>
            <x-request/>
        </div>
    </section>

    <section class="wrap section">
        <h2>{{ __('site.home.currencies_title') }}</h2>
        <p class="lead">{{ __('site.home.currencies_text') }}</p>
        <ul class="currencies">@foreach (array_keys(config('jetcash.currencies')) as $code)<x-currency :code="$code"/>@endforeach</ul>
    </section>

    <section class="services" aria-labelledby="services">
        <div class="wrap section">
            <h2 id="services">{{ __('site.home.services_title') }}</h2>
            <div class="services-row">
                @foreach (__('site.home.services') as $route => [$verb, $text, $link])
                    <article>
                        <h3>{{ $verb }}</h3>
                        <p>{{ $text }}</p>
                        <a class="link" href="{{ route("$l.$route") }}">{{ $link }}</a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="wrap section steps-section">
        <h2>{{ __('site.home.steps_title') }}</h2>
        <div class="steps">
            <svg viewBox="0 0 1200 150" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M0 146Q600-94 1200 146Q600-62 0 146Z"/></svg>
            <ol>@foreach (__('site.home.steps') as [$title, $text])<li><h3>{{ $title }}</h3><p>{{ $text }}</p></li>@endforeach</ol>
        </div>
    </section>

    <section class="visit">
        <div class="wrap section visit-row">
            <div>
                <h2>{{ __('site.home.offices_title') }}</h2>
                <x-offices/>
            </div>
            <div class="panel">
                <h3>{{ __('site.hours.title') }}</h3>
                <x-hours/>
                <a class="button" href="{{ route("$l.contact") }}">{{ __('site.nav.contact') }}</a>
            </div>
        </div>
    </section>

    <section id="partenaires" class="wrap section">
        <h2>{{ __('site.home.partners_title') }}</h2>
        <ul class="partners">@foreach (config('jetcash.partners') as $name => $file)<li><img src="{{ asset("img/partenaires/$file") }}" alt="{{ $name }}" loading="lazy" decoding="async"></li>@endforeach</ul>
    </section>
</x-layout>
