<?php

namespace App\Console\Commands;

use App\Models\Campaign;
use App\Services\CampaignSender;
use Illuminate\Console\Command;

class SendScheduledCampaigns extends Command
{
    protected $signature = 'chms:send-scheduled-campaigns';

    protected $description = 'Send email and SMS campaigns whose scheduled time has arrived';

    public function handle(CampaignSender $sender): int
    {
        $campaigns = Campaign::where('status', 'scheduled')
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<=', now())
            ->get();

        foreach ($campaigns as $campaign) {
            $sent = $sender->send($campaign);
            $this->info("Sent campaign #{$campaign->id} ({$campaign->name}) to {$sent} recipient(s).");
        }

        if ($campaigns->isEmpty()) {
            $this->info('No campaigns are due.');
        }

        return self::SUCCESS;
    }
}
