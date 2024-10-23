<?php

namespace App\Http\Controllers\AdminGudang;

use App\Http\Controllers\Controller;
use App\Models\PenyesuaianStokModel;
use App\Models\ProdukModel;
use App\Models\User;
use App\Services\AdminGudangServices;
use Illuminate\Http\Request;

class StockChangeController extends Controller
{
    protected $adminGudang;
    public function __construct(AdminGudangServices $adminGudang)
    {
        $this->adminGudang = $adminGudang;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $suppliers = User::where('role', 'supplier')->get();
        $penyesuaianStok = PenyesuaianStokModel::with('produk')->get();

        return view('admin-gudang.stock-changes.index', [
            'suppliers' => $suppliers,
            'penyesuaianStok' => $penyesuaianStok
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'group-a.*.user_id' => 'required|string',
            'group-a.*.produk_id' => 'required|string',
            'group-a.*.alasan' => 'required|string',
            'group-a.*.status' => 'required|string',
            'group-a.*.kuantitas' => 'required|integer|min:1',
        ]);

        try {
            // Looping data dari form repeater
            foreach ($request->input('group-a') as $item) {
                // Simpan data ke dalam database penyesuaian stok
                PenyesuaianStokModel::create([
                    'user_id' => $item['user_id'],
                    'produk_id' => $item['produk_id'],
                    'alasan' => $item['alasan'],
                    'status' => $item['status'],
                    'kuantitas' => $item['kuantitas'],
                ]);

                // Ambil produk dari database
                // $produk = ProdukModel::find($item['produk_id']);
                $produk = ProdukModel::where('id', $item['produk_id'])->first();

                if ($produk) {
                    // Kurangi stok produk
                    $produk->stok -= $item['kuantitas'];

                    // Pastikan stok tidak negatif
                    if ($produk->stok < 0) {
                        $produk->stok = 0;
                    }

                    // Simpan perubahan stok
                    $produk->save();
                }
            }

            return redirect()->back()->with('success', 'Laporan stok berhasil disimpan.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }
}
