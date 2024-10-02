<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ResetPasswordModel;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class ResetPasswordController extends Controller
{
    public function index($token)
    {
        if (!ResetPasswordModel::where('remember_token', $token)->exists()) {
            Alert::error('Gagal', 'Tautan ini sudah kadaluarsa');
            return redirect()->route('login.index');
        }
        return view('auth.reset-password', ['token' => $token]);
    }

    public function handleResetPassword($token , Request $request)
    {
        $request->validate([
            'password'                  => 'required|min:5',
            'password-confirm'          => 'required|same:password|regex:/^[A-Z](?=.*\d).+$/',
        ], [
            'password.required'         => 'Password wajib diisi',
            'password.min'              => 'Password minimal 5 karakter',
            'password-confirm.required' => 'Konfirmasi password wajib diisi',
            'password-confirm.same'     => 'Konfirmasi password tidak sama',
            'password-confirm.regex'    => 'Kata sandi harus mengandung huruf kapital dan angka',
        ]);

        $query = ResetPasswordModel::where('remember_token', $token);
        if ($query->exists()) {
            User::edit($query->value('email'), ['password' => bcrypt($request->password)]);
            if (ResetPasswordModel::where('email', $query->value('email'))->delete()) {
                Alert::success('Berhasil!', 'Password Berhasil dirubah!');
                return redirect()->route('login.index');
            }
        }
    }
}
