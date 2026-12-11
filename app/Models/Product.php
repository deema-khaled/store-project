<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'quantity', 'price', 'category_id', 'description'];

    // كل منتج تابع لصنف واحد
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
