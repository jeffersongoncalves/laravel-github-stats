<?xml version="1.0" encoding="UTF-8"?>
<svg width="495" height="195" viewBox="0 0 495 195" fill="none" xmlns="http://www.w3.org/2000/svg">
  <style>
    .header { font: 600 18px 'Segoe UI', Ubuntu, Sans-Serif; fill: #{{ $theme['title'] }}; }
    .stat-label { font: 400 14px 'Segoe UI', Ubuntu, Sans-Serif; fill: #{{ $theme['text'] }}; }
    .stat-value { font: 700 14px 'Segoe UI', Ubuntu, Sans-Serif; fill: #{{ $theme['text'] }}; }
    .icon { fill: #{{ $theme['icon'] }}; }
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    .stat-row { animation: fadeIn 0.3s ease-in-out forwards; opacity: 0; }
  </style>

  @unless($hide_border)
  <rect x="0.5" y="0.5" rx="4.5" width="494" height="194" fill="#{{ $theme['bg'] }}" stroke="#{{ $theme['border'] }}" stroke-opacity="1"/>
  @else
  <rect x="0.5" y="0.5" rx="4.5" width="494" height="194" fill="#{{ $theme['bg'] }}" stroke="none"/>
  @endunless

  <g transform="translate(25, 35)">
    <text class="header">{{ $title }}'s GitHub Stats</text>
  </g>

  @foreach($stats as $i => $stat)
  <g class="stat-row" style="animation-delay: {{ $i * 150 }}ms" transform="translate(25, {{ 60 + $i * 25 }})">
    <svg class="icon" viewBox="0 0 16 16" width="16" height="16" x="0" y="-12">
      @include('github-stats::svg.partials.icon', ['icon' => $stat['icon']])
    </svg>
    <text class="stat-label" x="25" y="0">{{ $stat['label'] }}:</text>
    <text class="stat-value" x="220" y="0">{{ number_format($stat['value']) }}</text>
  </g>
  @endforeach
</svg>
