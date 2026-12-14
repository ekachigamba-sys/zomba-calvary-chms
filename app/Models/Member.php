<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUSES = [
        'visitor' => 'Visitor',
        'attendee' => 'Attendee',
        'member' => 'Member',
        'inactive' => 'Inactive',
    ];

    protected $fillable = [
        'user_id', 'household_id', 'first_name', 'last_name', 'email', 'phone',
        'gender', 'date_of_birth', 'marital_status', 'membership_status',
        'joined_at', 'baptized_at', 'is_first_time_visitor', 'address', 'city',
        'occupation', 'emergency_contact_name', 'emergency_contact_phone',
        'photo', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'joined_at' => 'date',
            'baptized_at' => 'date',
            'is_first_time_visitor' => 'boolean',
        ];
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }

    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth?->age;
    }

    public function getInitialsAttribute(): string
    {
        return strtoupper(substr($this->first_name, 0, 1).substr($this->last_name, 0, 1));
    }

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function pledges(): HasMany
    {
        return $this->hasMany(Pledge::class);
    }

    public function children(): HasMany
    {
        return $this->hasMany(Child::class);
    }

    public function ministries(): BelongsToMany
    {
        return $this->belongsToMany(Ministry::class, 'ministry_member')->withPivot('role')->withTimestamps();
    }

    public function shiftAssignments(): HasMany
    {
        return $this->hasMany(ShiftAssignment::class);
    }

    public function eventRsvps(): HasMany
    {
        return $this->hasMany(EventRsvp::class);
    }

    public function communicationLists(): BelongsToMany
    {
        return $this->belongsToMany(CommunicationList::class)->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->whereIn('membership_status', ['attendee', 'member']);
    }

    public function scopeSearch($query, ?string $term)
    {
        if (! $term) {
            return $query;
        }

        return $query->where(function ($q) use ($term) {
            $q->where('first_name', 'like', "%{$term}%")
                ->orWhere('last_name', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")
                ->orWhere('phone', 'like', "%{$term}%");
        });
    }

    public function totalGiven(): float
    {
        return (float) $this->donations()->where('status', 'completed')->sum('amount');
    }
}
