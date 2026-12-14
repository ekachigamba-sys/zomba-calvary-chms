<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Child extends Model
{
    protected $fillable = [
        'member_id', 'first_name', 'last_name', 'date_of_birth', 'gender',
        'allergies', 'medical_notes', 'special_needs', 'class_group',
        'photo_consent', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'photo_consent' => 'boolean',
            'is_active' => 'boolean',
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

    public function getHasAllergiesAttribute(): bool
    {
        return filled($this->allergies);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    public function checkIns(): HasMany
    {
        return $this->hasMany(CheckIn::class);
    }

    public function todayCheckIn()
    {
        return $this->checkIns()->whereDate('service_date', today())->first();
    }
}
