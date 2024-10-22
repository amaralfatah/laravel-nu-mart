<?php

namespace App\Http\Controllers\AdminGudang;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SettingStoreController extends Controller
{
    // Method untuk menampilkan halaman pengaturan toko
    public function get(Request $request)
    {
        try {
            // Mengambil data provinsi dari API
            $provinces = Http::get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json')->json();
        } catch (\Exception $e) {
            // Mengembalikan error jika gagal mengambil data
            return response()->json(['error' => 'Gagal mengambil data provinsi'], 500);
        }

        // Data toko bisa diambil dari database (misalnya)
        $toko = null;

        // Menampilkan view dengan data provinsi dan toko
        return view('admin-gudang.store.edit', compact('provinces', 'toko'));
    }

    // Method untuk menangani post (penyimpanan data toko)
    public function post(Request $request) {
        // Logika untuk menyimpan data toko ke database
        // Misalnya: Validasi dan simpan data
    }

    // Method untuk menangani update data toko
    public function put(Request $request, $id) {
        // Logika untuk memperbarui data toko di database berdasarkan $id
        // Misalnya: Validasi dan update data
    }

    // Method untuk menangani permintaan data wilayah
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