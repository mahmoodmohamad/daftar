# دفتر — Daftar

A personal notebook in one Laravel app: expenses and a monthly budget, notes, reminders, a reading list, a video-idea bank per channel, job applications, daily habits with streaks, subscriptions with renewal dates, and household requests that turn into expenses with one click. Arabic-first (RTL) interface, installable as a PWA, with a JSON API ready for a mobile client.

![Dashboard](docs/screenshots/dashboard.png)

## Why it exists

Most personal trackers are five separate apps that never talk to each other. Daftar keeps one **category** list and one **search box** for everything, so "البيت" means the same thing in an expense, a note, a subscription and a household request.

## Features

| Module | What it does |
| --- | --- |
| **Expenses** | Amount, currency, date, payment method, category, free-text notes. Filter by category, date range or text. |
| **Budget** | One budget per month, with spent / remaining / percentage and a per-category breakdown. Setting the same month again updates it. |
| **Household requests** | Title, estimated amount, status (مطلوب → اتطلب → اتشترى → خلص), assignee, due date. A closed request becomes an expense in one click, in a single transaction. |
| **Notes** | Pinnable, category-tagged, full-text-ish search over title and body. |
| **Reminders** | Date-time, priority, done/reopen. Overdue ones are flagged in the list and on the dashboard. |
| **Books** | Reading status, page progress, rating, start/finish dates. |
| **Video ideas** | One row per idea with a channel, a hook, and a pipeline status (فكرة → سكريبت → تصوير → منشور). |
| **Job applications** | Company, role, source, status funnel, and a follow-up date that surfaces when it is due. |
| **Habits** | Daily ticks, current streak, longest streak, weekly target with progress, last-7-days strip. |
| **Subscriptions** | Amount, currency, billing cycle, next renewal, reminder lead time, and a normalised monthly cost estimate. |
| **Categories** | One shared taxonomy across modules, with colour and description. |
| **Search** | One box, eight sections, scoped to the signed-in user. |
| **Dashboard** | Month spending vs budget, upcoming reminders, renewals, open household requests, books in progress, habits for today, idea and application funnels. |

Plus: installable PWA (manifest, service worker, offline screen), mobile bottom navigation, and a token API.

## Stack

- Laravel 13, PHP 8.4, Blade + Tailwind CSS 4 + Alpine.js
- SQLite by default (MySQL/PostgreSQL work: change `DB_*` in `.env`)
- Laravel Sanctum for API tokens
- PHPUnit feature and unit tests, Pint for code style, GitHub Actions for CI

## Quick start

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

Open <http://localhost:8000>. The seeder creates a demo account:

```
demo@daftar.test / password
```

The demo data is invented (an Egyptian household budget, sample books, sample job applications). Nothing in this repository belongs to a real person. Delete `database/database.sqlite` and run `php artisan migrate` without `--seed` for an empty notebook; the first visitor gets the one-time registration screen.

### Install as an app

Open the site on a phone and use "Add to Home Screen". The manifest is served at `/manifest.webmanifest`, the service worker at `/sw.js`, and the offline screen at `/offline`.

## Screens

| Mobile | Expenses | Household |
| --- | --- | --- |
| ![Mobile](docs/screenshots/mobile.png) | ![Expenses](docs/screenshots/expenses.png) | ![Household](docs/screenshots/household.png) |

More in [`docs/screenshots`](docs/screenshots).

## How it is built

```
app/
├── Http/
│   ├── Controllers/          resource controllers per module + Api/
│   └── Requests/             one FormRequest per model (validation + ownership of category_id)
├── Models/                   Eloquent models; Concerns/BelongsToUser adds the owner scope
├── Policies/OwnedModelPolicy.php
├── Services/                 BudgetService, HabitStreakService, HouseholdRequestService,
│                             SubscriptionService, GlobalSearchService, DashboardService
└── Support/                  Money, ApiResources (API registry)
```

**Single user, strict ownership.** Registration works exactly once: the first account. Every table has a `user_id`, `BelongsToUser` fills it on create, `ownedBy()` scopes every query, and one shared `OwnedModelPolicy` answers `view` / `update` / `delete` for all twelve models. A user can never read or touch another user's row — the tests assert it for every module.

**Business rules live in services, not controllers.** Converting a household request to an expense is one transaction; a request with no estimated amount, or one already converted, is rejected with a validation error. Budget lookup is per month and idempotent. Habit streaks are computed from the log table, not stored.

**Validation lives in FormRequests.** They also enforce that a `category_id` belongs to the signed-in user, so a crafted form post cannot attach a foreign category.

**The API is described once.** `App\Support\ApiResources` maps eleven resource names to a model, a FormRequest, eager loads and an order clause; `Api\ResourceController` serves list / show / store / update / destroy from that map. Adding a module to the API is one entry, and the web app and a future mobile app cannot drift apart.

## API

Token auth with Sanctum. `POST /api/login` returns a bearer token; send it as `Authorization: Bearer <token>`.

| Method | Endpoint | Notes |
| --- | --- | --- |
| POST | `/api/login` | `email`, `password`, optional `device_name` → `{ token, user }` |
| GET | `/api/me` | Current user |
| POST | `/api/logout` | Revokes the current token |
| GET | `/api/{resource}` | Paginated (`per_page`, max 100) |
| POST | `/api/{resource}` | Create (same validation as the web app) |
| GET | `/api/{resource}/{id}` | Show |
| PUT/PATCH | `/api/{resource}/{id}` | Update |
| DELETE | `/api/{resource}/{id}` | Delete |

`{resource}` is one of: `categories`, `expenses`, `budgets`, `notes`, `reminders`, `books`, `ideas`, `applications`, `habits`, `subscriptions`, `household`.

Budgets take a `YYYY-MM` month and store the first day of that month:

```bash
curl -X POST http://localhost:8000/api/login \
  -H 'Content-Type: application/json' \
  -d '{"email":"demo@daftar.test","password":"password","device_name":"cli"}'

curl -X POST http://localhost:8000/api/expenses \
  -H "Authorization: Bearer $TOKEN" -H 'Content-Type: application/json' \
  -d '{"title":"سوبر ماركت","amount":320.5,"spent_at":"2026-01-10"}'
```

## Tests

```bash
php artisan test          # 98 tests, 300 assertions
vendor/bin/pint --test    # code style
```

The suite covers authentication (including the one-time registration rule), CRUD for every module, validation, cross-user access denial on every module, the household-to-expense conversion and its failure modes, budget maths, habit streaks, search scoping, the PWA manifest and service worker, and the API (token issuing, revocation, validation, pagination, cross-user 404s).

CI runs on GitHub Actions: PHP 8.4, SQLite, asset build, test suite, Pint.

## What is not here yet

- **Reminders do not push anywhere.** They are stored and highlighted in the app; there is no email, SMS or web-push delivery, and no scheduled job. A `Schedule` entry plus a notifier would be the next step.
- **No multi-user accounts, sharing or teams.** The app is deliberately single-owner.
- **No native mobile app.** The API is ready for one; the client is not written.
- **Attachments and recurring expenses** are not implemented.

## License

MIT. See [LICENSE](LICENSE).

النسخة العربية من هذا الملف: [README.ar.md](README.ar.md).
