<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasUid;


class Product extends Model
{
    use HasUid;

    protected $guarded = [];

    protected $casts = [
        'name' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
}
