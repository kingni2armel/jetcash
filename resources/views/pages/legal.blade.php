@php($l = app()->getLocale())
<x-layout page="legal">
    <x-head :title="__('site.legal.title')"/>
    <div class="wrap section legal">
        @foreach (__('site.legal.sections') as $id => [$title, $paragraphs])
            <section id="{{ $id }}">
                <h2>{{ $title }}</h2>
                @foreach ($paragraphs as $paragraph)<p>{{ $paragraph }}</p>@endforeach
                @if ($id === 'editeur')
                    @foreach (__('site.legal.labels') as $key => $label)
                        @if ($value = config("jetcash.$key"))<p><strong>{{ $label }}</strong> {{ is_array($value) ? $value[$l] : $value }}</p>@endif
                    @endforeach
                @endif
            </section>
        @endforeach
        <address>JetCash<br>{{ __('site.contact.offices.bali.1') }}<br><a href="tel:{{ str_replace(' ', '', config('jetcash.phone')) }}">{{ config('jetcash.phone') }}</a><br><a href="mailto:{{ config('jetcash.email') }}">{{ config('jetcash.email') }}</a></address>
        <p>{{ __('site.legal.credits') }}</p>
    </div>
</x-layout>
