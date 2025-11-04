<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'slug', 'category_id', 'price', 'description', 'image'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    protected static function boot()
{
    parent::boot();

    static::deleting(function ($product) {
        $product->orderItems()->delete(); // if you have relation
    });
}

}
