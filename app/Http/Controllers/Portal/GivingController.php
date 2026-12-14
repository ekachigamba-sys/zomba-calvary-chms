<?php

namespace App\Http\Controllers\Portal;

use App\Models\Donation;
use App\Services\PaymentGateway;
use Illuminate\Http\Request;

class GivingController extends PortalController
{
    public function index()
    {
        $member = $this->member();

        $donations = $member->donations()
            ->with('fund')
            ->where('status', 'completed')
            ->orderByDesc('donated_at')
            ->paginate(15);

        $yearTotals = $member->donations()
            ->where('status', 'completed')
            ->selectRaw('YEAR(donated_at) as year, SUM(amount) as total, COUNT(*) as gifts')
            ->groupBy('year')
            ->orderByDesc('year')
            ->get();

        return view('portal.giving', [
            'member' => $member,
            'donations' => $donations,
            'yearTotals' => $yearTotals,
            'funds' => \App\Models\Fund::where('is_active', true)->get(),
        ]);
    }

    public function store(Request $request, PaymentGateway $gateway)
    {
        $member = $this->member();

        $data = $request->validate([
            'fund_id' => ['required', 'exists:funds,id'],
            'amount' => ['required', 'numeric', 'min:100'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $payment = $gateway->charge((float) $data['amount'], 'Online giving');

        if (! $payment['success']) {
            return back()->withErrors(['amount' => $payment['message']]);
        }

        Donation::create([
            'member_id' => $member->id,
            'household_id' => $member->household_id,
            'fund_id' => $data['fund_id'],
            'amount' => $data['amount'],
            'method' => 'online',
            'reference' => $payment['reference'],
            'donated_at' => today(),
            'status' => 'completed',
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('portal.giving')->with('success', $payment['message'].' Thank you for your generosity!');
    }
}
