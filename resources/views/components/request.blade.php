{{-- La demande de taux : elle fonctionne sans JavaScript. --}}
@php($l = app()->getLocale())
<div class="request">
    <div class="fan" aria-hidden="true">@foreach (array_keys(config('jetcash.currencies')) as $code)<x-note :code="$code" :class="$loop->first ? 'is-chosen' : ''"/>@endforeach</div>
    <form id="taux" action="{{ route("$l.rate") }}" method="get" aria-labelledby="taux-titre">
        <h2 id="taux-titre">{{ __('site.rate.title') }}</h2>
        <fieldset>
            <legend class="sr">{{ __('site.rate.direction') }}</legend>
            <label><input type="radio" name="sens" value="acheter" checked><span>{{ __('site.rate.buy_label') }}</span></label>
            <label><input type="radio" name="sens" value="vendre"><span>{{ __('site.rate.sell_label') }}</span></label>
        </fieldset>
        <div>
            <label for="devise">{{ __('site.rate.currency') }}</label>
            <select id="devise" name="devise">
                @foreach (array_keys(config('jetcash.currencies')) as $code)<option value="{{ $code }}">{{ __("site.currencies.$code.0") }} ({{ $code }})</option>@endforeach
            </select>
        </div>
        <div>
            <label for="montant">{{ __('site.rate.amount_label') }}</label>
            <input id="montant" name="montant" type="text" inputmode="decimal" maxlength="15" autocomplete="off" pattern="\d[\d\s.,]*" title="{{ __('site.rate.amount_error') }}" aria-describedby="montant-erreur">
            <p id="montant-erreur" class="error amount-error">{{ __('site.rate.amount_error') }}</p>
        </div>
        <button class="button" type="submit">{{ __('site.ask_rate') }}</button>
        <p class="small">{{ __('site.rate.note') }}</p>
    </form>
</div>
