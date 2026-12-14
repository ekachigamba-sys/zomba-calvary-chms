<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class StatementController extends Controller
{
    public function download(Request $request, Member $member, int $year)
    {
        $this->authorizeViewing($request, $member);

        return $this->pdf($member, $year)->download("giving-statement-{$member->id}-{$year}.pdf");
    }

    public function email(Request $request, Member $member, int $year)
    {
        abort_unless($request->user()?->canAccessAdminPanel(), 403);

        if (! $member->email) {
            return back()->with('error', 'That member has no email address on file.');
        }

        $pdf = $this->pdf($member, $year);

        Mail::raw(
            "Dear {$member->first_name},\n\nPlease find attached your {$year} giving statement from "
            .config('church.name').".\n\nThank you for your faithful generosity.\n\n".config('church.name'),
            function ($message) use ($member, $pdf, $year) {
                $message->to($member->email, $member->full_name)
                    ->subject("{$year} Giving Statement — ".config('church.name'))
                    ->attachData($pdf->output(), "giving-statement-{$year}.pdf", ['mime' => 'application/pdf']);
            }
        );

        return back()->with('success', "{$year} statement emailed to {$member->email}.");
    }

    public function emailAll(Request $request, int $year)
    {
        abort_unless($request->user()?->canAccessAdminPanel(), 403);

        $members = Member::whereHas('donations', fn ($q) => $q->where('status', 'completed')->whereYear('donated_at', $year))
            ->whereNotNull('email')
            ->get();

        $sent = 0;

        foreach ($members as $member) {
            try {
                $pdf = $this->pdf($member, $year);
                Mail::raw(
                    "Dear {$member->first_name},\n\nPlease find attached your {$year} giving statement from ".config('church.name').".\n\nThank you for your faithful generosity.",
                    function ($message) use ($member, $pdf, $year) {
                        $message->to($member->email, $member->full_name)
                            ->subject("{$year} Giving Statement — ".config('church.name'))
                            ->attachData($pdf->output(), "giving-statement-{$year}.pdf", ['mime' => 'application/pdf']);
                    }
                );
                $sent++;
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return back()->with('success', "{$sent} of {$members->count()} giving statements emailed for {$year}.");
    }

    public function portalDownload(Request $request, int $year)
    {
        $member = $request->user()->member;

        abort_unless($member, 404, 'No member profile is linked to your account.');

        return $this->pdf($member, $year)->download("giving-statement-{$year}.pdf");
    }

    protected function authorizeViewing(Request $request, Member $member): void
    {
        $user = $request->user();

        abort_unless(
            $user?->canAccessAdminPanel() || $member->user_id === $user?->id,
            403
        );
    }

    protected function pdf(Member $member, int $year)
    {
        $donations = $member->donations()
            ->where('status', 'completed')
            ->whereYear('donated_at', $year)
            ->with('fund')
            ->orderBy('donated_at')
            ->get();

        return Pdf::loadView('statements.pdf', [
            'church' => config('church'),
            'member' => $member,
            'donations' => $donations,
            'year' => $year,
            'total' => $donations->sum('amount'),
            'generatedAt' => now(),
        ])->setPaper('a4');
    }
}
