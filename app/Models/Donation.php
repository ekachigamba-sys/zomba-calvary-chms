<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Donation extends Model
{
    public const METHODS = [
        'cash' => 'Cash',
        'check' => 'Check',
        'bank_transfer' => 'Bank Transfer',
        'online' => 'Online',
        'mobile_money' => 'Mobile Money',
    ];

    protected $fillable = [
        'member_id', 'household_id', 'fund_id', 'amount', 'method', 'reference',
        'donated_at', 'status', 'is_anonymous', 'notes', 'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'donated_at' => 'date',
            'is_anonymous' => 'boolean',
        ];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class);
    }

    public function fund(): BelongsTo
    {
        return $this->belongsTo(Fund::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeBetween($query, $from, $to)
    {
        return $query->whereBetween('donated_at', [$from, $to]);
    }
}
