<?php
/**
 * Copyright (c) 2026 erik <erik@erik.xyz> — https://erik.xyz
 *
 * 进程级 Snowflake ID 生成器：workerId 按 webman worker 进程区分，
 * datacenterId 按节点区分，避免多进程/多节点生成相同主键。
 */

namespace erik\support;

use Erikwang2013\Snowflake\Snowflake;

class SnowflakeId
{
    private static ?Snowflake $generator = null;

    /**
     * 由 CronBootstrap 在每个 worker 进程启动时调用。
     * shortcut: workerId 只有 5 bit（每节点最多 32 个 worker 进程），
     * 超过 32 进程需调大 workerBits 或减少 server.count。
     */
    public static function configure(int $workerId): void
    {
        self::$generator = new Snowflake($workerId % 32, self::datacenterId());
    }

    public static function next(): int
    {
        if (self::$generator === null) {
            // 未经 bootstrap 的进程（测试/CLI）：按 PID 区分 worker
            self::$generator = new Snowflake(((int) getmypid()) % 32, self::datacenterId());
        }
        return self::$generator->id();
    }

    private static function datacenterId(): int
    {
        $env = env('SNOWFLAKE_DATACENTER_ID');
        if ($env !== null && $env !== '') {
            return max(0, min(31, (int) $env));
        }
        return abs(crc32((string) gethostname())) % 32;
    }
}
