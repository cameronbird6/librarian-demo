<?php

use Cbirddev\Librarian\Jobs\LintKnowledgeBase;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::job(new LintKnowledgeBase)->dailyAt('02:00')->name('kb:lint-nightly');

// Example scoped schedule if you want campaign-specific runs:
// Schedule::job(new CompileKnowledgeBase('campaigns/1'))->hourly();

