<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'sale_id',
        'category',
        'product_id',
        'product',
        'quantity',
        'price',
        'total'
    ];

    public function Sale(){
        return $this->belongsTo(Sale::class);
    }
    public function product()
{
    return $this->belongsTo(Product::class);
}

}
