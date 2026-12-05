# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased](https://github.com/jeffersongoncalves/laravel-github-stats/compare/v1.6.0...HEAD)

## [1.0.0](https://github.com/jeffersongoncalves/laravel-github-stats/releases/tag/v1.0.0) - 2026-02-27

### Added

- GitHub Stats SVG card (`/api/stats`)
- Top Languages SVG card (`/api/top-langs`)
- Contribution Streak SVG card (`/api/streak`)
- Achievement Trophies SVG card (`/api/trophies`)
- Health check endpoint (`/api/health`)
- GitHub GraphQL and REST API integration
- Two-layer caching (data + rendered SVG)
- 6 built-in themes (tokyonight, dark, radical, merko, gruvbox, onedark)
- Custom color overrides via query parameters
- Username lock middleware for security
- Scheduled cache refresh command (`github:refresh`)

## [v1.6.0](https://github.com/jeffersongoncalves/laravel-github-stats/compare/v1.5.1...v1.6.0) - 2026-12-05

### What's new

New SVG cards inspired by the github-metrics layout (#16):

| Route | Card |
|---|---|
| `/api/metrics` | All-in-one card: profile name, developer score, monthly chart, stats with weighted rating (S → C), languages and daily activity graph |
| `/api/dev-score` | Developer score bars (contribution days, followers, repos, stars) |
| `/api/monthly-chart` | Monthly contributions, last 10 months |
| `/api/activity-graph` | Daily contributions, last 31 days |

- `/api/metrics` blocks toggle with `profile`, `devscore`, `header`, `stats`, `languages`, `graph` (`=false`).
- `hide_langs=HTML,CSS` removes languages and renormalizes percentages.
- All themes and color overrides work on the new cards.
- Activity data reuses the already-fetched contribution calendar (no extra GitHub API calls), cached as `github:activity` and refreshed by `github:refresh`.

**Full Changelog**: https://github.com/jeffersongoncalves/laravel-github-stats/compare/v1.5.1...v1.6.0

## [v1.5.1](https://github.com/jeffersongoncalves/laravel-github-stats/compare/v1.5.0...v1.5.1) - 2026-10-28

### Fixes

- Retry transient GitHub GraphQL failures (5xx and connection errors) with backoff; 4xx (bad token, rate limit) still fail fast. (#10, #11)
- Yearly contribution/commit loops stop after an exhausted 5xx retry instead of paying the backoff once per year.
- Error logs cap the response body at 500 chars, so GitHub's HTML error pages no longer flood the log.

### New config

`github-stats.retry.times` (default `3`) and `github-stats.retry.sleep` (ms, default `2000`), via `GITHUB_STATS_RETRY_TIMES` / `GITHUB_STATS_RETRY_SLEEP`. Republish the config or add the keys manually; defaults apply when absent.

**Full Changelog**: https://github.com/jeffersongoncalves/laravel-github-stats/compare/v1.5.0...v1.5.1

## [v1.5.0](https://github.com/jeffersongoncalves/laravel-github-stats/compare/v1.4.1...v1.5.0) - 2026-06-21

**Full Changelog**: https://github.com/jeffersongoncalves/laravel-github-stats/compare/v1.4.1...v1.5.0

## [v1.4.1](https://github.com/jeffersongoncalves/laravel-github-stats/compare/v1.4.0...v1.4.1) - 2026-05-23

**Full Changelog**: https://github.com/jeffersongoncalves/laravel-github-stats/compare/v1.4.0...v1.4.1

## [v1.4.0](https://github.com/jeffersongoncalves/laravel-github-stats/compare/v1.3.0...v1.4.0) - 2026-05-23

### What's Changed\n- feat: add Laravel 13 support\n- Auto-generated changelog will follow.

## [v1.3.0](https://github.com/jeffersongoncalves/laravel-github-stats/compare/v1.2.0...v1.3.0) - 2026-03-01

**Full Changelog**: https://github.com/jeffersongoncalves/laravel-github-stats/compare/v1.2.0...v1.3.0

## [v1.2.0](https://github.com/jeffersongoncalves/laravel-github-stats/compare/v1.1.3...v1.2.0) - 2026-02-28

### New Feature

#### Private Repository Stats

- **Stats card**: `restrictedContributionsCount` is now added to total commits, ensuring contributions to private repos are counted
- **Streak card**: `restrictedContributionsCount` is now queried per year and added to the total contributions count
- Requires GitHub token with `repo` scope to access private repo data (see config: `github-stats.token`)

#### Also includes (from v1.1.x patches)

- Fix: CSS animation `transform` no longer overrides SVG positioning in stats and streak cards
- Fix: Trophies SVG `fill-opacity` attribute escaping

## [v1.1.3](https://github.com/jeffersongoncalves/laravel-github-stats/compare/v1.1.2...v1.1.3) - 2026-02-28

### Bug Fix

- **Stats card**: Fixed all stat rows rendering in the upper-left corner. Same CSS `transform` animation issue as the streak card (fixed in v1.1.2) — CSS `transform: translateX()` was overriding the SVG `transform` attribute on each stat row.

## [v1.1.2](https://github.com/jeffersongoncalves/laravel-github-stats/compare/v1.1.1...v1.1.2) - 2026-02-28

### Bug Fix

- **Streak card**: Fixed all sections rendering in the upper-left corner. CSS `transform: translateY()` in the fade-in animation was overriding the SVG `transform` attribute, resetting all group positions to (0,0). Animation now only animates `opacity`.

## [v1.1.1](https://github.com/jeffersongoncalves/laravel-github-stats/compare/v1.1.0...v1.1.1) - 2026-02-28

### Bug Fixes

- **Streak card**: Fixed positioning of ring and fire icon overlapping with other sections. Reduced ring size and aligned all three sections to the same vertical rhythm.
- **Trophies card**: Fixed SVG parse error caused by Blade escaping quotes in `fill-opacity` attribute. The `no_bg` parameter now works correctly.

## [v1.1.0](https://github.com/jeffersongoncalves/laravel-github-stats/compare/v1.0.0...v1.1.0) - 2026-02-28

### What's Changed

#### Streak Card - All-Time Data

- Streak card now fetches contribution data for **all years** since account creation (not just the last ~1 year)
- Added `createdAt` to GraphQL query and new `fetchAllTimeContributions()` method
- Total Contributions date range now shows full account lifetime (e.g. "Sep 22, 2010 - Present")
- Visual improvements: ring around current streak number, fade-in animations, fire icon repositioned, icon-colored current streak value

#### Trophies Card - New Parameters & Dark Theme Support

- New `column` parameter (1-10) to control trophy grid layout
- New `no_frame` parameter to remove trophy card borders
- New `no_bg` parameter for transparent trophy card backgrounds
- Dark-theme-aware trophy colors: gold/silver/bronze text colors now adapt based on background luminance
- Improved icon opacity (0.6) and font sizes in dark themes

#### Tests

- Updated test fakes with `createdAt` and `Http::sequence()` for multi-call GraphQL
- Added tests for `column`, `no_frame`, `no_bg` trophies parameters
- Added test for streak `created_at` date display
