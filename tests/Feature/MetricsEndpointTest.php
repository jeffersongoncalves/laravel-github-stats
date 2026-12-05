<?php

use Illuminate\Support\Facades\Http;
use JeffersonGoncalves\GitHubStats\Services\GitHubService;

beforeEach(function () {
    Http::fake([
        'api.github.com/graphql' => function ($request) {
            return str_contains($request->data()['query'] ?? '', 'repositories(')
                ? Http::response(fakeGraphQLResponse())
                : Http::response(fakeYearContributionResponse());
        },
    ]);
});

it('returns the combined metrics card with every block', function () {
    $response = $this->get('/api/metrics');

    $response->assertOk()
        ->assertHeader('Content-Type', 'image/svg+xml; charset=utf-8');

    expect($response->getContent())
        ->toContain('width="850"')
        ->toContain('Test User')
        ->toContain('Developer Score')
        ->toContain('Monthly Contributions')
        ->toContain('GitHub Stats')
        ->toContain('Most Used Languages')
        ->toContain('Contribution Activity')
        ->toContain('Rating');
});

it('hides metrics blocks set to false', function () {
    $content = $this->get('/api/metrics?profile=false&devscore=false&header=false&graph=false')->getContent();

    expect($content)
        ->not->toContain('Test User')
        ->not->toContain('Developer Score')
        ->not->toContain('Monthly Contributions')
        ->not->toContain('Contribution Activity')
        ->toContain('GitHub Stats')
        ->toContain('Most Used Languages');
});

it('excludes languages listed in hide_langs and renormalizes the rest', function () {
    $content = $this->get('/api/metrics?hide_langs=javascript,%20Blade')->getContent();

    expect($content)
        ->toContain('PHP')
        ->toContain('100.0%')
        ->not->toContain('JavaScript')
        ->not->toContain('Blade');
});

it('returns the standalone block cards', function (string $route, string $title) {
    $response = $this->get("/api/{$route}");

    $response->assertOk()
        ->assertHeader('Content-Type', 'image/svg+xml; charset=utf-8');

    expect($response->getContent())
        ->toContain('width="495"')
        ->toContain($title);
})->with([
    ['dev-score', 'Developer Score'],
    ['monthly-chart', 'Monthly Contributions'],
    ['activity-graph', 'Contribution Activity'],
]);

it('skips the all-time commits queries for activity-only cards', function (string $route) {
    $this->get("/api/{$route}")->assertOk();

    Http::assertNotSent(fn ($request) => str_contains($request->data()['query'] ?? '', '$from')
        && str_contains($request->data()['query'] ?? '', 'totalCommitContributions'));
})->with(['monthly-chart', 'activity-graph']);

it('draws a marker when the chart has a single point', function () {
    $content = $this->get('/api/monthly-chart')->getContent();

    expect($content)->toContain('<circle')->toContain('Feb &#039;26');
});

it('derives activity from the last-year calendar', function () {
    $activity = app(GitHubService::class)->getActivity();

    expect($activity['total'])->toBe(15)
        ->and($activity['active_days'])->toBe(3)
        ->and($activity['monthly'])->toBe([['label' => "Feb '26", 'count' => 15]])
        ->and(array_column($activity['daily'], 'count'))->toBe([5, 3, 7]);
});

it('rates developers by weighted score', function (array $overrides, string $rank) {
    $stats = array_merge([
        'total_stars' => 0, 'total_commits' => 0, 'total_prs' => 0,
        'total_issues' => 0, 'total_reviews' => 0, 'followers' => 0,
    ], $overrides);

    expect(app(GitHubService::class)->rank($stats))->toBe($rank);
})->with([
    [[], 'C'],
    [['total_stars' => 250], 'C'],
    [['total_stars' => 251], 'C+'],
    [['total_commits' => 100], 'C+'],
    [['total_commits' => 1000], 'A-'],
    [['total_commits' => 1100], 'A'],
    [['total_commits' => 5000], 'S'],
]);
