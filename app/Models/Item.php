<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'category_id', 'price', 'stock'])]
class Item extends Model
{
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
