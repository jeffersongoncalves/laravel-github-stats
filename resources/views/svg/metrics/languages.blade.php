@php
  $barWidth = $w - 40;
  $column = $barWidth / 2;
  $offset = 0;
@endphp
<text class="title" x="20" y="30">Most Used Languages</text>
<defs>
  <clipPath id="metrics-lang-bar"><rect width="{{ $barWidth }}" height="10" rx="5"/></clipPath>
</defs>
<g transform="translate(20, 48)" clip-path="url(#metrics-lang-bar)">
  <rect width="{{ $barWidth }}" height="10" fill="#{{ $theme['text'] }}" fill-opacity="0.15"/>
  @foreach($languages as $lang)
    @php $segment = round($barWidth * $lang['percentage'] / 100, 2); @endphp
    <rect x="{{ $offset }}" width="{{ $segment }}" height="10" fill="#{{ $lang['color'] }}"/>
    @php $offset += $segment; @endphp
  @endforeach
</g>
@foreach($languages as $i => $lang)
  <g transform="translate({{ 20 + ($i % 2) * $column }}, {{ 86 + intdiv($i, 2) * 26 }})">
    <circle cx="5" cy="-4" r="5" fill="#{{ $lang['color'] }}"/>
    <text class="label" x="16" y="0">{{ $lang['name'] }}</text>
    <text class="muted" x="{{ $column - 16 }}" y="0" text-anchor="end">{{ number_format($lang['percentage'], 1) }}%</text>
  </g>
@endforeach
