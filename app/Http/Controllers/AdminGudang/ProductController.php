<?php

namespace App\Http\Controllers\AdminGudang;

use App\Http\Controllers\Controller;
use App\Models\ProdukModel;
use App\Models\VariasiModel;
use App\Services\AdminGudangServices;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class ProductController extends Controller
{
    protected $adminGudang;
    public function __construct(AdminGudangServices $adminGudang) {
        $this->adminGudang = $adminGudang;
    }
    public function index() {
        return view('admin-gudang.product.index',[
            'data' => ProdukModel::showData()
        ]);
    }
    public function create() {
        return view('admin-gudang.product.create');
    }

    public function post(Request $request) {
        $request->validate([
            'foto_produk'   => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'nama'          => 'required',
            'slug'          => 'required',
            'deskripsi'     => 'required',
            'berat'         => 'required',
            'panjang'       => 'required',
            'lebar'         => 'required',
            'tinggi'        => 'required'
        ]);

        // Produk
        $produk                 = $request->only([
            'user_id','koleksi_id','video_produk','nama','slug','barcode',
            'tgl_kadaluarsa','deskripsi','berat','panjang','lebar','tinggi'
        ]);

        if ($request->has('video_produk')) {
            $request->validate([
                'video_produk' => 'mimetypes:video/mp4,video/x-m4v,video/*|max:1000000'
            ]);
            $hasVideo                = $request->file('video_produk')->hashName();
            $request->file('video_produk')->move(public_path('videoproduk'), $hasVideo);
            $produk['video_produk']    = $hasVideo;
        }

        // foto produk
        $hasName                = $request->file('foto_produk')->hashName();
        $request->file('foto_produk')->move(public_path('fotoproduk'), $hasName);
        $foto_produk['nama']    = $hasName;

        // Variasi dan Sub variasi
        if ($request->filled('harga_jual','harga_beli','stok')) {
            $variasi    = ['nama' => $request->nama];
            $subVariasi =
                [
                    [
                        'stok'  => $request->stok,
                        'harga_beli'  => $request->harga_beli,
                        'harga_jual'  => $request->harga_jual
                    ]
                ];
        } else {
            // $variasi = $this->adminGudang->processVariants($request, $produkID);
        }

        // Querry
        try {
            $this->adminGudang->storeProduk($produk, $foto_produk, $variasi, $subVariasi);
            return redirect()->route('admingudang.produk')->with('success', 'Produk Berhasil Ditambahkan');
        } catch (\Throwable $th) {
            dd($th);
            // Alert::error('Error', $th->getMessage());
            // return redirect()->back();
        }

    }

    public function edit($id) {
        return view('admin-gudang.product.edit', [
            'data'      => ProdukModel::showData($id)
        ]);

    }

    public function update(Request $request, $id) {
        $request->validate([
            'foto_produk'   => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'video_produk'   => 'nullable|mimetypes:video/mp4,video/x-m4v,video/*|max:1000000',
            'nama'          => 'required',
            'slug'          => 'required',
            'deskripsi'     => 'required',
            'berat'         => 'required',
            'panjang'       => 'required',
            'lebar'         => 'required',
            'tinggi'        => 'required'
        ]);

        $data = $request->only([
            'user_id','koleksi_id','video_produk','nama','slug','barcode',
            'tgl_kadaluarsa','deskripsi','berat','panjang','lebar','tinggi'
        ]);

        if ($request->hasFile('foto_produk')) {
            if ($request->has('old_foto') && $request->old_foto !== 'default.jpg') {
                @unlink(public_path('fotoproduk/'.$request->old_foto));
            }
            $hasName                = $request->file('foto_produk')->hashName();
            $request->file('foto_produk')->move(public_path('fotoproduk'), $hasName);
            $data['foto_produk']    = $hasName;
        }

        if ($request->hasFile('video_produk')) {
            @unlink(public_path('videoproduk/'.$request->old_video));
            $hasVideo                = $request->file('video_produk')->hashName();
            $request->file('video_produk')->move(public_path('videoproduk'), $hasVideo);
            $data['video_produk']    = $hasVideo;
        }

        if(ProdukModel::editData($data, $id)) {
            return redirect()->route('admingudang.produk')->with('success', 'Produk Berhasil Dirubah!');
        }

    }

    public function show($id) {
        return view('admin-gudang.product.show', [
            'data'  => ProdukModel::showData($id)
        ]);
    }


    public function delete($id) {
        if (ProdukModel::hapusData($id)) {
            return redirect()->route('admingudang.produk')->with('success', 'Produk Berhasil Dihapus');
        }
    }


    // Varian JSON
    public function varianJsonPut($id, Request $request) {
        $request->validate([
            'varian'        => 'required',
            'sub_varian'    => 'required',
            'stok'          => 'required',
            'harga_jual'    => 'required',
            'harga_beli'    => 'required'
        ]);

        if (VariasiModel::find($id)->update($request->except('_token'))) {
            return response()->json(['success' => true, 'message' => 'Variasi updated successfully']);
        }
        return response()->json(['success' => false, 'message' => 'Variasi not found']);
    }

    public function varianJsonDelete($id) {
        if (VariasiModel::find($id)->delete()) {
            return response()->json(['success' => true, 'message' => 'Variasi deleted successfully']);
        }
        return response()->json(['success' => false, 'message' => 'Variasi not found']);
    }

}
