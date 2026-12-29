@php
    $l = app()->getLocale();
    $fields = ['name' => ['text', 'name', 120, ''], 'email' => ['email', 'email', 180, ''], 'phone' => ['tel', 'tel', 30, ''], 'subject' => ['text', 'off', 150, $subject]];
@endphp
<x-layout page="contact">
    <x-head :title="__('site.contact.title')" :lead="__('site.contact.lead')" :notes="['GBP', 'XOF', 'JPY']">
        <div class="actions">
            <a class="link" href="tel:{{ str_replace(' ', '', config('jetcash.phone')) }}">{{ config('jetcash.phone') }}</a>
            @if ($whatsapp = config('jetcash.whatsapp'))<a class="link" href="https://wa.me/{{ $whatsapp }}">WhatsApp</a>@endif
            <a class="link" href="mailto:{{ config('jetcash.email') }}">{{ config('jetcash.email') }}</a>
        </div>
    </x-head>
    <section id="bureaux" class="wrap section visit-row">
        <div>
            <h2>{{ __('site.home.offices_title') }}</h2>
            <x-offices/>
        </div>
        <div class="panel">
            <h3>{{ __('site.hours.title') }}</h3>
            <x-hours/>
        </div>
    </section>
    <section id="formulaire" class="services" aria-labelledby="form-title">
        <div class="wrap section write">
            <div>
                <h2 id="form-title">{{ __('site.form.title') }}</h2>
                <p class="lead">{{ __('site.form.lead') }}</p>
            </div>
            <div class="panel">
                @if (session('sent'))
                    <p class="notice notice-ok" role="status">{{ __('site.form.sent') }}</p>
                @else
                    @if (session('failed') || $errors->any())
                        <p class="notice" role="alert">{{ session('failed') ?? __('site.form.invalid') }}</p>
                    @endif
                    <form method="post" action="{{ route("$l.contact.send") }}">
                        @csrf
                        <div class="trap" aria-hidden="true"><label for="site-url-check">{{ __('site.form.trap') }}</label><input id="site-url-check" type="text" name="site_url_check" tabindex="-1" autocomplete="off"></div>
                        @foreach ($fields as $name => [$type, $autocomplete, $max, $value])
                            <div class="field">
                                <label for="{{ $name }}">{{ __("site.form.$name") }}</label>
                                <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}" maxlength="{{ $max }}" @required($name !== 'phone') value="{{ old($name, $value) }}" @error($name) aria-invalid="true" aria-describedby="{{ $name }}-error" @enderror>
                                @error($name)<p class="error" id="{{ $name }}-error">{{ $message }}</p>@enderror
                            </div>
                        @endforeach
                        <div class="field field-wide">
                            <label for="message">{{ __('site.form.message') }}</label>
                            <textarea id="message" name="message" rows="5" minlength="10" maxlength="5000" required @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message', $prefill) }}</textarea>
                            @error('message')<p class="error" id="message-error">{{ $message }}</p>@enderror
                        </div>
                        <button class="button" type="submit" data-sending="{{ __('site.form.sending') }}">{{ __('site.form.submit') }}</button>
                    </form>
                @endif
            </div>
        </div>
    </section>
</x-layout>
