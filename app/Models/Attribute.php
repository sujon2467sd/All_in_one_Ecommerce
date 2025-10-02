<?php

namespace App\Models;

use App\Traits\HasUid;

use Illuminate\Database\Eloquent\Model;

class Attribute extends Model
{
    //
    use HasUid;
    protected $guarded = [];
    protected $casts = [
        'name' => 'array',
    ];
}
