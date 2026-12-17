<?php

namespace App\Traits;

use Illuminate\Support\Facades\Log;

/**
 * Trait untuk melacak siklus hidup objek (lifecycle tracking).
 * Dipakai bersama __construct/__destruct pada domain object.
 */
trait TracksLifecycle
{
    private static int $liveInstances = 0;

    protected function trackConstruct(string $label): void
    {
        self::$liveInstances++;
        Log::debug("[Lifecycle] {$label} dibuat. Instance aktif: " . self::$liveInstances);
    }

    protected function trackDestruct(string $label): void
    {
        self::$liveInstances = max(0, self::$liveInstances - 1);
        Log::debug("[Lifecycle] {$label} dihancurkan. Instance aktif: " . self::$liveInstances);
    }

    public static function liveInstanceCount(): int
    {
        return self::$liveInstances;
    }
}
