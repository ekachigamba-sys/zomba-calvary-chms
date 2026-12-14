<?php

namespace App\Http\Controllers;

use App\Models\CheckIn;
use App\Models\Child;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KioskController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));

        $children = Child::query()
            ->with(['parent', 'checkIns' => fn ($q) => $q->whereDate('service_date', today())])
            ->where('is_active', true)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhereHas('parent', fn ($p) => $p->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%"));
                });
            })
            ->orderBy('last_name')
            ->limit(40)
            ->get();

        $roster = CheckIn::with(['child.parent'])
            ->whereDate('service_date', today())
            ->orderBy('checked_in_at')
            ->get();

        return view('kiosk.index', compact('children', 'roster', 'search'));
    }

    public function checkIn(Request $request, Child $child)
    {
        abort_unless($child->is_active, 404);

        $existing = CheckIn::where('child_id', $child->id)->whereDate('service_date', today())->first();

        if ($existing) {
            return redirect()->route('kiosk.badge', $existing)->with('info', 'This child is already checked in today.');
        }

        $checkIn = CheckIn::create([
            'child_id' => $child->id,
            'service_date' => today(),
            'checked_in_at' => now(),
            'checked_in_by' => $request->user()->id,
            'security_code' => $this->securityCode(),
        ]);

        return redirect()->route('kiosk.badge', $checkIn);
    }

    public function checkOut(Request $request, CheckIn $checkIn)
    {
        if (! $checkIn->checked_out_at) {
            $checkIn->update([
                'checked_out_at' => now(),
                'checked_out_by' => $request->user()->id,
            ]);
        }

        return redirect()->route('kiosk.index')->with('success', "{$checkIn->child->full_name} checked out safely.");
    }

    public function badge(Request $request, CheckIn $checkIn)
    {
        $checkIn->load('child.parent');

        $checkIn->update(['badge_printed' => true]);

        return view('kiosk.badge', compact('checkIn'));
    }

    protected function securityCode(): string
    {
        do {
            $code = strtoupper(Str::random(6));
        } while (CheckIn::whereDate('service_date', today())->where('security_code', $code)->exists());

        return $code;
    }
}
