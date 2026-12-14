<?php

namespace App\Http\Controllers\Portal;

use App\Models\ShiftAssignment;
use Illuminate\Http\Request;

class ScheduleController extends PortalController
{
    public function index()
    {
        $member = $this->member();

        return view('portal.schedule', [
            'assignments' => $member->shiftAssignments()
                ->with('shift.ministry')
                ->whereHas('shift')
                ->get()
                ->sortByDesc(fn ($a) => $a->shift->starts_at),
        ]);
    }

    public function respond(Request $request, ShiftAssignment $assignment)
    {
        $member = $this->member();

        abort_unless($assignment->member_id === $member->id, 403);

        $data = $request->validate(['response' => ['required', 'in:accepted,declined']]);

        $assignment->update([
            'status' => $data['response'],
            'responded_at' => now(),
        ]);

        $message = $data['response'] === 'accepted'
            ? 'Thank you! Your shift is confirmed.'
            : 'Your shift has been declined. Your ministry leader has been notified.';

        return back()->with('success', $message);
    }
}
