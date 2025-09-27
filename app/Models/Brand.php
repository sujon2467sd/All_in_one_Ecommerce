<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasUid;
use Illuminate\Support\Str;

class Brand extends Model
{
    use HasUid;

    protected $fillable = [
        'uid',
        'generated_by',
        'serial',
        'name',
        'slug',
        'logo',
        'logo_alt_text',
        'status',
        'top',
    ];

    protected static function booted()
    {
        static::creating(function ($brand) {
            $slug = Str::slug($brand->name);
            $originalSlug = $slug;
            $count = 1;

            while (Brand::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $count++;
            }

            $brand->slug = $slug;
        });

        static::updating(function ($brand) {
            if ($brand->isDirty('name')) {
                $slug = Str::slug($brand->name);
                $originalSlug = $slug;
                $count = 1;

                while (Brand::where('slug', $slug)->where('id', '!=', $brand->id)->exists()) {
                    $slug = $originalSlug . '-' . $count++;
                }

                $brand->slug = $slug;
            }
        });
    }
}
