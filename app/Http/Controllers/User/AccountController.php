<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\user\AddressController;
use App\Services\CountryService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->storeLastRouteCart();


        return view('user.account.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        $user = auth()->user();
        return view('user.account.edit', compact('user'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        // Validate request data
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . auth()->id(),
            'email' => 'required|email|max:255|unique:users,email,' . auth()->id(),
            'phone' => 'required|string|max:20',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $user = Auth::user();

            // Handle profile picture upload
            if ($request->hasFile('profile_picture')) {
                $file = $request->file('profile_picture');

                // Delete old profile picture if it exists and isn't the default
                if ($user->profile_picture && $user->profile_picture !== 'default.jpg') {
                    Storage::delete('public/profile_pictures/' . $user->profile_picture);
                }

                // Generate unique filename
                $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

                // Store the new image
                $file->storeAs('public/profile_pictures', $filename);

                // Update user profile picture field
                $user->profile_picture = $filename;
            }

            // Update other user fields
            $user->name = $validatedData['name'];
            $user->username = $validatedData['username'];
            $user->email = $validatedData['email'];
            $user->phone = $validatedData['phone'];

            // Save changes
            $user->save();

            return redirect()->route('user.accounts.edit')
                ->with('success', 'Profil berhasil diperbarui.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Terjadi kesalahan. Silakan coba lagi.']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function accountSetting()
    {
        $this->storeLastRouteAddress();

        return view('user.account.account-setting');
    }

    public function editPassword()
    {
        return view('user.account.edit-password');
    }

    public function updatePassword(Request $request)
    {
        try {
            $request->validate([
                'current_password' => 'required',
                'new_password' => 'required|string|min:8|confirmed',
                'new_password_confirmation' => 'required'
            ], [
                'current_password.required' => 'Password saat ini harus diisi',
                'new_password.required' => 'Password baru harus diisi',
                'new_password.min' => 'Password baru minimal 8 karakter',
                'new_password.confirmed' => 'Konfirmasi password tidak cocok',
                'new_password_confirmation.required' => 'Konfirmasi password harus diisi'
            ]);

            $user = Auth::user();

            if (!Hash::check($request->current_password, $user->password)) {
                return back()
                    ->withInput()
                    ->withErrors(['current_password' => 'Password saat ini tidak sesuai'])
                    ->with('error', 'Password saat ini tidak sesuai');
            }

            $user->update(['password' => Hash::make($request->new_password)]);

            return redirect()
                ->route('user.accounts.password.edit')
                ->with('success', 'Password berhasil diperbarui');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memperbarui password. Silakan coba lagi.');
        }
    }

    public function editBankAccount()
    {
        return view('user.account.edit-bank-account');
    }

    public function storeLastRouteCart()
    {
        // Simpan route terakhir
        app(CartController::class)->storeLastRoute();
    }

    public function storeLastRouteAddress()
    {
        // Simpan route terakhir
        app(AddressController::class)->storeLastRoute();
    }
}
