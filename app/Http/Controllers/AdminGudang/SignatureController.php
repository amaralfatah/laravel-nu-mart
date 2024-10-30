<?php

namespace App\Http\Controllers\AdminGudang;

use App\Http\Controllers\Controller;
use App\Models\Admingudang\TandaTanganModel;
use Illuminate\Http\Request;

class SignatureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = TandaTanganModel::all();

        return view('admin-gudang.signature.index', [
            'data' => $data
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        // Validasi input
        $request->validate([
            "nama" => 'required|string|max:255',
            'foto_tanda_tangan' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        try {
            // Mengambil file gambar
            $image = $request->file('foto_tanda_tangan');


            // Menyimpan file gambar dengan nama yang di-hash
            $imageName = $image->hashName();
            $image->storeAs('public/tanda-tangan', $imageName);

            // Menyimpan data ke database
            TandaTanganModel::create([
                'nama' => $request->nama,
                'foto_tanda_tangan' => $imageName
            ]);

            // Mengalihkan kembali dengan pesan sukses
            return redirect()->back()->with('success', 'Tanda Tangan Berhasil Ditambahkan');
        } catch (\Exception $e) {
            // Mengalihkan kembali dengan pesan error jika terjadi kesalahan
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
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
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            "nama" => 'required|string|max:255',
            'foto_tanda_tangan' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $data = TandaTanganModel::find($id);
        if ($data) {
            if ($request->hasFile('foto_tanda_tangan')) {
                @unlink(public_path('storage/tanda-tangan/' . $data->foto_tanda_tangan));
                $image = $request->file('foto_tanda_tangan');
                $imageName = $image->hashName();
                $image->storeAs('public/tanda-tangan', $imageName);
                $data->update([
                    'nama' => $request->nama,
                    'foto_tanda_tangan' => $imageName
                ]);
            } else {
                $data->update([
                    'nama' => $request->nama
                ]);
            }
            return redirect()->back()->with('success', 'Tanda Tangan Berhasil Diubah');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $data = TandaTanganModel::find($id);
        if ($data) {
            @unlink(public_path('storage/tanda-tangan/' . $data->foto_tanda_tangan));
            $data->delete();
        }
        return redirect()->back()->with('success', 'Tanda Tangan Berhasil Dihapus');
    }
}
