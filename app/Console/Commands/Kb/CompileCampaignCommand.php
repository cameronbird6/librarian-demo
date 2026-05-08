<?php

namespace App\Console\Commands\Kb;

use App\Models\Campaign;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('kb:compile-campaign {campaign : Campaign ID}')]
#[Description('Compile the Librarian knowledge base for a single campaign scope.')]
class CompileCampaignCommand extends Command
{
    public function handle(): int
    {
        $campaignId = (int) $this->argument('campaign');

        $campaign = Campaign::query()->find($campaignId);

        if ($campaign === null) {
            $this->error("Campaign {$campaignId} not found.");

            return self::FAILURE;
        }

        $result = $campaign->kb()->compile();

        $this->line(sprintf(
            'Compiled %d raw file(s): %d created, %d updated, %d skipped.',
            count($result->processed) + count($result->skipped),
            count($result->created),
            count($result->updated),
            count($result->skipped),
        ));

        if ($result->promptTokens > 0 || $result->completionTokens > 0) {
            $this->line(sprintf(
                'Tokens: %d in / %d out',
                $result->promptTokens,
                $result->completionTokens,
            ));
        }

        return self::SUCCESS;
    }
}
