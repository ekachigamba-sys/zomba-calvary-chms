<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Member;

abstract class PortalController extends Controller
{
    protected function member(): Member
    {
        $member = auth()->user()->member;

        abort_unless($member, 403, 'Your account is not linked to a member profile. Please contact the church office.');

        return $member;
    }
}
