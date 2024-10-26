<?php

namespace App\Http\Controllers\AdminGudang;

use App\Http\Controllers\Controller;
use App\Models\Admingudang\ProdukModel;
use App\Models\Admingudang\SubVariasiModel;
use App\Models\PenyesuaianStokModel;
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
        $penyesuaianStok = PenyesuaianStokModel::with('produk', 'fotoProduk')->get();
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
            'group-a.*.varian_id' => 'required|string',
            'group-a.*.sub_varian_id' => 'required|string',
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
                    'varian_id' => $item['varian_id'],
                    'sub_varian_id' => $item['sub_varian_id'],
                    'alasan' => $item['alasan'],
                    'status' => $item['status'],
                    'kuantitas' => $item['kuantitas'],
                ]);

                // Ambil produk dari database
                // $produk = ProdukModel::find($item['produk_id']);
                $produk = SubVariasiModel::where('id', $item['sub_varian_id'])->first();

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

    public function update(Request $request, string $id)
    {
        // dd($request->all());
        // Validasi input dari form
        $request->validate([
            'alasan' => 'required|string',
            'status' => 'required|string',
            'kuantitas' => 'required|integer|min:1',
        ]);

        try {
            $subVarianId = $request->input('sub_varian_id');
            // Cari penyesuaian stok berdasarkan ID
            $stockChange = PenyesuaianStokModel::where('id', $id)->firstOrFail();

            // Ambil produk terkait untuk memperbarui stok
            $produk = SubVariasiModel::where('id', $subVarianId)->firstOrFail();

            // Ambil kuantitas stok sebelumnya
            $previousQuantity = $stockChange->kuantitas;

            // Update data dengan input dari request
            $stockChange->alasan = $request->input('alasan');
            $stockChange->status = $request->input('status');
            $stockChange->kuantitas = $request->input('kuantitas');
            $stockChange->save(); // Simpan perubahan penyesuaian stok

            // Kuantitas baru dari input form
            $newQuantity = $request->input('kuantitas');

            // Jika kuantitas baru lebih besar, tambahkan stok yang kurang
            if ($newQuantity < $previousQuantity) {
                $stokTambah = $previousQuantity - $newQuantity;
                $produk->stok += $stokTambah;
            }
            // Jika kuantitas baru lebih kecil, kurangi stok
            else if ($newQuantity > $previousQuantity) {
                $stokKurang = $newQuantity - $previousQuantity;
                $produk->stok -= $stokKurang;

                // Pastikan stok tidak menjadi negatif
                if ($produk->stok < 0) {
                    $produk->stok = 0;
                }
            }

            // Simpan perubahan stok produk
            $produk->save();

            // Redirect ke halaman sebelumnya dengan pesan sukses
            return redirect()->back()->with('success', 'Penyesuaian stok berhasil diperbarui.');
        } catch (\Exception $e) {
            // Jika ada error, redirect kembali dengan pesan error
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memperbarui penyesuaian stok.');
        }
    }
}
