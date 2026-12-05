<text class="title" x="20" y="30">Developer Score</text>
@foreach($dev_score as $i => $metric)
  <g transform="translate(20, {{ 50 + $i * 30 }})">
    <text class="label" x="0" y="10">{{ $metric['label'] }}</text>
    <text class="value" x="{{ $w - 40 }}" y="10" text-anchor="end">{{ $metric['value'] }}</text>
    <rect x="0" y="16" width="{{ $w - 40 }}" height="4" rx="2" fill="#{{ $theme['text'] }}" fill-opacity="0.15"/>
    <rect x="0" y="16" width="{{ round(($w - 40) * min(1, $metric['ratio']), 1) }}" height="4" rx="2" fill="#{{ $metric['color'] }}"/>
  </g>
@endforeach
