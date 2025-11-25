<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Checkout;
use App\Models\JenisPembayaran;
use App\Models\Product;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use \MongoDB\BSON\ObjectId;

class CartController extends Controller
{
    public function index(){
        $voucher = Voucher::all();
        $jenisPembayaran = JenisPembayaran::all();
        $produk = Product::raw(function ($collection) {
            return $collection->aggregate([
                [
                    '$lookup' => [
                        'from' => 'ulasan', // Ganti 'reviews' dengan nama koleksi ulasan Anda
                        'localField' => '_id',
                        'foreignField' => 'product_id',
                        'as' => 'reviews',
                    ],
                ],
                [
                    '$project' => [
                        // 'nama_produk' => '$nama_produk',
                        // 'jumlah_ulasan' => ['$size' => '$ulasan'],
                        '_id' => '$_id',
                        'nama_barang' => '$nama_barang',
                        'deskripsi' => '$deskripsi',
                        'kategori' => '$kategori',
                        'harga' => '$harga',
                        'jumlah_barang' => '$jumlah_barang',
                        'gambar_barang' => '$gambar_barang',
                        'ulasan' => [
                            '$size' => '$ulasan',
                        ],
                    ],
                ],
                [
                    '$sort' => ['jumlah_ulasan' => -1],
                ],
                [
                    '$limit' => 4,
                ],
            ]);
        });
        // dd($produk);
        $idSession = Auth::id();
        $cartItems = Cart::raw(function($collection) use ($idSession) {
            return $collection->aggregate([
                [
                    '$match' => [
                        'pembeli' => new ObjectId($idSession),
                        'status' => false,
                    ],
                ],
                [
                    '$lookup' => [
                        'from' => 'produk',
                        'localField' => 'produk',
                        'foreignField' => '_id',
                        'as' => 'produk_detail',
                    ],
                ],
                [
                    '$unwind' => '$produk_detail',
                ],
                // [
                //     '$lookup' => [
                //         'from' => 'ulasan',
                //         'localField' => 'produk_detail.ulasan',
                //         'foreignField' => '_id',
                //         'as' => 'ulasan_detail',
                //     ],
                // ],
                // [
                //     '$unwind' => '$ulasan_detail',
                // ],
                [
                    '$project' => [
                        '_id' => 1,
                        'jumlah_barang' => 1,
                        'pembeli' => 1,
                        'produk_detail' => 1,
                        // 'ulasan_detail' => 1,
                    ],
                ],
            ]);
        });

        return view('pages.Cart', [
            'cart' => $cartItems, 
            'produk' => $produk, 
            'voucher' => $voucher,
            'jenisPembayaran' => $jenisPembayaran, 
            'title' => 'Cart'
        ]);
    }

    
}
