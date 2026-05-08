<?php

use App\Models\Campaign;
use Cameronbird6\Librarian\Agents\CompilerAgent;
use Cameronbird6\Librarian\Jobs\CompileKnowledgeBase;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;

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

test('wiki tab state is Livewire-safe after refresh', function () {
    $campaign = Campaign::factory()->create();

    $campaign->kb()->ingest(
        str_repeat('Lady Mirel met the party at Emberwatch and discussed Blackglass Hollow. ', 3),
        'session-test',
    );

    CompilerAgent::fake([
        [
            'operations' => [
                [
                    'slug' => 'lady-mirel',
                    'action' => 'create',
                    'title' => 'Lady Mirel',
                    'tags' => ['npc'],
                    'body_markdown' => 'Lady Mirel is a scholar connected to [[blackglass-hollow]].',
                    'reasoning' => 'The session text introduces her as a recurring NPC.',
                ],
            ],
        ],
    ]);

    $campaign->kb()->compile();

    Livewire::test('pages::dashboard')
        ->call('refreshWiki')
        ->assertSet('wikiByTag.npc.0.slug', 'lady-mirel')
        ->assertSet('wikiByTag.npc.0.title', 'Lady Mirel')
        ->assertSet('wikiByTag.npc.0.created_at', fn (?string $createdAt): bool => $createdAt === null || str_contains($createdAt, 'T'));
});
