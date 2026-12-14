<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Member;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'events' => Event::where('is_public', true)->upcoming()->limit(6)->get(),
            'memberCount' => Member::active()->count(),
        ]);
    }

    public function visit(Request $request)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
        ]);

        $member = Member::create([
            ...$data,
            'membership_status' => 'visitor',
            'is_first_time_visitor' => true,
            'city' => 'Zomba',
        ]);

        return redirect()->route('home', ['#plan-a-visit'])->with(
            'success',
            'Thank you! Our welcome team will be in touch soon. We look forward to meeting you.'
        );
    }

    public function calendar()
    {
        return view('calendar', [
            'events' => Event::where('is_public', true)->where('ends_at', '>=', now())->orderBy('starts_at')->get(),
        ]);
    }
}
