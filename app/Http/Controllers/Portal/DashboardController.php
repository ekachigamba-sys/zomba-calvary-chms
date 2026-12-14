<?php

namespace App\Http\Controllers\Portal;

use App\Models\Donation;
use App\Models\Event;
use App\Models\MessageLog;

class DashboardController extends PortalController
{
    public function index()
    {
        $member = auth()->user()->member;

        if (! $member) {
            return view('portal.no-profile', ['user' => auth()->user()]);
        }

        $givingYtd = $member->donations()
            ->where('status', 'completed')
            ->whereYear('donated_at', now()->year)
            ->sum('amount');

        return view('portal.dashboard', [
            'member' => $member,
            'givingYtd' => $givingYtd,
            'givingCount' => $member->donations()->where('status', 'completed')->whereYear('donated_at', now()->year)->count(),
            'upcomingShifts' => $member->shiftAssignments()
                ->where('status', '!=', 'declined')
                ->whereHas('shift', fn ($q) => $q->where('starts_at', '>=', now()))
                ->with('shift.ministry')
                ->get()
                ->sortBy(fn ($a) => $a->shift?->starts_at)
                ->take(4),
            'upcomingEvents' => Event::where('is_public', true)->upcoming()->limit(4)->get(),
            'children' => $member->children()->orderBy('first_name')->get(),
            'recentGiving' => $member->donations()->with('fund')->latest('donated_at')->limit(5)->get(),
            'lastMessage' => MessageLog::where('member_id', $member->id)->latest()->first(),
        ]);
    }
}
