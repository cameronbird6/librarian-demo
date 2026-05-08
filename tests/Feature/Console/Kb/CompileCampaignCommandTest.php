<?php

use App\Models\Campaign;
use Cameronbird6\Librarian\Agents\CompilerAgent;

test('kb compile campaign command fails for missing campaign', function () {
    $this->artisan('kb:compile-campaign 999999')
        ->expectsOutputToContain('Campaign 999999 not found.')
        ->assertExitCode(1);
});

test('kb compile campaign command compiles scoped raw files', function () {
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

    $before = $campaign->kb()->status();

    $this->artisan('kb:compile-campaign '.$campaign->getKey())
        ->assertExitCode(0);

    $after = $campaign->kb()->status();

    expect($after['note_count'])->toBeGreaterThan(0)
        ->and($after['raw_pending'])->toBeLessThan($before['raw_pending'])
        ->and($after['raw_processed'])->toBeGreaterThan($before['raw_processed']);
});
