@extends('layouts.portal')

@section('title', 'My children')

@section('content')
<div class="page-head">
    <div>
        <div class="crumbs"><a href="{{ route('portal.dashboard') }}">Dashboard</a> / Children</div>
        <h1>My children</h1>
        <p>Keep allergy and medical details current for safe children's ministry check-in.</p>
    </div>
    <a class="btn btn-gold btn-sm" href="{{ route('portal.children.create') }}">Add a child</a>
</div>

<div class="grid grid-3">
    @forelse ($children as $child)
        <div class="card">
            <div class="card-head">
                <span>{{ $child->full_name }}</span>
                <span class="badge {{ $child->is_active ? 'badge-green' : 'badge-gray' }}">{{ $child->is_active ? 'Active' : 'Inactive' }}</span>
            </div>
            <div class="card-pad">
                <ul class="list-clean">
                    <li><span class="muted small">Age</span><strong>{{ $child->age }} years</strong></li>
                    <li><span class="muted small">Class</span><strong>{{ $child->class_group ?? 'Not assigned' }}</strong></li>
                    <li><span class="muted small">Date of birth</span><strong>{{ $child->date_of_birth->format('d M Y') }}</strong></li>
                </ul>
                @if ($child->has_allergies)
                    <div class="alert alert-error mt-2 mb-2"><strong>Allergy alert:</strong> {{ $child->allergies }}</div>
                @endif
                @if ($child->medical_notes)
                    <p class="small muted mb-1"><strong>Medical:</strong> {{ $child->medical_notes }}</p>
                @endif
                @if ($child->special_needs)
                    <p class="small muted mb-2"><strong>Special needs:</strong> {{ $child->special_needs }}</p>
                @endif
                <div class="flex gap-1 mt-2">
                    <a class="btn btn-sm btn-outline" href="{{ route('portal.children.edit', $child) }}">Edit</a>
                    <form method="POST" action="{{ route('portal.children.destroy', $child) }}" onsubmit="return confirm('Remove {{ $child->full_name }} from your family profile?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-ghost" type="submit">Remove</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="card card-pad" style="grid-column:1/-1">
            <div class="empty">
                <strong>No children added yet</strong>
                Add your children so our children's ministry team can check them in securely and keep allergy information on hand.
                <div class="mt-2"><a class="btn btn-gold" href="{{ route('portal.children.create') }}">Add your first child</a></div>
            </div>
        </div>
    @endforelse
</div>
@endsection
