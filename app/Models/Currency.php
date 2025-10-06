<?php

namespace App\Models;

use App\Traits\HasUid;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    use HasUid;
    protected $guarded = [];
}
