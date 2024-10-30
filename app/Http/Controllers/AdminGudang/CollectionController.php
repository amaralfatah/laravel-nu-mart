<?php

namespace App\Http\Controllers\AdminGudang;

use App\Http\Controllers\Controller;
use App\Models\Admingudang\KoleksiModel;
use Illuminate\Http\Request;

class CollectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin-gudang.collection.index', [
            'collections' => KoleksiModel::showData()
        ]);
    }


    public function update(Request $request, $id) {
        $request->validate([
            'nama'  => 'required|min:3|max:100|unique:koleksi_models,nama',
            'slug'  => 'required|min:3|max:100|unique:koleksi_models,slug',
            'icon'  => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
        ]);

        $data = $request->except(['_token', 'icon', 'old_icon']);
        if ($request->hasFile('icon')) {
            if ($request->has('old_icon') && $request->old_icon !== 'default.jpg') {
                @unlink(public_path('sneat/assets/img/avatars/' . $request->old_icon));
            }
            $filename = $request->file('icon')->hashName();
            $request->file('icon')->move(public_path('sneat/assets/img/avatars'), $filename);
            $data['icon'] = $filename;
        }

        if (KoleksiModel::editData($data, $id)) {
            return redirect()->back()->with('success', 'Data Berhasil Dirubah!');
        }
    }

    public function post(Request $request) {
        $request->validate([
            'nama'  => 'required|min:3|max:100|unique:koleksi_models,nama',
            'slug'  => 'required|min:3|max:100|unique:koleksi_models,slug',
            'icon'  => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5120',
        ]);

        $data = $request->except(['_token', 'icon']);
        if ($request->hasFile('icon')) {
            $filename = $request->file('icon')->hashName();
            $request->file('icon')->move(public_path('sneat/assets/img/avatars'), $filename);
            $data['icon'] = $filename;
        }

        if (KoleksiModel::tambahData($data)) {
            return redirect()->back()->with('success', 'Data Berhasil Ditambahkan!');
        }
    }

    public function delete($id) {
        if (KoleksiModel::hapusData($id)) {
            return redirect()->back()->with('success', 'Data Berhasil Dihapus');
        }
    }
}
