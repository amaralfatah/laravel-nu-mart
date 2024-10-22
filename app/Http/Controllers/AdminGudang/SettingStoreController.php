<?php

namespace App\Http\Controllers\AdminGudang;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admingudang\TokoModel;
use App\Models\Admingudang\RekeningModel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class SettingStoreController extends Controller
{
    // Method untuk menampilkan halaman pengaturan toko
    public function get(Request $request)
    {
        try {
            // Mengambil data provinsi dari API eksternal
            $provinces = Http::get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json')->json();
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal mengambil data provinsi'], 500);
        }

        // Mengambil data toko pertama dari tabel tanpa filter user_id
        $toko = TokoModel::first();

        // Mengembalikan view dengan data provinsi dan toko
        return view('admin-gudang.store.edit', compact('provinces', 'toko'));
    }

    public function post(Request $request)
    {
        // Validasi data input
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:toko_models,email', // Pastikan email unik
            'hp' => 'required|string|max:20',
            'provinsi' => 'required|string',
            'kabupaten' => 'required|string',
            'kecamatan' => 'required|string',
            'kelurahan' => 'required|string',
            'kode_pos' => 'required|string|max:10',
            'alamat' => 'required|string',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'rekening' => 'required|array', // Pastikan rekening adalah array
            'rekening.*.nama_bank' => 'required|string',
            'rekening.*.nomor_rekening' => 'required|string',
            'rekening.*.nama_pemilik' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            // Upload avatar jika ada
            $avatarPath = null;
            if ($request->hasFile('avatar')) {
                $avatarPath = $this->uploadAvatar($request->file('avatar'));
            }

            // Buat toko
            $toko = TokoModel::create([
                'id' => Str::uuid(),
                'nama' => $request->nama,
                'email' => $request->email,
                'hp' => $request->hp,
                'provinsi' => $request->provinsi,
                'kabupaten' => $request->kabupaten,
                'kecamatan' => $request->kecamatan,
                'kelurahan' => $request->kelurahan,
                'kode_pos' => $request->kode_pos,
                'alamat' => $request->alamat,
                'avatar' => $avatarPath,
                'toko_libur' => $request->has('toko_libur') ? true : false,
            ]);

            // Proses setiap rekening yang diinput
            foreach ($request->rekening as $rekeningData) {
                $rekening = RekeningModel::create([
                    'id' => Str::uuid(),
                    'toko_id' => $toko->id, // Mengaitkan rekening dengan toko
                    'bank' => $rekeningData['nama_bank'],
                    'nomor_rekening' => $rekeningData['nomor_rekening'],
                    'atas_nama' => $rekeningData['nama_pemilik'],
                ]);
            }

            DB::commit();
            return redirect()->route('admingudang.pengaturan.toko')->with('success', 'Toko berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menyimpan data toko: ' . $e->getMessage())->withInput();
        }
    }






    public function put(Request $request, $id)
    {
        // Validasi data input
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:toko_models,email,' . $id, // Pastikan email unik kecuali untuk ID ini
            'hp' => 'required|string|max:20',
            'provinsi' => 'required|string',
            'kabupaten' => 'required|string',
            'kecamatan' => 'required|string',
            'kelurahan' => 'required|string',
            'kode_pos' => 'required|string|max:10',
            'alamat' => 'required|string',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'rekening' => 'array', // Pastikan rekening adalah array
            'rekening.*.nama_bank' => 'nullable|string',
            'rekening.*.nomor_rekening' => 'nullable|string',
            'rekening.*.nama_pemilik' => 'nullable|string',
        ]);

        // Jika validasi gagal
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            // Temukan toko berdasarkan ID
            $toko = TokoModel::findOrFail($id);

            // Upload avatar jika ada
            if ($request->hasFile('avatar')) {
                // Hapus avatar lama jika ada
                if ($toko->avatar) {
                    $this->deleteAvatar($toko->avatar);
                }

                $avatarPath = $this->uploadAvatar($request->file('avatar'));
                $toko->avatar = $avatarPath;
            }

            // Update data toko
            $toko->update([
                'nama' => $request->nama,
                'email' => $request->email,
                'hp' => $request->hp,
                'provinsi' => $request->provinsi,
                'kabupaten' => $request->kabupaten,
                'kecamatan' => $request->kecamatan,
                'kelurahan' => $request->kelurahan,
                'kode_pos' => $request->kode_pos,
                'alamat' => $request->alamat,
                'toko_libur' => $request->has('toko_libur') ? true : false,
            ]);

            // Proses rekening yang diinput
            if ($request->has('rekening')) {
                foreach ($request->rekening as $rekeningData) {
                    // Jika rekening data baru, buat baru
                    $rekening = RekeningModel::create([
                        'id' => Str::uuid(),
                        'toko_id' => $toko->id, // Mengaitkan rekening dengan toko
                        'bank' => $rekeningData['nama_bank'],
                        'nomor_rekening' => $rekeningData['nomor_rekening'],
                        'atas_nama' => $rekeningData['nama_pemilik'],
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('admingudang.pengaturan.toko')->with('success', 'Toko berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memperbarui data toko!')->withInput();
        }
    }

    // Fungsi untuk mengupload avatar ke folder public/assets/images/avatars/
    private function uploadAvatar($file)
    {
        $avatarName = time() . '-' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $destinationPath = public_path('/assets/images/avatars');
        $file->move($destinationPath, $avatarName);
        return 'assets/images/avatars/' . $avatarName;
    }

    // Fungsi untuk menghapus avatar lama
    private function deleteAvatar($avatarPath)
    {
        $fullPath = public_path($avatarPath);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }

    public function getWilayah(Request $request)
    {
        // Cek apakah ada query 'type' dan 'id'
        if ($request->has('type')) {
            $type = $request->query('type');
            $id = $request->query('id'); // ID provinsi, kabupaten, atau kecamatan

            // Memilih URL berdasarkan jenis wilayah yang diminta
            switch ($type) {
                case 'provinces':
                    $url = "https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json";
                    break;
                case 'regencies':
                    $url = "https://www.emsifa.com/api-wilayah-indonesia/api/regencies/{$id}.json";
                    break;
                case 'districts':
                    $url = "https://www.emsifa.com/api-wilayah-indonesia/api/districts/{$id}.json";
                    break;
                case 'villages':
                    $url = "https://www.emsifa.com/api-wilayah-indonesia/api/villages/{$id}.json";
                    break;
                default:
                    // Mengembalikan error jika 'type' tidak valid
                    return response()->json(['error' => 'Invalid request type'], 400);
            }

            try {
                // Mengambil data dari API dan mengembalikannya sebagai JSON
                $response = Http::get($url);
                if ($response->successful()) {
                    return response()->json($response->json());
                } else {
                    return response()->json(['error' => 'Gagal mengambil data dari API eksternal'], 500);
                }
            } catch (\Exception $e) {
                return response()->json(['error' => 'Terjadi kesalahan saat mengambil data'], 500);
            }
        }

        // Mengembalikan error jika parameter 'type' atau 'id' tidak ditemukan
        return response()->json(['error' => 'Request parameter missing'], 400);
    }
}