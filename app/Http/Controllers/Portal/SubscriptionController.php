<?php

namespace App\Http\Controllers\Portal;

use App\Models\CommunicationList;
use Illuminate\Http\Request;

class SubscriptionController extends PortalController
{
    public function index()
    {
        $member = $this->member();

        return view('portal.lists', [
            'lists' => CommunicationList::where('is_public', true)->orderBy('name')->get(),
            'subscribed' => $member->communicationLists()->pluck('communication_lists.id')->all(),
        ]);
    }

    public function update(Request $request)
    {
        $member = $this->member();

        $data = $request->validate([
            'lists' => ['nullable', 'array'],
            'lists.*' => ['integer', 'exists:communication_lists,id'],
        ]);

        $publicIds = CommunicationList::where('is_public', true)->pluck('id');
        $privateIds = $member->communicationLists()->where('is_public', false)->pluck('communication_lists.id');
        $selected = collect($data['lists'] ?? [])->intersect($publicIds);

        $member->communicationLists()->sync($privateIds->merge($selected)->unique()->all());

        return back()->with('success', 'Your communication preferences have been saved.');
    }
}
