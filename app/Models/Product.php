<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'barcode',
        'price',
        'stock',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function sales()
    {
        return $this->belongsToMany(Sale::class)->withPivot('quantity', 'price')->withTimestamps();
    }
}
