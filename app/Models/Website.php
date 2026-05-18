<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Website extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'business_name',
        'business_type',
        'description',
        'website_title',
        'tagline',
        'about_section',
        'services',
        'slug',
        'ai_prompt',
        'ai_response',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'services' => 'json',
        'ai_response' => 'json',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $appends = [
        'service_count',
    ];

    /**
     * Boot method to auto-generate slug
     */
    protected static function boot(): void
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->business_name) . '-' . Str::random(6);
            }
        });
    }

    /**
     * Get the user who owns this website
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the prompt histories for this website
     */
    public function promptHistories(): HasMany
    {
        return $this->hasMany(PromptHistory::class);
    }

    /**
     * Get service count
     */
    public function getServiceCountAttribute(): int
    {
        return is_array($this->services) ? count($this->services) : 0;
    }

    /**
     * Scope to get only published websites
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope to get only active websites (not soft-deleted)
     */
    public function scopeActive($query)
    {
        return $query->whereNull('deleted_at');
    }

    /**
     * Mark website as published
     */
    public function publish(): bool
    {
        return $this->update([
            'is_published' => true,
            'published_at' => now(),
        ]);
    }

    /**
     * Mark website as draft
     */
    public function unpublish(): bool
    {
        return $this->update([
            'is_published' => false,
            'published_at' => null,
        ]);
    }
}
