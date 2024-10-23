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
    public function get(Request $request)
    {
        try {
            $provinces = Http::get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json')->json();
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal mengambil data provinsi'], 500);
        }

        $toko = TokoModel::first();

        return view('admin-gudang.store.edit', compact('provinces', 'toko'));
    }

    public function post(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:toko_models,email',
            'hp' => 'required|string|max:20',
            'provinsi' => 'required|string',
            'kabupaten' => 'required|string',
            'kecamatan' => 'required|string',
            'kelurahan' => 'required|string',
            'kode_pos' => 'required|string|max:10',
            'alamat' => 'required|string',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'rekening' => 'required|array',
            'rekening.*.nama_bank' => 'required|string',
            'rekening.*.nomor_rekening' => 'required|string',
            'rekening.*.nama_pemilik' => 'required|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $avatarPath = null;
            if ($request->hasFile('avatar')) {
                $avatarPath = $this->uploadAvatar($request->file('avatar'));
            }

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

            foreach ($request->rekening as $rekeningData) {
                $rekening = RekeningModel::create([
                    'id' => Str::uuid(),
                    'toko_id' => $toko->id,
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
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:toko_models,email,' . $id,
            'hp' => 'required|string|max:20',
            'provinsi' => 'required|string',
            'kabupaten' => 'required|string',
            'kecamatan' => 'required|string',
            'kelurahan' => 'required|string',
            'kode_pos' => 'required|string|max:10',
            'alamat' => 'required|string',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'rekening' => 'array',
            'rekening.*.id' => 'nullable|uuid', // Tambahkan validasi untuk ID rekening
            'rekening.*.nama_bank' => 'nullable|string',
            'rekening.*.nomor_rekening' => 'nullable|string',
            'rekening.*.nama_pemilik' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();
        try {
            $toko = TokoModel::findOrFail($id);

            if ($request->hasFile('avatar')) {
                if ($toko->avatar) {
                    $this->deleteAvatar($toko->avatar);
                }

                $avatarPath = $this->uploadAvatar($request->file('avatar'));
                $toko->avatar = $avatarPath;
            }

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

            if ($request->has('rekening')) {
                foreach ($request->rekening as $rekeningData) {
                    if (!empty($rekeningData['id'])) {
                        // Update rekening yang sudah ada
                        $rekening = RekeningModel::findOrFail($rekeningData['id']);
                        $rekening->update([
                            'bank' => $rekeningData['nama_bank'],
                            'nomor_rekening' => $rekeningData['nomor_rekening'],
                            'atas_nama' => $rekeningData['nama_pemilik'],
                        ]);
                    } else {
                        // Buat rekening baru jika ID tidak ada
                        RekeningModel::create([
                            'id' => Str::uuid(),
                            'toko_id' => $toko->id,
                            'bank' => $rekeningData['nama_bank'],
                            'nomor_rekening' => $rekeningData['nomor_rekening'],
                            'atas_nama' => $rekeningData['nama_pemilik'],
                        ]);
                    }
                }
            }

            DB::commit();
            return redirect()->route('admingudang.pengaturan.toko')->with('success', 'Toko berhasil diperbarui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memperbarui data toko!')->withInput();
        }
    }

    public function deleteRekening($id)
    {
        DB::beginTransaction();
        try {
            $rekening = RekeningModel::findOrFail($id);
            $rekening->delete(); // Menghapus rekening
            DB::commit();
            return response()->json(['success' => 'Rekening berhasil dihapus.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Gagal menghapus rekening: ' . $e->getMessage()], 500);
        }
    }


    private function uploadAvatar($file)
    {
        $avatarName = time() . '-' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $destinationPath = public_path('/assets/images/avatars');
        $file->move($destinationPath, $avatarName);
        return 'assets/images/avatars/' . $avatarName;
    }

    private function deleteAvatar($avatarPath)
    {
        $fullPath = public_path($avatarPath);
        if (File::exists($fullPath)) {
            File::delete($fullPath);
        }
    }

    public function getWilayah(Request $request)
    {
        if ($request->has('type')) {
            $type = $request->query('type');
            $id = $request->query('id');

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
                    return response()->json(['error' => 'Invalid request type'], 400);
            }

            try {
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

        return response()->json(['error' => 'Request parameter missing'], 400);
    }
}
