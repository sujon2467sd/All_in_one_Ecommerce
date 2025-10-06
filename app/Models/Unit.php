<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasUid;

class Unit extends Model
{

    use HasUid;
    protected $guarded = [];

    protected $casts = [
        'name' => 'array',
    ];
}
