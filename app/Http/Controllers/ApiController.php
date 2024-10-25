<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApiController extends Controller
{

    protected $apiWilayah = 'https://www.emsifa.com/api-wilayah-indonesia/api';

    public function getWilayah(Request $request)
    {
        $type = $request->query('type');
        $id = $request->query('id');

        if (!$type) {
            return response()->json(['error' => 'Request parameter missing'], 400);
        }

        $urlMap = [
            'provinces' => "{$this->apiWilayah}/provinces.json",
            'regencies' => "{$this->apiWilayah}/regencies/{$id}.json",
            'districts' => "{$this->apiWilayah}/districts/{$id}.json",
            'villages' => "{$this->apiWilayah}/villages/{$id}.json"
        ];

        if (!isset($urlMap[$type])) {
            return response()->json(['error' => 'Invalid request type'], 400);
        }

        try {
            $response = Http::get($urlMap[$type]);
            return $response->successful()
                ? response()->json($response->json())
                : response()->json(['error' => 'Gagal mengambil data dari API eksternal'], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Terjadi kesalahan saat mengambil data'], 500);
        }
    }
}
