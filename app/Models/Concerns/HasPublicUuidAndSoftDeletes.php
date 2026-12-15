<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

/**
 * @mixin Model
 *
 * @method static void creating(callable $callback)
 */
trait HasPublicUuidAndSoftDeletes
{
    use SoftDeletes;

    protected static function bootHasPublicUuidAndSoftDeletes(): void
    {
        static::creating(function ($model): void {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }
}
