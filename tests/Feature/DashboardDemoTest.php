<?php

use App\Models\Campaign;
use Cbirddev\Librarian\Jobs\CompileKnowledgeBase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('sessions tab ingests content and queues compile', function () {
    $campaign = Campaign::factory()->create();

    Queue::fake();

    Livewire::test('pages::dashboard')
        ->set('sessionSource', 'session-test')
        ->set('sessionText', str_repeat('Emberwatch and Lady Mirel tracked the Ashen Banner near Gloamfen. ', 4))
        ->call('ingestSession')
        ->assertSet('activeTab', 'wiki')
        ->assertSet('notice', 'Session ingested. Compile job queued.');

    Queue::assertPushed(CompileKnowledgeBase::class, function (CompileKnowledgeBase $job) use ($campaign): bool {
        return $job->scopedTo === $campaign->knowledgeBaseScope();
    });
});

test('ask tab returns context text', function () {
    Campaign::factory()->create();

    Livewire::test('pages::dashboard')
        ->set('question', 'What does Lady Mirel know about Emberwatch?')
        ->call('askQuestion')
        ->assertSet('context', fn (string $context): bool => str_contains($context, 'Knowledge-base context for'))
        ->assertSet('answer', fn (string $answer): bool => $answer !== '');
});
