<?php

use Illuminate\Support\Facades\Http;

beforeEach(function () {
    // Resolve the right payload by inspecting the GraphQL query, so the test is
    // independent of how many times (and in what order) each query runs.
    Http::fake([
        'api.github.com/graphql' => function ($request) {
            $query = $request->data()['query'] ?? '';

            // fetchUserData() is the only query that pulls repositories.
            return str_contains($query, 'repositories(')
                ? Http::response(fakeGraphQLResponse())
                : Http::response(fakeYearContributionResponse());
        },
    ]);
});

it('returns stats as SVG', function () {
    $response = $this->get('/api/stats');

    $response->assertOk()
        ->assertHeader('Content-Type', 'image/svg+xml; charset=utf-8')
        ->assertHeader('Cache-Control', 'max-age=3600, public, s-maxage=3600');

    expect($response->getContent())
        ->toContain('<svg')
        ->toContain('Test User');
});

it('returns top languages as SVG', function () {
    $response = $this->get('/api/top-langs');

    $response->assertOk()
        ->assertHeader('Content-Type', 'image/svg+xml; charset=utf-8');

    expect($response->getContent())
        ->toContain('<svg')
        ->toContain('PHP');
});

it('returns streak as SVG', function () {
    $response = $this->get('/api/streak');

    $response->assertOk()
        ->assertHeader('Content-Type', 'image/svg+xml; charset=utf-8');

    expect($response->getContent())
        ->toContain('<svg')
        ->toContain('Current Streak');
});

it('returns streak with created_at date', function () {
    $response = $this->get('/api/streak');

    $response->assertOk();

    expect($response->getContent())
        ->toContain('Jan 1, 2026')
        ->toContain('Present');
});

it('returns trophies as SVG', function () {
    $response = $this->get('/api/trophies');

    $response->assertOk()
        ->assertHeader('Content-Type', 'image/svg+xml; charset=utf-8');

    expect($response->getContent())
        ->toContain('<svg')
        ->toContain('Stars');
});

it('accepts theme parameter', function () {
    $response = $this->get('/api/stats?theme=dark');

    $response->assertOk();

    expect($response->getContent())
        ->toContain('0d1117'); // dark theme bg color
});

it('accepts hide_border parameter', function () {
    $response = $this->get('/api/stats?hide_border=true');

    $response->assertOk();

    expect($response->getContent())
        ->not->toContain('stroke="#');
});

it('includes ETag header', function () {
    $response = $this->get('/api/stats');

    $response->assertOk();

    expect($response->headers->get('ETag'))->not->toBeNull();
});

it('accepts column parameter for trophies', function () {
    $response = $this->get('/api/trophies?column=3');

    $response->assertOk();

    expect($response->getContent())
        ->toContain('<svg');
});

it('accepts no_frame parameter for trophies', function () {
    $response = $this->get('/api/trophies?no_frame=true');

    $response->assertOk();

    expect($response->getContent())
        ->toContain('stroke="none"');
});

it('accepts no_bg parameter for trophies', function () {
    $response = $this->get('/api/trophies?no_bg=true');

    $response->assertOk();

    expect($response->getContent())
        ->toContain('fill-opacity="0"');
});
