<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VolunteerShift extends Model
{
    protected $fillable = [
        'ministry_id', 'title', 'starts_at', 'ends_at', 'slots',
        'location', 'notes', 'status',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    public function ministry(): BelongsTo
    {
        return $this->belongsTo(Ministry::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(ShiftAssignment::class);
    }

    public function acceptedAssignments(): HasMany
    {
        return $this->assignments()->where('status', 'accepted');
    }

    public function getFilledSlotsAttribute(): int
    {
        return $this->acceptedAssignments()->count();
    }

    public function getOpenSlotsAttribute(): int
    {
        return max(0, $this->slots - $this->filled_slots);
    }
}
