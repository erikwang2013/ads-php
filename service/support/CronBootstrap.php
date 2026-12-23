<?php
/**
 * Copyright (c) 2026 erik <erik@erik.xyz> — https://erik.xyz
 *
 * 定时任务引导：每个 worker 配置 Snowflake 进程标识；仅 worker 0 注册 crontab，
 * 且每次执行抢 Redis 分布式锁，保证多节点负载均衡下同一任务只有一个节点运行。
 */

namespace erik\support;

use support\Log;
use Throwable;
use Webman\Bootstrap;
use Workerman\Crontab\Crontab;
use Workerman\Worker;

class CronBootstrap implements Bootstrap
{
    public static function start(?Worker $worker)
    {
        if ($worker) {
            SnowflakeId::configure((int) $worker->id);
        }
        if (!$worker || $worker->id !== 0) {
            return;
        }

        // ads-task 插件目录无 app.php，config() 不会加载 cron.php，直接 require
        $jobs = require base_path() . '/plugin/ads-task/config/cron.php';

        foreach ($jobs as $job) {
            new Crontab($job['rule'], static function () use ($job) {
                $name = $job['name'] ?? $job['rule'];
                $lockName = 'lock:cron:' . $name;
                $token = Lock::acquire($lockName, 1800);
                if ($token === null) {
                    return; // 其它节点正在执行同一任务
                }
                try {
                    [$class, $method] = $job['handler'];
                    (new $class())->{$method}();
                } catch (Throwable $e) {
                    Log::error('Cron job failed: ' . $name, ['exception' => $e]);
                } finally {
                    Lock::release($lockName, $token);
                }
            }, $job['name'] ?? '');
        }
    }
}
