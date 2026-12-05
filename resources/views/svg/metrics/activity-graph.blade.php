<text class="title" x="20" y="30">Contribution Activity</text>
@if($activity['daily'] !== [])
<text class="muted" x="20" y="48">Daily contributions · {{ \Carbon\Carbon::parse($activity['daily'][0]['date'])->format('M j') }} – {{ \Carbon\Carbon::parse(last($activity['daily'])['date'])->format('M j, Y') }}</text>
@endif
@include('github-stats::svg.metrics.line-chart', ['series' => $activity['daily'], 'top' => 62, 'label_step' => 5, 'dots' => true])
