<?php
/**
 * Copyright (c) 2026 erik <erik@erik.xyz> — https://erik.xyz
 */

namespace erik\support;

trait SnowflakeTrait
{
    public static function bootSnowflakeTrait(): void
    {
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = static::snowflakeId();
            }
        });
    }

    public static function snowflakeId(): int
    {
        return SnowflakeId::next();
    }

    public function getIncrementing(): bool
    {
        return false;
    }

    public function getKeyType(): string
    {
        return 'string';
    }
}
