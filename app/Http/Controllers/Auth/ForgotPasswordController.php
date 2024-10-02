<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ResetPasswordModel;
use Illuminate\Http\Request;

class ForgotPasswordController extends Controller
{
    public function index()
    {
        return view('auth.forgot-password');
    }

    public function handleForgotPassword(Request $request)
    {
        $this->validate($request, [
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email'    => 'Email tidak valid',
            'email.exists'   => 'Email tidak terdaftar',
        ]);

        if (ResetPasswordModel::tambah($request->email, $request)) {
            $hidden_email   = substr($request->email, 0, 1) . str_repeat('*', strlen($request->email) - 1) . '@' . explode('@', $request->email)[1];
            return back()->with('message', 'Kami telah mengirim kode pada alamat ' . $hidden_email);
        }
    }
}
