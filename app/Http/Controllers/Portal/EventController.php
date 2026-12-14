<?php

namespace App\Http\Controllers\Portal;

use App\Models\Event;
use App\Models\EventRsvp;
use App\Services\PaymentGateway;
use Illuminate\Http\Request;

class EventController extends PortalController
{
    public function index()
    {
        $member = $this->member();

        return view('portal.events', [
            'events' => Event::where('is_public', true)->where('ends_at', '>=', now())->orderBy('starts_at')->get(),
            'rsvps' => $member->eventRsvps()->with('event')->get()->keyBy('event_id'),
        ]);
    }

    public function rsvp(Request $request, Event $event, PaymentGateway $gateway)
    {
        $member = $this->member();

        abort_unless($event->is_public && $event->requires_rsvp, 404);

        $data = $request->validate(['guests' => ['nullable', 'integer', 'min:0', 'max:10']]);
        $guests = (int) ($data['guests'] ?? 0);

        if ($event->capacity) {
            $taken = $event->rsvps()->where('status', '!=', 'cancelled')->sum('guests') + $event->rsvps()->where('status', '!=', 'cancelled')->count();
            if ($taken + $guests + 1 > $event->capacity) {
                return back()->withErrors(['guests' => 'Sorry, this event has reached its capacity.']);
            }
        }

        $reference = null;

        if ((float) $event->fee > 0) {
            $payment = $gateway->charge((float) $event->fee * (1 + $guests), "Event: {$event->title}");
            if (! $payment['success']) {
                return back()->withErrors(['guests' => $payment['message']]);
            }
            $reference = $payment['reference'];
        }

        EventRsvp::updateOrCreate(
            ['event_id' => $event->id, 'member_id' => $member->id],
            [
                'guests' => $guests,
                'status' => 'confirmed',
                'amount_paid' => (float) $event->fee * (1 + $guests),
                'payment_reference' => $reference,
            ]
        );

        return back()->with('success', "You're registered for {$event->title}!");
    }

    public function cancel(Request $request, Event $event)
    {
        $member = $this->member();

        $rsvp = $event->rsvps()->where('member_id', $member->id)->first();

        if ($rsvp) {
            $rsvp->update(['status' => 'cancelled']);
        }

        return back()->with('success', 'Your RSVP has been cancelled.');
    }
}
