{{-- Un billet aux bords incurvés, forme reprise du logo. Dessin seul : le nom de la devise est écrit à côté. --}}
@props(['code'])
<svg {{ $attributes->class(['note', "note-$code"]) }} viewBox="0 0 320 170" aria-hidden="true" focusable="false">
    <path class="note-paper" d="M4 6Q160 34 316 6Q300 85 316 164Q160 136 4 164Q20 85 4 6Z"/>
    <path class="note-line" d="M19 24Q160 46 301 24Q290 85 301 146Q160 124 19 146Q30 85 19 24Z"/>
    <path class="note-arc" d="M82 122Q160 94 238 122Q160 106 82 122Z"/>
    <circle class="note-seal" cx="160" cy="85" r="36"/>
    <text class="note-sign" x="160" y="102" text-anchor="middle">{{ config("jetcash.currencies.$code") }}</text>
    <text class="note-code" x="42" y="64">{{ $code }}</text>
    <text class="note-code" x="278" y="122" text-anchor="end">{{ $code }}</text>
</svg>
