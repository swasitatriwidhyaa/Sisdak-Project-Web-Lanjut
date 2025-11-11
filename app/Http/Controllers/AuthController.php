<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Carbon\Carbon;

class AuthController extends Controller {
    public function showLogin(){
        return view('auth.login');
    }

    public function login(Request $r){
        $r->validate([
            'email'=>'required|email',
            'password'=>'required|min:6'
        ]);

        $credentials = $r->only('email','password');
        if(Auth::attempt($credentials, $r->filled('remember'))){
            $r->session()->regenerate();
            // simpan last_login di session
            session(['last_login' => Carbon::now()->toDateTimeString()]);
            // contoh: cache jumlah kegiatan (dipakai oleh dashboard)
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors(['email'=>'Email atau password salah'])->withInput();
    }

    public function logout(Request $r){
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('login');
    }
}
