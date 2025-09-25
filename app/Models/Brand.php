<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $fillable = [
        'uid',
        'generated_by',
        'serial',
        'name',
        'logo',
        'logo_alt_text',
        'status',
        'top',
    ];

    // Cast name to array (since it’s JSON)
    protected $casts = [
        'name' => 'array',
    ];
}
