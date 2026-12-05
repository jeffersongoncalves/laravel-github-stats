<div class="filament-hidden">

![Laravel GitHub Stats](https://raw.githubusercontent.com/jeffersongoncalves/laravel-github-stats/main/art/jeffersongoncalves-laravel-github-stats.png)

</div>

# Laravel GitHub Stats

[![Buy Me A Coffee](https://img.shields.io/badge/Buy%20Me%20A%20Coffee-support-FFDD00?style=flat-square&logo=buy-me-a-coffee&logoColor=black)](https://buymeacoffee.com/jeffersongoncalves)

[![Tests](https://github.com/jeffersongoncalves/laravel-github-stats/actions/workflows/tests.yml/badge.svg)](https://github.com/jeffersongoncalves/laravel-github-stats/actions/workflows/tests.yml)
[![PHPStan](https://github.com/jeffersongoncalves/laravel-github-stats/actions/workflows/phpstan.yml/badge.svg)](https://github.com/jeffersongoncalves/laravel-github-stats/actions/workflows/phpstan.yml)
[![Pint](https://github.com/jeffersongoncalves/laravel-github-stats/actions/workflows/pint.yml/badge.svg)](https://github.com/jeffersongoncalves/laravel-github-stats/actions/workflows/pint.yml)
[![Latest Version on Packagist](https://img.shields.io/packagist/v/jeffersongoncalves/laravel-github-stats.svg?style=flat-square)](https://packagist.org/packages/jeffersongoncalves/laravel-github-stats)
[![Total Downloads](https://img.shields.io/packagist/dt/jeffersongoncalves/laravel-github-stats.svg?style=flat-square)](https://packagist.org/packages/jeffersongoncalves/laravel-github-stats)
[![License](https://img.shields.io/packagist/l/jeffersongoncalves/laravel-github-stats.svg?style=flat-square)](LICENSE)

Self-hosted Laravel package that serves dynamic SVG cards with your GitHub statistics. Replace unreliable third-party services (github-readme-stats, streak-stats, github-profile-trophy) with your own private service.

## Features

- **Stats Card** — Total Stars, Commits, PRs, Issues, Followers
- **Top Languages Card** — Horizontal bar chart with top 8 languages
- **Streak Card** — Current Streak, Longest Streak, Total Contributions
- **Trophies Card** — Achievement badges with rank levels (S/A/B/C/D)
- **Metrics Card** — All-in-one dashboard: profile name, developer score, monthly chart, stats with rating (S → C), languages and daily activity graph, each block toggleable
- **Dev Score / Monthly Chart / Activity Graph Cards** — Each metrics block also served as a standalone card
- **6 Built-in Themes** — tokyonight, dark, radical, merko, gruvbox, onedark
- **Custom Colors** — Override any color via query parameters
- **Aggressive Caching** — Two-layer cache (4h data + 1h SVG)
- **Username Locked** — Service locked to a single username via `.env`
- **Background Refresh** — Scheduled command to keep cache warm

## Installation

```bash
composer require jeffersongoncalves/laravel-github-stats
```

Publish the config file:

```bash
php artisan vendor:publish --tag="github-stats-config"
```

## Configuration

Add to your `.env`:

```env
GITHUB_USERNAME=jeffersongoncalves
GITHUB_TOKEN=ghp_xxxxxxxxxxxxxxxxxxxx

# Optional overrides (defaults shown)
GITHUB_STATS_DATA_TTL=14400
GITHUB_STATS_SVG_TTL=3600
GITHUB_STATS_THEME=tokyonight
GITHUB_STATS_ROUTE_PREFIX=api
```

Create a [Personal Access Token](https://github.com/settings/tokens/new) with `read:user` scope. Add `repo` scope if you want private repository stats.

### Config Options

```php
// config/github-stats.php
return [
    'username' => env('GITHUB_USERNAME', 'jeffersongoncalves'),
    'token'    => env('GITHUB_TOKEN'),

    'cache' => [
        'data_ttl' => 14400, // 4 hours
        'svg_ttl'  => 3600,  // 1 hour
    ],

    'defaults' => [
        'theme'       => 'tokyonight',
        'hide_border' => false,
        'show_icons'  => true,
        'langs_count' => 8,
    ],

    'route_prefix' => 'api',
    'middleware'    => [],
];
```

## Endpoints

| Method | Route | Description | Response |
|:------:|:------|:------------|:--------:|
| GET | `/api/stats` | GitHub stats card | SVG |
| GET | `/api/top-langs` | Top languages card | SVG |
| GET | `/api/streak` | Contribution streak card | SVG |
| GET | `/api/trophies` | Achievement trophies card | SVG |
| GET | `/api/metrics` | All-in-one metrics card | SVG |
| GET | `/api/dev-score` | Developer score card | SVG |
| GET | `/api/monthly-chart` | Monthly contributions chart (last 10 months) | SVG |
| GET | `/api/activity-graph` | Daily contribution graph (last 31 days) | SVG |
| GET | `/api/health` | Service health check | JSON |

### Query Parameters

| Param | Default | Options | Applies to |
|:------|:--------|:--------|:-----------|
| `theme` | `tokyonight` | `dark`, `radical`, `merko`, `gruvbox`, `onedark`, `tokyonight` | all cards |
| `hide_border` | `false` | `true`, `false` | all cards |
| `bg_color` | per theme | Any hex (without `#`) | all cards |
| `title_color` | per theme | Any hex | all cards |
| `text_color` | per theme | Any hex | all cards |
| `icon_color` | per theme | Any hex | all cards |
| `border_color` | per theme | Any hex | all cards |
| `column` | auto | `1`–`10` | `/api/trophies` |
| `no_frame` | `false` | `true`, `false` | `/api/trophies` |
| `no_bg` | `false` | `true`, `false` | `/api/trophies` |
| `profile` | `true` | `true`, `false` | `/api/metrics` (name header) |
| `devscore` | `true` | `true`, `false` | `/api/metrics` (developer score) |
| `header` | `true` | `true`, `false` | `/api/metrics` (monthly chart) |
| `stats` | `true` | `true`, `false` | `/api/metrics` (stats + rating) |
| `languages` | `true` | `true`, `false` | `/api/metrics` (languages) |
| `graph` | `true` | `true`, `false` | `/api/metrics` (activity graph) |
| `hide_langs` | empty | Comma-separated names, e.g. `HTML,CSS` | `/api/metrics` |

The rating is a weighted score: commits × 0.3 + PRs × 0.25 + issues × 0.15 + reviews × 0.1 + stars × 0.1 + followers × 0.1, graded `S` (> 1000), `A+` (> 500), `A` (> 300), `A-` (> 200), `B+` (> 150), `B` (> 100), `B-` (> 50), `C+` (> 25) or `C`. Activity blocks use the last-year contribution calendar.

## Usage in GitHub README

```markdown
<div align="center">
  <img height="180em"
    src="https://stats.yourdomain.com/api/stats?theme=tokyonight&hide_border=true" />
  <img height="180em"
    src="https://stats.yourdomain.com/api/top-langs?theme=tokyonight&hide_border=true" />
</div>

<div align="center">
  <img src="https://stats.yourdomain.com/api/streak?theme=tokyonight&hide_border=true" />
</div>

<div align="center">
  <img src="https://stats.yourdomain.com/api/trophies?theme=tokyonight" />
</div>

<div align="center">
  <img src="https://stats.yourdomain.com/api/metrics?theme=tokyonight&hide_langs=HTML,CSS" />
</div>
```

## Cache Refresh

The package includes a scheduled command to keep the cache warm:

```bash
php artisan github:refresh
```

Add to your scheduler (in `routes/console.php` or `app/Console/Kernel.php`):

```php
Schedule::command('github:refresh')->everyFourHours();
```

## Deployment

### Option A — VPS with Forge/Ploi

1. Provision a small VPS (1 vCPU, 1GB RAM)
2. Deploy your Laravel app with this package
3. Set `.env` variables
4. Setup Redis for caching
5. Configure scheduler: `* * * * * php artisan schedule:run`
6. Point subdomain: `stats.yourdomain.com`
7. SSL via Let's Encrypt

### Option B — Docker

```yaml
services:
  app:
    build: .
    ports: ["8080:80"]
    environment:
      GITHUB_USERNAME: jeffersongoncalves
      GITHUB_TOKEN: ${GITHUB_TOKEN}
    depends_on: [redis]
  redis:
    image: redis:alpine
```

## Testing

```bash
composer test
```

## Static Analysis

```bash
composer analyse
```

## Code Formatting

```bash
composer format
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.
