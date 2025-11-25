<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use MongoDB\BSON\ObjectId;

class ProductController extends Controller
{
    public function index() {
        $product = Product::all();
        return view('pages.Product', ['products' => $product]);
    }

    public function detail($id) {
        $productItems = Product::raw(function($collection) use ($id) {
            return $collection->aggregate([
                [
                    '$match' => [
                        '_id' => new ObjectId($id),
                    ],
                ],
                [
                    '$lookup' => [
                        'from' => 'ulasan',
                        'localField' => 'ulasan',
                        'foreignField' => '_id',
                        'as' => 'ulasan_detail',
                    ],
                ],
                [
                    '$project' => [
                        '_id' => 1,
                        'nama_barang' => 1,
                        'deskripsi' => 1,
                        'kategori' => 1,
                        'harga' => 1,
                        'jumlah_barang' => 1,
                        'gambar_barang' => 1,
                        'ulasan_detail' => [
                            'nama_pembeli' => '$ulasan_detail.nama_pembeli',
                            'komentar' => '$ulasan_detail.komentar',
                            'rating' => '$ulasan_detail.rating',
                            'date_time' => '$ulasan_detail.date_time',
                        ],
                    ],
                ],
            ]);
        });

        $product = Product::find(new ObjectId($id));

        $reviewIds = array_map(function ($review) {
            return new ObjectId($review->__toString());
        }, $product['ulasan']);

        $reviews = Ulasan::whereIn('_id', $reviewIds)->get();

        $reviewData = [];

        foreach ($reviews as $review) {
            $namaPembeli = $review->user->name;
            $reviewData[] = [
                'dates' => $review->created_at,
                'komentar' => $review->komentar,
                'rating' => $review->rating,
                'namaPembeli' => $namaPembeli,
                // Tambahkan informasi lainnya yang ingin Anda sertakan
            ];
        }
        return view('pages.ProductDetail', [
            'produk' => $productItems, 
            'product' => $product, 
            'review' => $reviews,
            'reviews' => $reviewData,
        ]);
    }

    public function addcart(Request $request) {
        if((int)$request->quantity == 0 || !$request->quantity) return redirect()->back();
        $cart = new Cart();
        $cart->produk = new ObjectId($request->idproduk);
        $cart->jumlah_barang = (int)$request->quantity;
        $cart->pembeli = new ObjectId($request->iduser);
        $cart->status = ($request->status === 'false') ? false : true;
        $cart->statusReview = false;
        $cart->save();

        return redirect('/product');
    }
}
