<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function show() {
        $voucherDatas = Voucher::all();
        return view('pages.Voucher', ['voucherDatas' => $voucherDatas]);
    }
}
