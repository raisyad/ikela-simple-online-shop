<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Checkout;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use \MongoDB\BSON\ObjectId;
use \MongoDB\BSON\UTCDateTime;

class UsersController extends Controller
{
    public function index(){
        $users = User::all();

        return view('pages.Beranda', ['users' => $users, 'title' => 'Beranda']);
    }

    public function cart(){
        $idSession = Auth::id();
        $cartItems = Cart::raw(function($collection) use ($idSession) {
            return $collection->aggregate([
                [
                    '$match' => [
                        'pembeli' => new ObjectId($idSession),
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
                // [
                //     '$project' => [
                //         '_id' => 1,
                //         'jumlah_barang' => 1,
                //         'pembeli' => 1,
                //         'produk_detail' => 1,
                //         // 'ulasan_detail' => 1,
                //     ],
                // ],
            ]);
        });

        return view('pages.Cart', ['cart' => $cartItems, 'title' => 'Cart']);
    }

    public function myacc(){
        $authSessionId = Auth::id();
        $users = User::find($authSessionId);
        $milliseconds = $users->tanggal_lahir->toDateTime()->getTimestamp() * 1000;
        $checkouts = Checkout::where('status', true)
                        ->where('pembeli', new ObjectId($authSessionId))
                        ->get();
        $checkoutsF = Checkout::where('status', false)
                        ->where('pembeli', new ObjectId($authSessionId))
                        ->get();
        
        
        // Proses bisnis baru
        $checkouts = Checkout::where('status', true)
            ->where('pembeli', new ObjectId($authSessionId))
            ->get();

        $produkIds = $checkouts->pluck('produk')->flatten()->toArray();

        $keranjang = Cart::whereIn('_id', $produkIds)
            ->where('pembeli', new ObjectId($authSessionId))
            ->where('status', true)
            ->get();
        
        

        $allProducts = Cart::raw(function ($collection) use ($authSessionId) {
            return $collection->aggregate([
                [
                    '$match' => [
                        'pembeli' => new ObjectId($authSessionId),
                        'status' => true,
                    ],
                ],
                [
                    '$group' => [
                        '_id' => '$produk',
                    ],
                ],
                [
                    '$lookup' => [
                        'from' => 'produk',
                        'localField' => '_id',
                        'foreignField' => '_id',
                        'as' => 'produk_detail',
                    ],
                ],
                [
                    '$unwind' => '$produk_detail',
                ],
                [
                    '$project' => [
                        '_id' => 1,
                        'produkIds' => 1,
                        'jumlah_barang' => '$produk_detail.jumlah_barang',
                        'pembeli' => '$pembeli',
                        'produk_detail' => 1,
                    ],
                ],
            ]);
        });
        $cartItems = Cart::raw(function($collection) use ($authSessionId) {
            return $collection->aggregate([
                [
                    '$match' => [
                        'pembeli' => new ObjectId($authSessionId),
                        'status' => true,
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
                        'status' => 1,
                        'statusReview' => 1,
                        'jumlah_barang' => 1,
                        'pembeli' => 1,
                        'produk_detail' => 1,
                        // 'ulasan_detail' => 1,
                    ],
                ],
            ]);
        });

        // Membuat objek Carbon dari nilai milliseconds
        $carbonDate = Carbon::createFromTimestamp($milliseconds / 1000);

        // Format tanggal sesuai kebutuhan (misalnya, "Y-m-d")
        $formattedDate = $carbonDate->format('Y-m-d');
        // dd($formattedDate);
        $users->tanggal_lahir = $formattedDate;

        return view('pages.Account', [
            'users' => $users, 
            'checkouts' => $checkouts, 
            'checkoutsF' => $checkoutsF,
            'record' => $cartItems,
        ]);
    }

    public function update($id, Request $request){
        // dd($request->all());
        $users = User::find($id);
        $dateHTML = $request->tanggal_lahir;

        // Pisahkan tahun, bulan, dan tanggal
        list($tahun, $bulan, $tanggal) = explode('-', $dateHTML);

        // // Buat objek Carbon untuk tanggal MongoDB
        $tanggalMongoDB = Carbon::create($tahun, $bulan, $tanggal, 0, 0, 0);
        
        $users->name = $request->editNama;
        $users->tanggal_lahir = new UTCDateTime($tanggalMongoDB->timestamp * 1000);
        $users->gender = $request->editKelamin;
        $users->no_hp = $request->editNomorHP;
        $users->save();

        return redirect('/myaccount');
    }

}
