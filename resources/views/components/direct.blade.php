<div class="direct">
    @if ($whatsapp = config('jetcash.whatsapp'))<a class="link" href="https://wa.me/{{ $whatsapp }}">{{ __('site.whatsapp') }}</a>@endif
    <a class="link" href="tel:{{ str_replace(' ', '', config('jetcash.phone')) }}">{{ __('site.call', ['phone' => config('jetcash.phone')]) }}</a>
</div>
