<?php

namespace JeffersonGoncalves\GitHubStats\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Cache;
use JeffersonGoncalves\GitHubStats\Services\GitHubService;
use JeffersonGoncalves\GitHubStats\Services\ThemeService;

class StatsController extends Controller
{
    public function __construct(
        protected GitHubService $github,
        protected ThemeService $themeService,
    ) {}

    public function stats(Request $request): Response
    {
        $theme = $this->resolveTheme($request);
        $hideBorder = $this->resolveHideBorder($request);
        $cacheKey = $this->buildSvgCacheKey('stats', $request);

        $svg = $this->github->rememberSvg($cacheKey, function () use ($theme, $hideBorder) {
            $stats = $this->github->getStats();

            /** @var view-string $view */
            $view = 'github-stats::svg.stats';

            return view($view, [
                'theme' => $theme,
                'hide_border' => $hideBorder,
                'title' => $stats['name'],
                'stats' => [
                    ['label' => 'Total Stars', 'value' => $stats['total_stars'], 'icon' => 'star'],
                    ['label' => 'Total Commits', 'value' => $stats['total_commits'], 'icon' => 'commit'],
                    ['label' => 'Total PRs', 'value' => $stats['total_prs'], 'icon' => 'pr'],
                    ['label' => 'Total Issues', 'value' => $stats['total_issues'], 'icon' => 'issue'],
                    ['label' => 'Followers', 'value' => $stats['followers'], 'icon' => 'followers'],
                ],
            ])->render();
        });

        return $this->svgResponse($svg);
    }

    public function topLangs(Request $request): Response
    {
        $theme = $this->resolveTheme($request);
        $hideBorder = $this->resolveHideBorder($request);
        $cacheKey = $this->buildSvgCacheKey('langs', $request);

        $svg = $this->github->rememberSvg($cacheKey, function () use ($theme, $hideBorder) {
            $languages = $this->github->getLanguages();

            /** @var view-string $view */
            $view = 'github-stats::svg.top-langs';

            return view($view, [
                'theme' => $theme,
                'hide_border' => $hideBorder,
                'languages' => $languages,
                'title' => 'Most Used Languages',
            ])->render();
        });

        return $this->svgResponse($svg);
    }

    public function streak(Request $request): Response
    {
        $theme = $this->resolveTheme($request);
        $hideBorder = $this->resolveHideBorder($request);
        $cacheKey = $this->buildSvgCacheKey('streak', $request);

        $svg = $this->github->rememberSvg($cacheKey, function () use ($theme, $hideBorder) {
            $streak = $this->github->getStreak();

            /** @var view-string $view */
            $view = 'github-stats::svg.streak';

            return view($view, [
                'theme' => $theme,
                'hide_border' => $hideBorder,
                'streak' => $streak,
            ])->render();
        });

        return $this->svgResponse($svg);
    }

    public function trophies(Request $request): Response
    {
        $theme = $this->resolveTheme($request);
        $hideBorder = $this->resolveHideBorder($request);
        $columns = $this->resolveTrophyColumns($request);
        $noFrame = $this->resolveBooleanParam($request, 'no_frame');
        $noBg = $this->resolveBooleanParam($request, 'no_bg');
        $cacheKey = $this->buildSvgCacheKey('trophies', $request);

        $svg = $this->github->rememberSvg($cacheKey, function () use ($theme, $hideBorder, $columns, $noFrame, $noBg) {
            $trophies = $this->github->getTrophies();

            /** @var view-string $view */
            $view = 'github-stats::svg.trophies';

            return view($view, [
                'theme' => $theme,
                'hide_border' => $hideBorder,
                'trophies' => $trophies,
                'columns' => $columns,
                'no_frame' => $noFrame,
                'no_bg' => $noBg,
            ])->render();
        });

        return $this->svgResponse($svg);
    }

