# Laravel Librarian Demo

Minimal Laravel 13 + Livewire/Volt demo app to validate the local `cameronbird6/librarian` package.

## What this demo includes

- Local Composer path repository (symlink) to `/Users/cameron/Code/laravel-librarian`
- `Campaign` model using `Cameronbird6\Librarian\Concerns\HasKnowledgeBase`
- One Volt dashboard at `/dashboard` with tabs:
  - **Sessions**: ingest session text and queue compile
  - **Wiki**: grouped compiled notes + KB counters
  - **Ask**: retrieves context via `KB::forContext($question)->withRelated()->toString()`
- Queueable compile usage via `Cameronbird6\Librarian\Jobs\CompileKnowledgeBase`
- Nightly lint schedule via `Cameronbird6\Librarian\Jobs\LintKnowledgeBase`
- Seeded demo campaign + 3 overlapping TTRPG sessions

## Verification checklist

Run from the project root:

```bash
composer install
php artisan migrate:fresh --seed
php artisan kb:install
php artisan kb:compile
php artisan kb:status
```

Then open the app and validate behavior:

1. Visit `http://localhost/dashboard` (or your local Herd URL).
2. In **Sessions**, paste text and click **Ingest + Queue Compile**.
3. In **Wiki**, click **Refresh** and confirm counters and grouped notes update.
4. In **Ask**, enter a question and confirm context + answer panel populate.

## Optional queue worker for compile jobs

```bash
php artisan queue:work
```

