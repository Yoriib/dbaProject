<?php

namespace App\Models\Concerns;

/**
 * The fleet tables use short text primary keys (D01, A51, S07), so the next one is worked out
 * from the highest one already stored: a one-letter prefix plus a number from 01 to 99.
 */
trait HasNextId
{
    public static function nextId(): string
    {
        $key = (new static)->getKeyName();
        $prefix = static::ID_PREFIX;

        $last = static::orderByDesc($key)->value($key);
        $number = $last === null ? 1 : ((int) substr($last, strlen($prefix))) + 1;

        return $number > 99 ? '' : sprintf('%s%02d', $prefix, $number);
    }
}
