<ul class="offices">
    @foreach (config('jetcash.offices') as $key => $map)
        @php([$name, $address] = __("site.contact.offices.$key"))
        <li>
            <h3>{{ $name }}</h3>
            <address>{{ $address }}</address>
            @if ($map)<a class="link" href="{{ $map }}">{{ __('site.contact.directions') }}</a>@else<p>{{ __('site.contact.ask_way') }}</p>@endif
        </li>
    @endforeach
</ul>
