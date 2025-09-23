<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait HasUid
{
    public static function bootHasUid()
    {
        static::creating(function ($model) {
            if (empty($model->uid)) {
                $model->uid = (string) Str::ulid();
            }
        });
    }
}