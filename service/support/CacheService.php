<?php
/**
 * Copyright (c) 2026 erik <erik@erik.xyz> — https://erik.xyz
 *
 * CacheService — Redis 作为唯一共享缓存层，flush/forget 对所有 worker、所有节点立即生效。
 * Redis 不可用时降级为进程内缓存（仅单进程一致性，不跨 worker/节点）。
 */

namespace erik\support;

class CacheService
{
    protected static int $defaultTtl = 300;
    /** Redis 不可用时的进程内降级缓存 */
    protected static array $local = [];

    public static function remember(string $key, int $ttl, callable $callback): mixed
    {
        try {
            $cached = redis()->get($key);
            if ($cached !== false) {
                return json_decode($cached, true);
            }
        } catch (\Throwable $e) {
            return self::rememberLocal($key, $ttl, $callback);
        }

        $result = $callback();

        try {
            redis()->setex($key, $ttl, json_encode($result, JSON_UNESCAPED_UNICODE));
        } catch (\Throwable $e) {
        }

        return $result;
    }

    private static function rememberLocal(string $key, int $ttl, callable $callback): mixed
    {
        if (isset(self::$local[$key])) {
            if (self::$local[$key]['expires_at'] > time()) {
                return self::$local[$key]['value'];
            }
            unset(self::$local[$key]);
        }
        $result = $callback();
        self::$local[$key] = ['expires_at' => time() + $ttl, 'value' => $result];
        return $result;
    }

    public static function forget(string $key): void
    {
        unset(self::$local[$key]);
        try {
            redis()->del($key);
        } catch (\Throwable $e) {
        }
    }

    public static function flush(string $prefix): void
    {
        self::$local = [];
        try {
            $redis = redis();
            // 关闭 OPT_PREFIX 后用 SCAN 精确匹配完整 key，避免 KEYS 阻塞与自动前缀叠加
            $oldPrefix = $redis->getOption(\Redis::OPT_PREFIX) ?: '';
            $redis->setOption(\Redis::OPT_PREFIX, '');
            try {
                $iterator = null;
                do {
                    $keys = $redis->scan($iterator, $oldPrefix . $prefix . '*', 200);
                    if ($keys) {
                        $redis->del($keys);
                    }
                } while ($iterator > 0);
            } finally {
                $redis->setOption(\Redis::OPT_PREFIX, $oldPrefix);
            }
        } catch (\Throwable $e) {
        }
    }

    public static function dashboardKey(string $dateStart, string $dateEnd): string
    {
        return "cache:dashboard:{$dateStart}:{$dateEnd}";
    }
}
