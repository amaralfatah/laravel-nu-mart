<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Hash, Http, File, Log, Validator};
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    protected $apiUrl = 'https://www.emsifa.com/api-wilayah-indonesia/api';

    public function index($id)
    {
        $provinces = Http::get("{$this->apiUrl}/provinces.json")->json();
        $user = User::findOrFail($id);
        return view('profile', compact('user', 'provinces'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required|string|max:20',
            'provinsi' => 'required|string',
            'kabupaten' => 'required|string',
            'kecamatan' => 'required|string',
            'kelurahan' => 'required|string',
            'kode_pos' => 'required|string|max:10',
            'address' => 'required|string',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->except(['password', 'password_confirmation']));
        }

        try {
            $user = User::findOrFail($id);
            $data = $request->except(['password', 'password_confirmation', 'profile_picture']);

            if ($request->hasFile('profile_picture')) {
                if ($user->profile_picture && $user->profile_picture !== 'default.jpg') {
                    File::delete(public_path($user->profile_picture));
                }

                $file = $request->file('profile_picture');
                $filename = time() . '-' . Str::random(10) . '.' . $file->getClientOriginalExtension();
                $path = 'assets/images/profile-pictures';

                File::makeDirectory(public_path($path), 0755, true, true);
                $file->move(public_path($path), $filename);
                $data['profile_picture'] = $path . '/' . $filename;
            }

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);
            return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
        } catch (\Exception $e) {
            Log::error('Error updating user profile: ' . $e->getMessage());

            if (isset($data['profile_picture'])) {
                File::delete(public_path($data['profile_picture']));
            }

            return redirect()->back()
                ->with('error', 'Gagal memperbarui profil: ' . $e->getMessage())
                ->withInput($request->except(['password', 'password_confirmation']));
        }
    }
}
