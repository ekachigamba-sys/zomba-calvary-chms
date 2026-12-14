<?php

namespace App\Services;

use App\Models\Campaign;
use App\Models\Member;
use App\Models\MessageLog;
use Illuminate\Support\Facades\Mail;

class CampaignSender
{
    public function __construct(protected SmsGateway $sms)
    {
    }

    /**
     * Deliver a campaign to its target list (or all active members).
     */
    public function send(Campaign $campaign): int
    {
        $campaign->update(['status' => 'sending']);

        $recipients = $campaign->communication_list_id
            ? $campaign->list->members
            : Member::active()->get();

        $sent = 0;

        foreach ($recipients as $member) {
            if ($campaign->channel === 'email') {
                $log = $this->sendEmail($campaign, $member);
            } else {
                $log = $this->sms->send($member, $campaign->body, $campaign->id);
            }

            if ($log->status === 'sent') {
                $sent++;
            }
        }

        $campaign->update([
            'status' => 'sent',
            'sent_at' => now(),
            'recipients_count' => $sent,
        ]);

        return $sent;
    }

    protected function sendEmail(Campaign $campaign, Member $member): MessageLog
    {
        $log = MessageLog::create([
            'campaign_id' => $campaign->id,
            'member_id' => $member->id,
            'channel' => 'email',
            'recipient' => $member->email ?: 'no-email',
            'subject' => $campaign->subject,
            'body' => $campaign->body,
            'status' => 'queued',
        ]);

        if (! $member->email) {
            $log->update(['status' => 'failed', 'error' => 'Member has no email address on file.']);

            return $log;
        }

        try {
            Mail::raw($campaign->body, function ($message) use ($campaign, $member) {
                $message->to($member->email, $member->full_name)
                    ->subject($campaign->subject ?: $campaign->name);
            });

            $log->update(['status' => 'sent', 'sent_at' => now()]);
        } catch (\Throwable $e) {
            report($e);
            $log->update(['status' => 'failed', 'error' => $e->getMessage()]);
        }

        return $log;
    }
}
