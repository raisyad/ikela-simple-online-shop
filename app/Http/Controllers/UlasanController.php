<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Ulasan;
use Illuminate\Http\Request;
use \MongoDB\BSON\ObjectId;
use Illuminate\Support\Facades\DB;

class UlasanController extends Controller
{
    public function store(Request $request){
        $review = new Ulasan();
        $review->nama_pembeli = new ObjectId($request->idPembeli);
        $review->komentar = $request->reviewDescription;
        $review->rating = (int) $request->ratingValue;
        $review->save();

        if($review) {

            $idReview = $review->id;

            $updateResult = DB::collection('produk')->where('_id', new ObjectId($request->idProduk))->push('ulasan', new ObjectId($idReview));
            if ($updateResult) {
                $searchCart = Cart::find(new ObjectId($request->idCart));
                if ($searchCart) $searchCart->update(['statusReview' => true]);
                // dd('don');
                // dd($updateResult);
                // Operasi update berhasil
                // Lakukan sesuatu di sini
                return redirect('/myaccount');
            }
            // dd($searchProduk);
        }
        abort(404);
    }
}
