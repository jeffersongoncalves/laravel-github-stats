<?xml version="1.0" encoding="UTF-8"?>
<svg width="{{ $width }}" height="{{ $height }}" viewBox="0 0 {{ $width }} {{ $height }}" fill="none" xmlns="http://www.w3.org/2000/svg">
  <style>
    text { font-family: 'Segoe UI', Ubuntu, Sans-Serif; }
    .profile { font-weight: 700; font-size: 28px; fill: #{{ $theme['title'] }}; }
    .title { font-weight: 600; font-size: 16px; fill: #{{ $theme['title'] }}; }
    .label { font-size: 12px; fill: #{{ $theme['text'] }}; }
    .value { font-weight: 600; font-size: 12px; fill: #{{ $theme['text'] }}; }
    .muted { font-size: 10px; fill: #{{ $theme['text'] }}; opacity: 0.7; }
    .grade { font-weight: 700; font-size: 22px; }
    .icon { fill: #{{ $theme['icon'] }}; }
    @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
    .block { animation: fadeIn 0.4s ease forwards; opacity: 0; }
  </style>
  <defs>
    <linearGradient id="metrics-area" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%" stop-color="#{{ $theme['icon'] }}" stop-opacity="0.4"/>
      <stop offset="100%" stop-color="#{{ $theme['icon'] }}" stop-opacity="0.02"/>
    </linearGradient>
  </defs>

  @foreach($blocks as $i => $block)
  <svg class="block" style="animation-delay: {{ $i * 100 }}ms" x="{{ $block['x'] }}" y="{{ $block['y'] }}" width="{{ $block['w'] }}" height="{{ $block['h'] }}">
    @if($block['name'] === 'profile')
      <text class="profile" x="{{ $block['w'] / 2 }}" y="32" text-anchor="middle">{{ $name }}</text>
    @else
      <rect x="0.5" y="0.5" rx="4.5" width="{{ $block['w'] - 1 }}" height="{{ $block['h'] - 1 }}" fill="#{{ $theme['bg'] }}" stroke="{{ $hide_border ? 'none' : '#'.$theme['border'] }}"/>
      @include('github-stats::svg.metrics.'.$block['name'], ['w' => $block['w']])
    @endif
  </svg>
  @endforeach
</svg>
