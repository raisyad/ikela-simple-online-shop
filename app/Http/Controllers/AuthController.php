<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use DateTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use \MongoDB\BSON\UTCDateTime;
use \MongoDB\BSON\ObjectId;

class AuthController extends Controller
{
    public function login() {
        return view('auth.Login', ['title' => 'Form Login']);
    }

    public function register() {
        return view('auth.Regist', ['title' => 'Register Form']);
    }

    public function userCreate(Request $request) {
        $role = Role::first();
        $dateHTML = $request->tanggal_lahir;

        // Pisahkan tahun, bulan, dan tanggal
        list($tahun, $bulan, $tanggal) = explode('-', $dateHTML);

        // // Buat objek Carbon untuk tanggal MongoDB
        $tanggalMongoDB = Carbon::create($tahun, $bulan, $tanggal, 0, 0, 0);

        $account = new User();
        $account->name = $request->input('name');
        $account->tanggal_lahir = new UTCDateTime($tanggalMongoDB->timestamp * 1000);
        $account->gender = $request->input('gender');
        $account->email = $request->input('email');
        $account->password = Hash::make($request->input('password'));
        $account->no_hp = $request->input('no_hp');
        $account->rekening = NULL;
        $account->role = new ObjectId($role->_id);
        $account->save();

        if($account) {
            Session::flash('statusCreated', 'created');
            Session::flash('messageCreated', "Account berhasil dibuat");
        }

        return redirect('/login');
    }

    public function authenticating(Request $request) {
        $credentials = $this->validate($request, [
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
 
            return redirect()->intended('/');
        }
        Session::flash('status', 'failed');
        Session::flash('message', 'Login was wrong');
        
        return back()->with('status', 'failed')->with('message', 'Login Failed');
    }

    public function logout(Request $request) {
        Auth::logout();
 
        $request->session()->invalidate();
    
        $request->session()->regenerateToken();
    
        return redirect('/login');
    }
}
