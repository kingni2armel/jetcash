@props(['code'])
@php($l = app()->getLocale())
@php([$name, $use] = __("site.currencies.$code"))
<li class="currency">
    <x-note :code="$code"/>
    <h3>{{ $name }}</h3>
    <p>{{ $use }}</p>
    <div class="trade">
        <a href="{{ route("$l.rate", ['sens' => 'acheter', 'devise' => $code]) }}" aria-label="{{ __('site.rate.ask_buy', ['currency' => $name]) }}">{{ __('site.rate.buy_short') }}</a>
        <a href="{{ route("$l.rate", ['sens' => 'vendre', 'devise' => $code]) }}" aria-label="{{ __('site.rate.ask_sell', ['currency' => $name]) }}">{{ __('site.rate.sell_short') }}</a>
    </div>
</li>
