<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Jenssegers\Mongodb\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $collection = 'keranjang';
    protected $primaryKey = '_id';
    protected $fillable = ['statusReview',];
    // public function produk()
    // {
    //     return $this->belongsTo(Product::class, 'produk.$oid', '_id');
    // }
    // public function produk()
    // {
    //     return $this->belongsTo(Product::class, '_id', 'produk');
    // }
}
