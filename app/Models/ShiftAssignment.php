<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShiftAssignment extends Model
{
    protected $fillable = [
        'volunteer_shift_id', 'member_id', 'status', 'responded_at',
        'reminder_sent_at', 'hours_logged',
    ];

    protected function casts(): array
    {
        return [
            'responded_at' => 'datetime',
            'reminder_sent_at' => 'datetime',
            'hours_logged' => 'decimal:2',
        ];
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(VolunteerShift::class, 'volunteer_shift_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}
