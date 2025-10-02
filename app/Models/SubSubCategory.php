<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasUid;

class SubSubCategory extends Model
{
    use HasUid;
    protected $casts = [
        'name' => 'array',
    ];

    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }
    public function subCategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id', 'id');
    }
}
