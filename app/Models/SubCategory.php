<?php

namespace App\Models;

use App\Traits\HasUid;

use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
    use HasUid;
    protected $guarded = [];
    protected $casts = [
        'name' => 'array',
    ];
}
