<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\HasUid;

class AttributeValue extends Model
{

    public function attribute()
    {
        return $this->belongsTo(Attribute::class, 'attribute_id', 'id');
    }
    use HasUid;
    protected $guarded = [];
    protected $casts = [
        'name' => 'array',
    ];
}
