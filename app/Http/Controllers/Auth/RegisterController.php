<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;

class RegisterController extends Controller
{
    public function index()
    {
        return view('auth.register');
    }

    public function handleRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|string|email|max:255|unique:users,email',
            'phone' => 'required|string|max:15|unique:users,phone',
            'password' => 'required|same:password|regex:/^[A-Z](?=.*\d).+$/|confirmed',
        ], [
            'password.required' => 'Password wajib diisi',
            'password.same' => 'Password tidak sama',
            'password.regex' => 'Kata sandi harus mengandung minimal satu huruf kapital dan satu angka, contoh : "Password123"',
            'password.confirmed' => 'Password konfirmasi tidak sama',
            'name.required' => 'Nama wajib diisi',
            'username.required' => 'Username wajib diisi',
            'email.required' => 'Email wajib diisi',
            'phone.required' => 'Nomor telepon wajib diisi',
            'email.email' => 'Email tidak valid',
            'phone.max' => 'Nomor telepon tidak valid',
            'email.max' => 'Email tidak valid',
            'username.max' => 'Username tidak valid',
            'name.max' => 'Nama tidak valid',
            'username.unique' => 'Username sudah terdaftar',
            'email.unique' => 'Email sudah terdaftar',
            'phone.unique' => 'Nomor telepon sudah terdaftar',
        ]);

        if (User::create($request->all())) {
            Alert::success('Behasil!', 'Pendaftaran Berhasil');
            return redirect()->route('login.index');
        } else {
            return response()->json(['error' => 'Terjadi kesalahan saat mendaftar. Silakan coba lagi.'], 500);
        }
    }
}
