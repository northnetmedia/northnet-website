<?php
declare(strict_types=1);

final class RateLimiter
{
    /** True if the bucket has fewer than $max hits in the last $seconds. Records a hit when allowed. */
    public static function attempt(string $bucket, int $max, int $seconds): bool
    {
        $count = (int) DB::value(
            'SELECT COUNT(*) FROM rate_limits WHERE bucket = ? AND created_at > (NOW() - INTERVAL ? SECOND)',
            [$bucket, $seconds]
        );
        if ($count >= $max) {
            return false;
        }
        DB::insert('rate_limits', ['bucket' => $bucket]);
        // Opportunistic cleanup (~1% of requests)
        if (random_int(1, 100) === 1) {
            DB::query('DELETE FROM rate_limits WHERE created_at < (NOW() - INTERVAL 2 DAY)');
        }
        return true;
    }

    public static function clear(string $bucket): void
    {
        DB::query('DELETE FROM rate_limits WHERE bucket = ?', [$bucket]);
    }
}
