@php(app()->setLocale(request()->is('en', 'en/*') ? 'en' : 'fr'))
<x-layout page="error">
    <x-head :title="__('site.error.title')" :lead="__('site.error.text')">
        <a class="button" href="{{ route(app()->getLocale().'.home') }}">{{ __('site.error.back') }}</a>
    </x-head>
</x-layout>
