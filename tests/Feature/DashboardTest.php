<?php

test('root redirects to dashboard', function () {
    $this->get('/')->assertRedirect('/dashboard');
});

test('dashboard is accessible without auth', function () {
    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Librarian Demo Dashboard')
        ->assertSee('Sessions')
        ->assertSee('Wiki')
        ->assertSee('Ask');
});
