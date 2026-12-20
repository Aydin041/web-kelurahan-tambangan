@props(['dark' => false, 'class' => ''])

@php
    $besar = $dark ? '#E6EBFF' : '#1B2A6B';
    $titik = $dark ? '#12202B' : '#1B2A6B';
@endphp

<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 56 56" role="img" aria-label="SIDIKU" {{ $attributes->merge(['class' => $class ?? '']) }}>
  <g fill="{{ $besar }}">
    <ellipse cx="28" cy="14.5" rx="6.8" ry="12"/>
    <ellipse cx="28" cy="14.5" rx="6.8" ry="12" transform="rotate(90 28 28)"/>
    <ellipse cx="28" cy="14.5" rx="6.8" ry="12" transform="rotate(180 28 28)"/>
    <ellipse cx="28" cy="14.5" rx="6.8" ry="12" transform="rotate(270 28 28)"/>
  </g>
  <g fill="#D69A2D">
    <ellipse cx="28" cy="10.6" rx="3.5" ry="6.2" transform="rotate(45 28 28)"/>
    <ellipse cx="28" cy="10.6" rx="3.5" ry="6.2" transform="rotate(135 28 28)"/>
    <ellipse cx="28" cy="10.6" rx="3.5" ry="6.2" transform="rotate(225 28 28)"/>
    <ellipse cx="28" cy="10.6" rx="3.5" ry="6.2" transform="rotate(315 28 28)"/>
  </g>
  <circle cx="28" cy="28" r="4.6" fill="#D69A2D"/>
  <circle cx="28" cy="28" r="1.8" fill="{{ $titik }}"/>
</svg>
