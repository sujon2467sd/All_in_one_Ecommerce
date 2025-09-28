<?php

namespace App\Models;

use App\Traits\HasUid;
use Illuminate\Support\Str;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{

    use HasUid;
    protected $guarded = [];
    protected $casts = [
        'name' => 'array',
    ];


    protected static function booted()
    {
        static::creating(function ($category) {
            $name = $category->name['en'] ?? $category->name['bn'];
    
            $slug = Str::slug($name);
            $originalSlug = $slug;
            $count = 1;
    
            while (Category::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $count++;
            }
    
            $category->slug = $slug;
        });
    
        static::updating(function ($category) {
            if ($category->isDirty('name')) {
                $name = $category->name['en'] ?? $category->name['bn'];
    
                $slug = Str::slug($name);
                $originalSlug = $slug;
                $count = 1;
    
                while (Category::where('slug', $slug)
                    ->where('id', '!=', $category->id)
                    ->exists()) {
                    $slug = $originalSlug . '-' . $count++;
                }
                $category->slug = $slug;
            }
        });
    }      
}
