<dl class="hours">
    @foreach (config('jetcash.hours') as $key => [$days, $from, $to])
        @php($time = fn ($hour) => date(__('site.hours.format'), strtotime($hour)))
        <div><dt>{{ __("site.hours.$key") }}</dt><dd>{{ __('site.hours.range', ['from' => $time($from), 'to' => $time($to)]) }}</dd></div>
    @endforeach
    <div><dt>{{ __('site.hours.sunday') }}</dt><dd>{{ __('site.hours.closed') }}</dd></div>
</dl>
