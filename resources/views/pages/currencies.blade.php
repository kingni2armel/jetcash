<x-layout page="currencies">
    <x-head :title="__('site.currencies_page.title')" :lead="__('site.currencies_page.lead')" :notes="['USD', 'EUR', 'GBP']"/>
    <section class="wrap section">
        <h2 class="sr">{{ __('site.nav.currencies') }}</h2>
        <ul class="currencies currencies-large">
            @foreach (array_keys(config('jetcash.currencies')) as $code)<x-currency :code="$code"/>@endforeach
            <li class="currency-other">
                <h3>{{ __('site.currencies_page.other_title') }}</h3>
                <p>{{ __('site.currencies_page.other_text') }}</p>
                <a class="button" href="{{ route(app()->getLocale().'.contact') }}#formulaire">{{ __('site.write') }}</a>
                <x-direct/>
            </li>
        </ul>
    </section>
</x-layout>
