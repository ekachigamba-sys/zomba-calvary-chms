<?php

namespace App\Http\Controllers\Portal;

use App\Models\Child;
use Illuminate\Http\Request;

class ChildController extends PortalController
{
    public function index()
    {
        return view('portal.children.index', [
            'children' => $this->member()->children()->orderBy('first_name')->get(),
        ]);
    }

    public function create()
    {
        return view('portal.children.form', ['child' => new Child()]);
    }

    public function store(Request $request)
    {
        $member = $this->member();
        $child = $member->children()->create($this->validated($request));

        return redirect()->route('portal.children')->with('success', "{$child->full_name} has been added.");
    }

    public function edit(Child $child)
    {
        $this->authorizeChild($child);

        return view('portal.children.form', ['child' => $child]);
    }

    public function update(Request $request, Child $child)
    {
        $this->authorizeChild($child);
        $child->update($this->validated($request));

        return redirect()->route('portal.children')->with('success', "{$child->full_name}'s details have been updated.");
    }

    public function destroy(Child $child)
    {
        $this->authorizeChild($child);
        $child->delete();

        return redirect()->route('portal.children')->with('success', 'Child profile removed.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'date_of_birth' => ['required', 'date', 'before_or_equal:today'],
            'gender' => ['nullable', 'in:male,female'],
            'class_group' => ['nullable', 'string', 'max:100'],
            'allergies' => ['nullable', 'string', 'max:1000'],
            'medical_notes' => ['nullable', 'string', 'max:2000'],
            'special_needs' => ['nullable', 'string', 'max:2000'],
            'photo_consent' => ['nullable', 'boolean'],
        ]) + ['photo_consent' => $request->boolean('photo_consent'), 'is_active' => true];
    }

    protected function authorizeChild(Child $child): void
    {
        abort_unless($child->member_id === $this->member()->id, 403);
    }
}
