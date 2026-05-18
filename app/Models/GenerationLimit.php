<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class GenerationLimit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'daily_limit',
        'generations_today',
        'limit_reset_date',
        'last_generation_at',
        'generation_history',
    ];

    protected $casts = [
        'generation_history' => 'json',
        'limit_reset_date' => 'date',
        'last_generation_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user associated with this limit record
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if user can generate (has generations left today)
     */
    public function canGenerate(): bool
    {
        // Reset if new day
        if ($this->limit_reset_date < now()->date()) {
            $this->resetDaily();
        }

        return $this->generations_today < $this->daily_limit;
    }

    /**
     * Get remaining generations for today
     */
    public function getRemainingGenerations(): int
    {
        // Reset if new day
        if ($this->limit_reset_date < now()->date()) {
            $this->resetDaily();
        }

        return max(0, $this->daily_limit - $this->generations_today);
    }

    /**
     * Increment generation counter
     */
    public function recordGeneration(): bool
    {
        // Reset if new day
        if ($this->limit_reset_date < now()->date()) {
            $this->resetDaily();
        }

        $history = $this->generation_history ?? [];
        $history[] = now()->toIso8601String();

        return $this->update([
            'generations_today' => $this->generations_today + 1,
            'last_generation_at' => now(),
            'generation_history' => $history,
        ]);
    }

    /**
     * Reset daily generation count
     */
    public function resetDaily(): bool
    {
        return $this->update([
            'generations_today' => 0,
            'limit_reset_date' => now()->date(),
            'generation_history' => [],
        ]);
    }

    /**
     * Get formatted remaining time until reset
     */
    public function getTimeUntilResetAttribute(): string
    {
        $reset = Carbon::parse($this->limit_reset_date)->addDay();
        $now = now();

        if ($now >= $reset) {
            return 'Can generate now';
        }

        return $reset->diffForHumans($now);
    }
}
