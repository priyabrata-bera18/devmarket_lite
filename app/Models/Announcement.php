<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Announcement extends Model
{
    public const CACHE_KEY = 'devmarket_active_banner_announcements';

    protected $fillable = [
        'title',
        'message',
        'type',
        'audience',
        'target_user_id',
        'display_location',
        'priority',
        'action_url',
        'starts_at',
        'expires_at',
        'is_dismissible',
        'status',
        'created_by',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
        'is_dismissible' => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }

    public function scopeActiveBanner(Builder $query): Builder
    {
        $now = now();

        return $query->where('status', 'published')
            ->whereIn('display_location', ['banner', 'both'])
            ->where(function ($q) use ($now) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', $now);
            })
            ->orderByRaw("CASE priority WHEN 'urgent' THEN 1 WHEN 'important' THEN 2 ELSE 3 END")
            ->latest('id');
    }

    public static function flushBannerCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    protected static function booted(): void
    {
        static::saved(fn () => self::flushBannerCache());
        static::deleted(fn () => self::flushBannerCache());
    }
}
