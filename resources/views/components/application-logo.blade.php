@props(['color' => '#79B420'])

@php
    $logoUrl = asset('img/LOGO-GREEN-SIGNAL-BRANCA.webp');
@endphp

<span {{ $attributes->merge(['class' => 'inline-block']) }} style="background-color: {{ $color }}; -webkit-mask: url('{{ $logoUrl }}') center / contain no-repeat; mask: url('{{ $logoUrl }}') center / contain no-repeat;"></span>
