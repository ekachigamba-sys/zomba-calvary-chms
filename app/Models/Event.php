<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    public const CATEGORIES = [
        'service' => 'Church Service',
        'special' => 'Special Event',
        'small_group' => 'Small Group',
        'training' => 'Training',
        'outreach' => 'Outreach',
        'youth' => 'Youth',
        'other' => 'Other',
    ];

    protected $fillable = [
        'title', 'slug', 'description', 'category', 'starts_at', 'ends_at',
        'location', 'room_id', 'is_public', 'requires_rsvp', 'fee',
        'capacity', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_public' => 'boolean',
            'requires_rsvp' => 'boolean',
            'fee' => 'decimal:2',
        ];
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function rsvps(): HasMany
    {
        return $this->hasMany(EventRsvp::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(RoomBooking::class);
    }

    public function getRsvpCountAttribute(): int
    {
        return $this->rsvps()->where('status', '!=', 'cancelled')->sum('guests') + $this->rsvps()->where('status', '!=', 'cancelled')->count();
    }

    public function scopeUpcoming($query)
    {
        return $query->where('starts_at', '>=', now())->orderBy('starts_at');
    }
}
