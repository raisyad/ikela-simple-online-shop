<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\Model;
use Jenssegers\Mongodb\Eloquent\Model;

class Ulasan extends Model
{
    use HasFactory;

    protected $collection = 'ulasan';
    protected $primaryKey = '_id';

    public function user()
    {
        return $this->belongsTo(User::class, 'nama_pembeli');
    }
}
