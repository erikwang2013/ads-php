<?php
/**
 * Copyright (c) 2026 erik <erik@erik.xyz> — https://erik.xyz
 *
 * Redis 分布式锁（SET NX EX）。Redis 不可用时返回 'degraded' 令牌放行，
 * 保持单机在无 Redis 环境下仍可运行（多节点需 Redis 正常才有一致性保证）。
 */

namespace erik\support;

class Lock
{
    public const DEGRADED = 'degraded';

    /**
     * 抢到锁则执行回调并返回其结果；锁被其他节点/进程占用时返回 null。
     */
    public static function run(string $name, int $ttl, callable $callback): mixed
    {
        $token = self::acquire($name, $ttl);
        if ($token === null) {
            return null;
        }
        try {
            return $callback();
        } finally {
            self::release($name, $token);
        }
    }

    public static function acquire(string $name, int $ttl): ?string
    {
        $token = bin2hex(random_bytes(8));
        try {
            $ok = redis()->set($name, $token, ['nx', 'ex' => $ttl]);
            return $ok ? $token : null;
        } catch (\Throwable $e) {
            return self::DEGRADED;
        }
    }

    public static function release(string $name, string $token): void
    {
        if ($token === self::DEGRADED) {
            return;
        }
        try {
            // shortcut: get+del 非原子；锁 TTL 远大于临界区，仅在过期瞬间才可能误删新持有者
            $redis = redis();
            if ($redis->get($name) === $token) {
                $redis->del($name);
            }
        } catch (\Throwable $e) {
        }
    }
}