    public function metrics(Request $request): Response
    {
        $show = fn (string $param) => $this->resolveBooleanParam($request, $param, true);

        return $this->renderMetrics($request, 'metrics', 850, [
            [$show('profile') ? ['profile'] : [], 44],
            [array_keys(array_filter(['dev-score' => $show('devscore'), 'monthly-chart' => $show('header')])), 178],
            [array_keys(array_filter(['general-stats' => $show('stats'), 'languages' => $show('languages')])), 200],
            [$show('graph') ? ['activity-graph'] : [], 180],
        ]);
    }

    public function devScore(Request $request): Response
    {
        return $this->renderMetrics($request, 'dev-score', 495, [[['dev-score'], 178]]);
    }

    public function monthlyChart(Request $request): Response
    {
        return $this->renderMetrics($request, 'monthly-chart', 495, [[['monthly-chart'], 178]]);
    }

    public function activityGraph(Request $request): Response
    {
        return $this->renderMetrics($request, 'activity-graph', 495, [[['activity-graph'], 180]]);
    }

    public function health(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'cache' => Cache::has('github:user_stats') ? 'warm' : 'cold',
            'last_update' => Cache::get('github:last_refresh', 'never'),
            'username' => config('github-stats.username'),
        ]);
    }

    /**
     * @return array{bg: string, title: string, text: string, icon: string, border: string}
     */
    protected function resolveTheme(Request $request): array
    {
        $themeName = $request->get('theme', config('github-stats.defaults.theme', 'tokyonight'));

        return $this->themeService->resolve($themeName, [
            'bg_color' => $request->get('bg_color'),
            'title_color' => $request->get('title_color'),
            'text_color' => $request->get('text_color'),
            'icon_color' => $request->get('icon_color'),
            'border_color' => $request->get('border_color'),
        ]);
    }

    protected function resolveHideBorder(Request $request): bool
    {
        return filter_var(
            $request->get('hide_border', config('github-stats.defaults.hide_border', false)),
            FILTER_VALIDATE_BOOLEAN
        );
    }

    protected function resolveTrophyColumns(Request $request): ?int
    {
        $column = $request->get('column');
        if ($column === null) {
            return null;
        }

        return max(1, min(10, (int) $column));
    }

    protected function resolveBooleanParam(Request $request, string $param, bool $default = false): bool
    {
        return filter_var($request->get($param, $default), FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Render the block-based metrics card (or a single block of it).
     *
     * @param  array<int, array{0: array<int, string>, 1: int}>  $rows  blocks per row, row height
     */
    protected function renderMetrics(Request $request, string $card, int $width, array $rows): Response
    {
        $theme = $this->resolveTheme($request);
        $hideBorder = $this->resolveHideBorder($request);
        $hiddenLangs = array_filter(array_map(
            fn (string $lang) => strtolower(trim($lang)),
            explode(',', (string) $request->get('hide_langs', '')),
        ));

        $svg = $this->github->rememberSvg($this->buildSvgCacheKey($card, $request), function () use ($theme, $hideBorder, $hiddenLangs, $width, $rows) {
            $layout = $this->layoutBlocks($rows, $width);
            $names = array_column($layout['blocks'], 'name');
            $needs = fn (string ...$blocks) => array_intersect($blocks, $names) !== [];

            // Only load what the requested blocks render: getStats() pays a
            // per-year all-time commits query on a cold cache.
            $stats = $needs('profile', 'dev-score', 'general-stats') ? $this->github->getStats() : null;
            $activity = $needs('dev-score', 'monthly-chart', 'activity-graph', 'general-stats') ? $this->github->getActivity() : null;

            $data = [
                ...$layout,
                'width' => $width,
                'theme' => $theme,
                'hide_border' => $hideBorder,
                'name' => $stats['name'] ?? '',
                'activity' => $activity,
                'languages' => $needs('languages') ? $this->visibleLanguages($hiddenLangs) : [],
            ];

            if ($stats !== null && $activity !== null) {
                $rank = $this->github->rank($stats);

                $data += [
                    'rank' => $rank,
                    'rank_color' => match (true) {
                        $rank === 'S' => 'fbbf24',
                        str_starts_with($rank, 'A') => '34d399',
                        str_starts_with($rank, 'B') => '60a5fa',
                        default => '9ca3af',
                    },
                    'dev_score' => [
                        ['label' => 'Contribution Days', 'value' => "{$activity['active_days']} days", 'ratio' => $activity['active_days'] / 365, 'color' => '58a6ff'],
                        ['label' => 'Community Reach', 'value' => number_format($stats['followers']).' followers', 'ratio' => $stats['followers'] / 1000, 'color' => 'f0883e'],
                        ['label' => 'Repositories', 'value' => number_format($stats['total_repos']).' repos', 'ratio' => $stats['total_repos'] / 50, 'color' => 'd29922'],
                        ['label' => 'Stars Earned', 'value' => number_format($stats['total_stars']).' stars', 'ratio' => $stats['total_stars'] / 1000, 'color' => '3fb950'],
                    ],
                    'general_stats' => [
                        ['label' => 'Total Stars', 'value' => $stats['total_stars'], 'icon' => 'star'],
                        ['label' => 'Contributions (1y)', 'value' => $activity['total'], 'icon' => 'activity'],
                        ['label' => 'Total Commits', 'value' => $stats['total_commits'], 'icon' => 'commit'],
                        ['label' => 'Total PRs', 'value' => $stats['total_prs'], 'icon' => 'pr'],
                        ['label' => 'Total Issues', 'value' => $stats['total_issues'], 'icon' => 'issue'],
                    ],
                ];
            }

            /** @var view-string $view */
            $view = 'github-stats::svg.metrics';

            return view($view, $data)->render();
        });

        return $this->svgResponse($svg);
    }

    /**
     * Top languages minus the hidden ones, with percentages renormalized.
     *
     * @param  array<int, string>  $hiddenLangs  lowercase names
     * @return array<int, array{name: string, color: string, size: int, percentage: float}>
     */
    protected function visibleLanguages(array $hiddenLangs): array
    {
        $languages = array_values(array_filter(
            $this->github->getLanguages(),
            fn (array $lang) => ! in_array(strtolower($lang['name']), $hiddenLangs, true),
        ));

        $totalSize = array_sum(array_column($languages, 'size'));
        foreach ($languages as &$lang) {
            $lang['percentage'] = $totalSize > 0 ? round($lang['size'] / $totalSize * 100, 1) : 0.0;
        }
        unset($lang);

        return $languages;
    }

    /**
     * Stack rows top to bottom, splitting each row evenly between its blocks.
     *
     * @param  array<int, array{0: array<int, string>, 1: int}>  $rows
     * @return array{blocks: array<int, array{name: string, x: float, y: int, w: float, h: int}>, height: int}
     */
    protected function layoutBlocks(array $rows, int $width): array
    {
        $gap = 12;
        $y = 0;
        $blocks = [];

        foreach ($rows as [$names, $height]) {
            if ($names === []) {
                continue;
            }

            $blockWidth = ($width - $gap * (count($names) - 1)) / count($names);
            foreach (array_values($names) as $i => $name) {
                $blocks[] = ['name' => $name, 'x' => $i * ($blockWidth + $gap), 'y' => $y, 'w' => $blockWidth, 'h' => $height];
            }
            $y += $height + $gap;
        }

        return ['blocks' => $blocks, 'height' => max(1, $y - $gap)];
    }

    protected function buildSvgCacheKey(string $card, Request $request): string
    {
        $params = $request->only([
            'theme', 'bg_color', 'title_color', 'text_color', 'icon_color', 'border_color',
            'hide_border', 'column', 'no_frame', 'no_bg',
            'profile', 'devscore', 'header', 'stats', 'languages', 'graph', 'hide_langs',
        ]);
        $hash = md5(serialize($params));

        return "github:svg:{$card}:{$hash}";
    }

    protected function svgResponse(string $svg): Response
    {
        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml; charset=utf-8',
            'Cache-Control' => 'public, max-age=3600, s-maxage=3600',
            'ETag' => '"'.md5($svg).'"',
            'Expires' => now()->addHour()->toRfc7231String(),
        ]);
    }
}
