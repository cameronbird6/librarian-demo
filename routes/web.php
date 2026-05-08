<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::livewire('dashboard', 'pages::dashboard')->name('dashboard');

require __DIR__.'/settings.php';
