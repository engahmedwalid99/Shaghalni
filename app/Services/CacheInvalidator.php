<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;

class CacheInvalidator
{
    public const HOME_CACHE_KEY = 'shagalni:home:v1';

    public const SKILLS_CACHE_KEY = 'shagalni:skills:active:v1';

    public const STATS_CACHE_KEY = 'shagalni:public_stats:v1';

    public function invalidateProjects(): void
    {
        Cache::forget(self::HOME_CACHE_KEY);
        Cache::forget(self::STATS_CACHE_KEY);
    }

    public function invalidateSkills(): void
    {
        Cache::forget(self::SKILLS_CACHE_KEY);
        Cache::forget(self::HOME_CACHE_KEY);
    }

    public function invalidateStats(): void
    {
        Cache::forget(self::STATS_CACHE_KEY);
        Cache::forget(self::HOME_CACHE_KEY);
    }
}
