# Enquiry Management Tool

A lightweight internal tool for managing client enquiries. Built with Laravel 13, SQLite, and Tailwind CSS.

## Requirements

- PHP 8.3+
- Composer
- Node.js 18+
- The `pdo_sqlite` PHP extension (bundled with most PHP installs)

## Setup

```bash
# 1. Install PHP dependencies
composer install

# 2. Install JS dependencies and build assets
npm install && npm run build

# 3. Copy environment file and generate an application key
cp .env.example .env
php artisan key:generate

# 4. Run database migrations (creates database/database.sqlite automatically)
php artisan migrate

# 5. Start the development server
php artisan serve
```

The app will be available at http://localhost:8000.

| URL | Description |
|---|---|
| `/` | Public enquiry submission form |
| `/admin/enquiries` | Admin list with search and filters |
| `/admin/enquiries/{id}` | Full enquiry detail + status management |

## Running with Docker

```bash
docker compose up --build
```

The app will be available at http://localhost:8000. The SQLite database is persisted in a named Docker volume so data survives container restarts.

## Running tests

```bash
php artisan test
```

Tests use an in-memory SQLite database and do not touch your development data.

---

## Notes

### What I would do differently with more time

**Pagination on the admin list.** The current implementation loads all enquiries in one query. For a real deployment with hundreds or thousands of records this would become slow — swapping `->get()` for `->paginate(25)` and adding `{{ $enquiries->withQueryString()->links() }}` to the view would fix it in a few minutes.

**Email notification on submission.** A queued `Mailable` sent to an internal address whenever a new enquiry arrives would remove the need to check the admin panel manually.

**Optimistic reference generation.** The current approach (`Str::random(8)`) has a vanishingly small but non-zero chance of collision. A UUID or a short hash derived from the auto-increment ID (generated after the first insert attempt) would be collision-proof.

**Client-side validation.** `novalidate` is set on the form intentionally — it prevents the browser's inconsistently styled native popups and lets our custom error UI be the single source of truth. The tradeoff is that every validation failure requires a server round-trip. Adding lightweight JS (or a small Alpine.js component) to validate required fields on blur would make the form feel more responsive without duplicating the server rules.

**Audit trail.** The status field records the current state but not the history. A `enquiry_status_changes` table (or Laravel's `spatie/laravel-activitylog` package) would let the admin team see who changed what and when.

### Trade-offs made

- **SQLite over MySQL/Postgres.** Zero-configuration for local development and perfectly capable for an internal tool with low write volume. Swapping databases later is a single `.env` change — the Eloquent ORM abstracts the driver completely.
- **No JavaScript framework.** All interactivity is server-rendered Blade. The filter form is a plain GET form, so filter state is bookmarkable and shareable via URL. This fits the brief ("internal trusted tool") and removes a build-time dependency.
- **Status as a plain string, not an enum.** Keeps schema migrations cheap when new statuses need adding. The allowed values are enforced at the application layer via `Rule::in()` in both the Form Request and the model's `STATUSES` constant.

### Accessibility notes (WCAG 2.1 AA)

| Practice | Where |
|---|---|
| All inputs have a `<label>` with a matching `for` attribute | `enquiries/create.blade.php` |
| `aria-required="true"` on required fields (redundant with `required`, but assistive-technology friendly) | form inputs |
| `aria-invalid="true/false"` set dynamically after submission | form inputs |
| `aria-describedby` only added when an error element actually exists — avoids dangling IDREF | form inputs |
| Per-field error messages have `role="alert"` so screen readers announce them after the page re-renders | `@error` blocks |
| Summary error banner at top of form has `role="alert" aria-live="assertive"` | `create.blade.php` |
| Decorative asterisks are `aria-hidden="true"`; a plain-text explanation is provided below the form | `create.blade.php` |
| Admin table "View" links include `aria-label` with the enquirer's name to disambiguate repeated link text | `index.blade.php` |
| Filter inputs in admin use `<label>` with `sr-only` class — visible to screen readers, hidden visually | `index.blade.php` |
| Date column uses a `<time>` element with a machine-readable `datetime` attribute | `index.blade.php` |
| Admin status fieldset uses `<fieldset>` + `<legend>` so the group label is associated with the radio buttons | `show.blade.php` |
| Colour is never the sole indicator of status — badge text is always present alongside colour | `_status_badge.blade.php` |
| Focus rings are visible on all interactive elements (`focus:ring-2`) | Tailwind utility classes |
