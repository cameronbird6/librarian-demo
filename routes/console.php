<?php

use Cameronbird6\Librarian\Jobs\LintKnowledgeBase;
use Illuminate\Support\Facades\Schedule;

Schedule::job(new LintKnowledgeBase)->dailyAt('02:00')->name('kb:lint-nightly');

// Example scoped schedule if you want campaign-specific runs:
// Schedule::job(new CompileKnowledgeBase('campaigns/1'))->hourly();
