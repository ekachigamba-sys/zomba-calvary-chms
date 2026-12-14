@extends('layouts.portal')

@section('title', $child->exists ? 'Edit child' : 'Add a child')

@section('content')
<div class="page-head">
    <div>
        <div class="crumbs"><a href="{{ route('portal.dashboard') }}">Dashboard</a> / <a href="{{ route('portal.children') }}">Children</a> / {{ $child->exists ? 'Edit' : 'Add' }}</div>
        <h1>{{ $child->exists ? 'Edit '.$child->full_name : 'Add a child' }}</h1>
        <p>Accurate details help our team care for your child safely.</p>
    </div>
</div>

<div class="card" style="max-width:760px">
    <div class="card-head">{{ $child->exists ? 'Child details' : 'New child profile' }}</div>
    <div class="card-pad">
        <form method="POST" action="{{ $child->exists ? route('portal.children.update', $child) : route('portal.children.store') }}">
            @csrf
            @if ($child->exists)
                @method('PUT')
            @endif

            <div class="form-grid">
                <div class="form-group">
                    <label>First name</label>
                    <input type="text" name="first_name" value="{{ old('first_name', $child->first_name) }}" required>
                </div>
                <div class="form-group">
                    <label>Last name</label>
                    <input type="text" name="last_name" value="{{ old('last_name', $child->last_name) }}" required>
                </div>
                <div class="form-group">
                    <label>Date of birth</label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $child->date_of_birth?->toDateString()) }}" max="{{ today()->toDateString() }}" required>
                </div>
                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender">
                        <option value="">Prefer not to say</option>
                        <option value="male" @selected(old('gender', $child->gender) === 'male')>Male</option>
                        <option value="female" @selected(old('gender', $child->gender) === 'female')>Female</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Class group</label>
                    <input type="text" name="class_group" value="{{ old('class_group', $child->class_group) }}" placeholder="e.g. Beginners, Primary, Teens">
                </div>
            </div>

            <div class="form-group">
                <label>Allergies</label>
                <textarea name="allergies" rows="2" placeholder="List any food or medication allergies">{{ old('allergies', $child->allergies) }}</textarea>
                <span class="hint">Shown in red on the check-in roster and badge.</span>
            </div>
            <div class="form-group">
                <label>Medical notes</label>
                <textarea name="medical_notes" rows="2">{{ old('medical_notes', $child->medical_notes) }}</textarea>
            </div>
            <div class="form-group">
                <label>Special needs</label>
                <textarea name="special_needs" rows="2">{{ old('special_needs', $child->special_needs) }}</textarea>
            </div>
            <label class="check-row" style="border-bottom:none">
                <input type="checkbox" name="photo_consent" value="1" @checked(old('photo_consent', $child->photo_consent))>
                <span>
                    <strong>Photo consent</strong>
                    <span>I give permission for my child's photo to be used in church communications.</span>
                </span>
            </label>

            <div class="flex gap-1 mt-2">
                <button class="btn btn-gold" type="submit">{{ $child->exists ? 'Save changes' : 'Add child' }}</button>
                <a class="btn btn-ghost" href="{{ route('portal.children') }}">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
