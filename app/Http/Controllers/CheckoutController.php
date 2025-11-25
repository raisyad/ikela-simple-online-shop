<?php

namespace App\Http\Controllers;

use App\Models\Checkout;
use Illuminate\Http\Request;
use MongoDB\BSON\ObjectId;
use App\Models\Cart;
use App\Models\JenisPembayaran;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function checkout(Request $request) {
        $productIdsArray = json_decode($request->productIds);

        // Convert string IDs to MongoDB ObjectIds
        $mappedProductIds = array_map(fn ($id) => new ObjectId($id), $productIdsArray);
        
        $checkout = new Checkout();
        $checkout->pembeli = new ObjectId($request->idpembeli);
        $checkout->produk = $mappedProductIds;
        $checkout->alamat = $request->alamat;
        $checkout->jasa_kurir = $request->kurir;
        $checkout->payment_gateway = new ObjectId($request->jenispembayaran);
        $checkout->no_va = $request->no_va;
        $checkout->total_harga = $request->totalPrice;
        $checkout->status = false;
        $checkout->save();
        return redirect()->route('co-summary')->with('checkout', $checkout);
    }

    public function coSummary()
    {
        // Mengambil data checkout dari sesi
        $checkout = session('checkout');
        $idva = $checkout->no_va;
        // $paymentGate = JenisPembayaran::all();
        $jenisPembayaran = JenisPembayaran::where('no_va', $idva)->first();
        // dd($jenisPembayaran);
        $title = "Summary Checkout";

        // Jika data checkout tidak ada, bisa tambahkan logika sesuai kebutuhan
        if (!$checkout) {
            abort(404);
        }

        // Lakukan apa pun yang perlu Anda lakukan di halaman /co-summary dengan data checkout
        return view('pages.Summary', compact('checkout', 'title', 'jenisPembayaran'));
    }

    public function pembayaran(Request $request) {
        $searchPay = JenisPembayaran::where('no_va', $request->payva)->first();
        if ($searchPay) {
            $searchCo = Checkout::find(new ObjectId($request->idco));
            if($searchCo) {
                $idSession = Auth::id();
                $searchCo->update(['status' => true]);
                $checkouts = Checkout::where('status', true)
                                        ->where('pembeli', new ObjectId($idSession))
                                        ->get();
                foreach ($checkouts as $checkout) {
                    $produkCheckout = $checkout->produk;
                    foreach ($produkCheckout as $ids) {
                        // $i++;
                        $temp = (string) $ids;
                        $isa = Cart::where('_id', new ObjectId($temp))
                            ->where('pembeli', new ObjectId($idSession))
                            ->where('status', false)
                            ->update(['status' => true]);
                        if ($isa) {
                            $checkProduk = Cart::where('_id', new ObjectId($temp))
                                            ->where('pembeli', new ObjectId($idSession))
                                            ->where('status', true)->get();
                            $tempIdProduct = (string) $checkProduk[0]->produk;
                            $produks = Product::find(new ObjectId($tempIdProduct));
                            $produk = Product::where('_id', new ObjectId($tempIdProduct))
                                                ->update(['jumlah_barang' => $produks->jumlah_barang - $checkProduk[0]->jumlah_barang]);
                        }
                    }
                }


                return redirect('/');
            }
        }
    }

    public function delete($id){
        Cart::destroy($id);

        return redirect('/cart');
    }
}
