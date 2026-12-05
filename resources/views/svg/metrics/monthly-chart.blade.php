<text class="title" x="20" y="30">Monthly Contributions</text>
@include('github-stats::svg.metrics.line-chart', ['series' => $activity['monthly'], 'top' => 52, 'label_step' => 2, 'dots' => false])
