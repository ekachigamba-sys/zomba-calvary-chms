<?php

namespace App\Observers;

use App\Models\Member;
use App\Services\AutomationService;

class MemberObserver
{
    public function __construct(protected AutomationService $automation)
    {
    }

    public function created(Member $member): void
    {
        if ($member->is_first_time_visitor) {
            $this->automation->sendVisitorWelcome($member);
        }
    }

    public function updated(Member $member): void
    {
        if ($member->wasChanged('is_first_time_visitor') && $member->is_first_time_visitor) {
            $this->automation->sendVisitorWelcome($member);
        }
    }
}
