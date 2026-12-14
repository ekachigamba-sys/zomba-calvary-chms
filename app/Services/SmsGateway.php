<?php

namespace App\Services;

use App\Models\Member;
use App\Models\MessageLog;

/**
 * SMS delivery abstraction. In production plug in a provider such as
 * Africa's Talking, Twilio or a local Malawian aggregator inside send().
 */
class SmsGateway
{
    public function send(Member $member, string $body, ?int $campaignId = null): MessageLog
    {
        $recipient = $member->phone;

        $log = MessageLog::create([
            'campaign_id' => $campaignId,
            'member_id' => $member->id,
            'channel' => 'sms',
            'recipient' => $recipient ?: 'no-phone',
            'body' => $body,
            'status' => $recipient ? 'sent' : 'failed',
            'error' => $recipient ? null : 'Member has no phone number on file.',
            'sent_at' => $recipient ? now() : null,
        ]);

        return $log;
    }
}
