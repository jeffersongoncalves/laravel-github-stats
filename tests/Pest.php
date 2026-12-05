<?php

use JeffersonGoncalves\GitHubStats\Tests\TestCase;

uses(TestCase::class)->in('Feature', 'Unit');

function fakeGraphQLResponse(array $overrides = []): array
{
    return array_merge_recursive([
        'data' => [
            'user' => [
                'name' => 'Test User',
                'login' => 'testuser',
                'avatarUrl' => 'https://github.com/testuser.png',
                'createdAt' => '2026-01-01T00:00:00Z',
                'followers' => ['totalCount' => 42],
                'following' => ['totalCount' => 10],
                'repositories' => [
                    'totalCount' => 15,
                    'nodes' => [
                        [
                            'name' => 'repo-1',
                            'stargazerCount' => 100,
                            'forkCount' => 20,
                            'primaryLanguage' => ['name' => 'PHP', 'color' => '#4F5D95'],
                            'languages' => [
                                'edges' => [
                                    ['size' => 50000, 'node' => ['name' => 'PHP', 'color' => '#4F5D95']],
                                    ['size' => 10000, 'node' => ['name' => 'Blade', 'color' => '#f7523f']],
                                ],
                            ],
                        ],
                        [
                            'name' => 'repo-2',
                            'stargazerCount' => 50,
                            'forkCount' => 5,
                            'primaryLanguage' => ['name' => 'JavaScript', 'color' => '#f1e05a'],
                            'languages' => [
                                'edges' => [
                                    ['size' => 30000, 'node' => ['name' => 'JavaScript', 'color' => '#f1e05a']],
                                ],
                            ],
                        ],
                    ],
                    'pageInfo' => ['hasNextPage' => false, 'endCursor' => null],
                ],
                'contributionsCollection' => [
                    'totalCommitContributions' => 500,
                    'totalIssueContributions' => 30,
                    'totalPullRequestContributions' => 80,
                    'totalPullRequestReviewContributions' => 25,
                    'restrictedContributionsCount' => 0,
                    'contributionCalendar' => [
                        'totalContributions' => 635,
                        'weeks' => [
                            [
                                'contributionDays' => [
                                    ['date' => '2026-02-25', 'contributionCount' => 5],
                                    ['date' => '2026-02-26', 'contributionCount' => 3],
                                    ['date' => '2026-02-27', 'contributionCount' => 7],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ], $overrides);
}

function fakeYearContributionResponse(): array
{
    return [
        'data' => [
            'user' => [
                'contributionsCollection' => [
                    'totalCommitContributions' => 500,
                    'restrictedContributionsCount' => 0,
                    'contributionCalendar' => [
                        'totalContributions' => 635,
                        'weeks' => [
                            [
                                'contributionDays' => [
                                    ['date' => '2026-02-25', 'contributionCount' => 5],
                                    ['date' => '2026-02-26', 'contributionCount' => 3],
                                    ['date' => '2026-02-27', 'contributionCount' => 7],
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ];
}
