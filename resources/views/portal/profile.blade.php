@extends('layouts.portal')

@section('title', 'My profile')

@section('content')
<div class="page-head">
    <div>
        <div class="crumbs"><a href="{{ route('portal.dashboard') }}">Dashboard</a> / Profile</div>
        <h1>My profile</h1>
        <p>Keep your contact details up to date so we can stay in touch.</p>
    </div>
    <span class="badge badge-gold">{{ \App\Models\Member::STATUSES[$member->membership_status] ?? ucfirst($member->membership_status) }}</span>
</div>

<div class="grid grid-2">
    <div class="card">
        <div class="card-head">Personal details</div>
        <div class="card-pad">
            <form method="POST" action="{{ route('portal.profile.update') }}">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="form-group">
                        <label>First name</label>
                        <input type="text" name="first_name" value="{{ old('first_name', $member->first_name) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Last name</label>
                        <input type="text" name="last_name" value="{{ old('last_name', $member->last_name) }}" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email', $member->email) }}">
                    </div>
                    <div class="form-group">
                        <label>Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', $member->phone) }}">
                    </div>
                    <div class="form-group">
                        <label>City / town</label>
                        <input type="text" name="city" value="{{ old('city', $member->city) }}">
                    </div>
                    <div class="form-group">
                        <label>Occupation</label>
                        <input type="text" name="occupation" value="{{ old('occupation', $member->occupation) }}">
                    </div>
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <input type="text" name="address" value="{{ old('address', $member->address) }}">
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Emergency contact name</label>
                        <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name', $member->emergency_contact_name) }}">
                    </div>
                    <div class="form-group">
                        <label>Emergency contact phone</label>
                        <input type="text" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $member->emergency_contact_phone) }}">
                    </div>
                </div>
                <div class="form-group">
                    <label>Notes for the church office</label>
                    <textarea name="notes" rows="3">{{ old('notes', $member->notes) }}</textarea>
                </div>
                <button class="btn" type="submit">Save changes</button>
            </form>
        </div>
    </div>

    <div class="stack">
        <div class="card mb-2">
            <div class="card-head">Account security</div>
            <div class="card-pad">
                <form method="POST" action="{{ route('portal.profile.password') }}">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label>Current password</label>
                        <input type="password" name="current_password" required autocomplete="current-password">
                    </div>
                    <div class="form-group">
                        <label>New password</label>
                        <input type="password" name="password" required autocomplete="new-password">
                        <span class="hint">At least 8 characters.</span>
                    </div>
                    <div class="form-group">
                        <label>Confirm new password</label>
                        <input type="password" name="password_confirmation" required autocomplete="new-password">
                    </div>
                    <button class="btn btn-gold" type="submit">Change password</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-head">Church records</div>
            <div class="card-pad">
                <ul class="list-clean">
                    <li><span class="muted small">Member since</span><strong>{{ $member->joined_at?->format('d M Y') ?? 'Not recorded' }}</strong></li>
                    <li><span class="muted small">Household</span><strong>{{ $member->household?->name ?? 'Not assigned' }}</strong></li>
                    <li><span class="muted small">Baptised</span><strong>{{ $member->baptized_at?->format('d M Y') ?? 'Not recorded' }}</strong></li>
                    <li><span class="muted small">Date of birth</span><strong>{{ $member->date_of_birth?->format('d M Y') ?? 'Not recorded' }}</strong></li>
                </ul>
                <p class="small muted mt-2 mb-0">To correct membership records, please contact the church office on {{ config('church.phone') }}.</p>
            </div>
        </div>
    </div>
</div>
@endsection
