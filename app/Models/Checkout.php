<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Jenssegers\Mongodb\Eloquent\Model;

class Checkout extends Model
{
    use HasFactory;
    protected $collection = 'checkout';
    protected $fillable = ['status'];
}
