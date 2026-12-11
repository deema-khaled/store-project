<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name'];

    // الصنف الواحد إله أكثر من منتج
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
