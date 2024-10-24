<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ResetPasswordModel extends Model
{
    use HasFactory, HasUuids;
    protected $table = 'password_reset_tokens';
    protected $guarded = [];

    public static function tambah($email, $request) {
        $token = Str::random(60);
        Mail::send('email.email',['nama' => User::where('email', $email)->value('name'), 'token' => $token], function($message) use ($request) {
            $message->to($request->email)
                    ->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'))
                    ->subject('Pengaturan Ulang Kata Sandi');
        });
        return ResetPasswordModel::create(['email' => $email, 'remember_token' => $token]);
    }

    public static function hapus($token) {
        return ResetPasswordModel::where('remember_token', $token)->delete();
    }
}
