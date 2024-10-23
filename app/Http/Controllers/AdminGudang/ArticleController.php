<?php

namespace App\Http\Controllers\AdminGudang;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan\KontenModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ArticleController extends Controller
{
    public function get()
    {
        $konten = KontenModel::all();
        return view('admin-gudang.articles.index', compact('konten'));
    }

    // TAMBAH DATA
    public function create()
    {
        return view('admin-gudang.articles.create');
    }

    public function post(Request $request)
    {
        // dd($request->all());
        Log::info('Request received.', ['request' => $request->all()]);

        $data = $request->validate([
            'kategori' => 'required|string|max:255',
            'judul_artikel' => 'required|string|max:255',
            'slug' => 'required|string|unique:konten,slug|max:255',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'video_artikel' => 'nullable|string|max:255',
            'deskripsi' => 'nullable|string',
        ]);
        Log::info('Validation passed.', ['data' => $data]);

        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('thumbnail', 'public');
            $data['thumbnail'] = $thumbnailPath;
            Log::info('Thumbnail uploaded.', ['path' => $thumbnailPath]);
        } else {
            Log::info('No thumbnail uploaded.');
        }

        KontenModel::create($data);
        Log::info('Data saved to database.', ['data' => $data]);

        Log::info('Redirecting with success message.');
        return redirect()->route('admingudang.pengaturan.konten')->with('success', 'Konten berhasil ditambahkan!');
    }




    // EDIT DATA
    public function edit($id)
    {
        $konten = KontenModel::findOrFail($id);

        return view('admin-gudang.articles.edit', compact('konten'));
    }

    public function update(Request $request, $id)
    {


        $data = $request->validate([
            'kategori' => 'required|string|max:255',
            'judul_artikel' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:konten,slug,' . $id,
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'video_artikel' => 'nullable|string|max:255',
            'deskripsi' => 'nullable',
        ]);

        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('thumbnail', 'public');
            $data['thumbnail'] = $thumbnailPath;
        }

        KontenModel::where('id', $id)->update($data);

        return redirect()->route('admingudang.pengaturan.konten')->with('success', 'Konten berhasil diupdate!');
    }


    public function delete($id)
    {
        $konten = KontenModel::find($id);

        if ($konten) {
            $konten->delete();
            return redirect()->route('admingudang.pengaturan.konten')->with('success', 'Konten berhasil dihapus!');
        } else {
            return redirect()->route('admingudang.pengaturan.konten')->with('error', 'Konten tidak ditemukan!');
        }
    }


    // TAMPILKAN DETAIL
    public function show($id)
    {
        $konten = KontenModel::findOrFail($id);
        return view('admin-gudang.articles.show', compact('konten'));
    }
}