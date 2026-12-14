<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CheckIn extends Model
{
    protected $fillable = [
        'child_id', 'service_date', 'checked_in_at', 'checked_out_at',
        'checked_in_by', 'checked_out_by', 'security_code', 'badge_printed', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'service_date' => 'date',
            'checked_in_at' => 'datetime',
            'checked_out_at' => 'datetime',
            'badge_printed' => 'boolean',
        ];
    }

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class);
    }

    public function checkedInBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }

    public function checkedOutBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_out_by');
    }

    public function getIsCheckedOutAttribute(): bool
    {
        return $this->checked_out_at !== null;
    }
}
