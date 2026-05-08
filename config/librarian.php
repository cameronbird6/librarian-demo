<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Knowledge-base storage path
    |--------------------------------------------------------------------------
    |
    | The directory under which raw/, notes/, and .meta/ subfolders live.
    | This MUST be a local filesystem path. Files on disk are the source of
    | truth — the SQLite index is only a derived cache and can be rebuilt at
    | any time with the kb:reindex command.
    |
    */

    'path' => env('LIBRARIAN_PATH', storage_path('app/kb')),

    /*
    |--------------------------------------------------------------------------
    | LLM provider / model
    |--------------------------------------------------------------------------
    |
    | Pass-through to laravel/ai. Leave null to use the application-wide
    | defaults from config/ai.php; override here per-package if you want
    | the librarian to use a specific model regardless of the rest of the app.
    |
    */

    'provider' => env('LIBRARIAN_PROVIDER'),

    'model' => env('LIBRARIAN_MODEL'),

    /*
    |--------------------------------------------------------------------------
    | Compile pass
    |--------------------------------------------------------------------------
    */

    'compile' => [
        // Bail with a clear error when a single run would consume more input
        // tokens than this. Defaults to 100k.
        'token_budget' => (int) env('LIBRARIAN_COMPILE_TOKEN_BUDGET', 100_000),

        // How many raw/ files to send through the compiler per run, at most.
        'batch_size' => (int) env('LIBRARIAN_COMPILE_BATCH_SIZE', 25),
    ],

    /*
    |--------------------------------------------------------------------------
    | Lint pass — EXPERIMENTAL
    |--------------------------------------------------------------------------
    |
    | The lint pass is opt-in. It uses the LLM to find missing backlinks,
    | contradictions, and stale notes. Low-risk fixes can be applied
    | automatically; everything else gets written to lint-proposals.md for
    | human review.
    |
    */

    'lint' => [
        'enabled' => (bool) env('LIBRARIAN_LINT_ENABLED', false),

        // How many notes to sample per run.
        'sample_size' => (int) env('LIBRARIAN_LINT_SAMPLE_SIZE', 20),

        // Bail with a clear error when a single run would consume more input
        // tokens than this. Defaults to 100k.
        'token_budget' => (int) env('LIBRARIAN_LINT_TOKEN_BUDGET', 100_000),

        // 'auto' applies low-risk fixes immediately; 'review' writes
        // everything to lint-proposals.md for human review.
        'mode' => env('LIBRARIAN_LINT_MODE', 'review'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Search defaults
    |--------------------------------------------------------------------------
    */

    'search' => [
        'default_limit' => 25,
    ],

    /*
    |--------------------------------------------------------------------------
    | Context-builder defaults (KB::forContext()->...)
    |--------------------------------------------------------------------------
    */

    'context' => [
        'default_max_tokens' => 4_000,

        // Rough chars-per-token estimate used to gate the context budget.
        // Conservative — real tokenisers run a bit shorter.
        'chars_per_token' => 4,
    ],

];
