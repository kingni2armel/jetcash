@php($l = app()->getLocale())
<x-layout page="transfer">
    <x-head :title="__('site.transfer.title')" :lead="__('site.transfer.lead')" :notes="['XOF', 'USD', 'EUR']">
        <div class="actions">
            <a class="button" href="{{ route("$l.contact", ['sujet' => 'transfert']) }}#formulaire">{{ __('site.transfer.action') }}</a>
            <x-direct/>
        </div>
    </x-head>
    <section id="pays" class="wrap section">
        <h2>{{ __('site.transfer.countries_title') }}</h2>
        <div class="regions">
            @foreach (__('site.transfer.countries') as $region => $countries)
                <div><h3>{{ $region }}</h3><ul>@foreach ($countries as $country)<li>{{ $country }}</li>@endforeach</ul></div>
            @endforeach
        </div>
        <p class="lead">{{ __('site.transfer.other') }}</p>
    </section>
    <section class="services">
        <div class="wrap section bring">
            <h2>{{ __('site.transfer.bring_title') }}</h2>
            <ul>@foreach (__('site.transfer.bring') as $item)<li>{{ $item }}</li>@endforeach</ul>
        </div>
    </section>
</x-layout>
