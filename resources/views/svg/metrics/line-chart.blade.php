{{-- Area/line chart. Expects: $series (list of label/count), $w, $top, $label_step, $dots --}}
@php
  $chartHeight = 90;
  $left = 44;
  $chartWidth = $w - $left - 24;
  $n = count($series);
  $max = max([1, ...array_column($series, 'count')]);
  $points = [];
  foreach ($series as $i => $point) {
      $points[] = [
          round($left + ($n > 1 ? $i / ($n - 1) : 0.5) * $chartWidth, 1),
          round($chartHeight - $point['count'] / $max * ($chartHeight - 6), 1),
      ];
  }
  $line = implode(' ', array_map(fn ($p, $i) => ($i ? 'L' : 'M')." {$p[0]} {$p[1]}", $points, array_keys($points)));
@endphp
@if($n > 0)
<g transform="translate(0, {{ $top }})">
  <text class="muted" x="{{ $left - 8 }}" y="4" text-anchor="end">{{ $max }}</text>
  <text class="muted" x="{{ $left - 8 }}" y="{{ $chartHeight / 2 + 3 }}" text-anchor="end">{{ round($max / 2) }}</text>
  <text class="muted" x="{{ $left - 8 }}" y="{{ $chartHeight }}" text-anchor="end">0</text>
  <line x1="{{ $left }}" y1="{{ $chartHeight }}" x2="{{ $left + $chartWidth }}" y2="{{ $chartHeight }}" stroke="#{{ $theme['text'] }}" stroke-opacity="0.2"/>
  <path d="{{ $line }} L {{ $points[$n - 1][0] }} {{ $chartHeight }} L {{ $points[0][0] }} {{ $chartHeight }} Z" fill="url(#metrics-area)"/>
  <path d="{{ $line }}" fill="none" stroke="#{{ $theme['icon'] }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
  @foreach($series as $i => $point)
    @if(($n - 1 - $i) % $label_step === 0)
      @if($dots || $n === 1)
        <circle cx="{{ $points[$i][0] }}" cy="{{ $points[$i][1] }}" r="3.5" fill="#{{ $theme['icon'] }}" stroke="#{{ $theme['bg'] }}" stroke-width="1.5"/>
      @endif
      <text class="muted" x="{{ $points[$i][0] }}" y="{{ $chartHeight + 16 }}" text-anchor="middle">{{ $point['label'] }}</text>
    @endif
  @endforeach
</g>
@else
<text class="muted" x="{{ $w / 2 }}" y="{{ $top + 50 }}" text-anchor="middle">No contributions yet</text>
@endif
