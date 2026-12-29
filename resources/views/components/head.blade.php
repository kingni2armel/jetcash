@props(['title', 'lead' => null, 'notes' => []])
<section class="head">
    <div class="wrap">
        @if ($notes)<div class="head-notes" aria-hidden="true">@foreach ($notes as $code)<x-note :code="$code"/>@endforeach</div>@endif
        <h1>{{ $title }}</h1>
        @if ($lead)<p class="lead">{{ $lead }}</p>@endif
        {{ $slot }}
    </div>
</section>
