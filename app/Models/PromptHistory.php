<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromptHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'website_id',
        'prompt',
        'request_payload',
        'response_data',
        'status',
        'error_message',
        'response_time_ms',
        'model_used',
        'tokens_used',
    ];

    protected $casts = [
        'request_payload' => 'json',
        'response_data' => 'json',
        'tokens_used' => 'json',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user who made this prompt
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the website associated with this prompt
     */
    public function website(): BelongsTo
    {
        return $this->belongsTo(Website::class);
    }

    /**
     * Scope for successful requests
     */
    public function scopeSuccessful($query)
    {
        return $query->where('status', 'success');
    }

    /**
     * Scope for failed requests
     */
    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    /**
     * Get human readable response time
     */
    public function getReadableResponseTimeAttribute(): string
    {
        return $this->response_time_ms ? "{$this->response_time_ms}ms" : 'N/A';
    }
}
