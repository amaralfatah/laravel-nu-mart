<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use RealRashid\SweetAlert\Facades\Alert;

class LoginController extends Controller
{
    public function index()
    {
        $rememberDevice = Cookie::get('remember_device', false);
        return view('auth.login', compact('rememberDevice'));
    }

    public function handleLogin(Request $request)
    {
        $request->validate([
            'email'     => 'required|exists:users,email|min:5|max:30',
            'password'  => 'required|min:5',
        ], [
            'email.required'    => 'Email wajib diisi',
            'email.exists'      => 'Email tidak terdaftar',
            'email.min'         => 'Email minimal 5 karakter',
            'email.max'         => 'Email maksimal 30 karakter',
            'password.required' => 'Password wajib diisi',
            'password.min'      => 'Password minimal 5 karakter',
        ]);

        if ($request->has('remember_device')) {
            Cookie::queue(Cookie::forever('remember_device', json_encode($request->all())));
        } else {
            Cookie::queue(Cookie::forget('remember_device'));
        }

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            Alert::success('Behasil!', 'Login Berhasil!');
            return redirect(route(Auth::user()->role.'.dashboard'));
        } else {
            Alert::error('Gagal!', 'Username atau password salah!');
            return redirect()->back();
        }
    }

    public function handleLogout() {
        Auth::logout();
        Alert::success('Behasil!', 'Logout Berhasil!');
        return redirect()->route('login.index');
    }
}
