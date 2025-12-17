<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plant extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'type',
        'location',
        'description',
        'image',
        'planted_at',
        'last_watered_at',
        'watering_frequency',
        'health_status',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'planted_at' => 'date',
        'last_watered_at' => 'date',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // هل النبات يحتاج ري؟
    public function needsWatering(): bool
    {
        if (!$this->last_watered_at) {
            return true;
        }

        return $this->last_watered_at->addDays($this->watering_frequency)->isPast();
    }

    // أيام متبقية للري
    public function daysUntilWatering(): int
    {
        if (!$this->last_watered_at) {
            return 0;
        }

        $nextWatering = $this->last_watered_at->addDays($this->watering_frequency);
        $days = now()->diffInDays($nextWatering, false);

        return max(0, $days);
    }
}
