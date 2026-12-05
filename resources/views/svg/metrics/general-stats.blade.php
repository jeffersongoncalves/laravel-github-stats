<text class="title" x="20" y="30">GitHub Stats</text>
@foreach($general_stats as $i => $stat)
  <g transform="translate(20, {{ 64 + $i * 27 }})">
    <svg class="icon" viewBox="0 0 16 16" width="14" height="14" x="0" y="-11">
      @include('github-stats::svg.partials.icon', ['icon' => $stat['icon']])
    </svg>
    <text class="label" x="22" y="0">{{ $stat['label'] }}</text>
    <text class="value" x="{{ $w - 130 }}" y="0" text-anchor="end">{{ number_format($stat['value']) }}</text>
  </g>
@endforeach
<g transform="translate({{ $w - 62 }}, 100)">
  <circle r="34" fill="#{{ $rank_color }}" fill-opacity="0.1" stroke="#{{ $rank_color }}" stroke-width="2.5"/>
  <text class="grade" y="8" text-anchor="middle" fill="#{{ $rank_color }}">{{ $rank }}</text>
  <text class="muted" y="56" text-anchor="middle">Rating</text>
</g>
