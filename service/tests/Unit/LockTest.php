<?php
/**
 * Copyright (c) 2026 erik <erik@erik.xyz> — https://erik.xyz
 */

namespace Tests\Unit;

use erik\support\Lock;
use Tests\TestCase;

class LockTest extends TestCase
{
    public function testRunExecutesCallbackWhenRedisUnavailable(): void
    {
        $result = Lock::run('test:lock', 10, fn() => 'ran');
        $this->assertSame('ran', $result);
    }

    public function testAcquireDegradesWhenRedisUnavailable(): void
    {
        $token = Lock::acquire('test:lock', 10);
        $this->assertSame(Lock::DEGRADED, $token);
        Lock::release('test:lock', $token);
        $this->assertTrue(true);
    }
}
