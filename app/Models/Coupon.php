<?php

namespace App\Models;

use App\Traits\HasUid;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasUid;
    protected $guarded = [];
}
