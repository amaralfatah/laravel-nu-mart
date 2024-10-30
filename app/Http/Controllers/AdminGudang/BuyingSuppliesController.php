<?php

namespace App\Http\Controllers\AdminGudang;

use App\Http\Controllers\Controller;
use App\Models\Admingudang\InventoriProdukPembelian;
use App\Models\Admingudang\InventoriProdukPembelianModel;
use App\Models\Admingudang\ProdukModel;
use App\Models\Admingudang\SubVariasiModel;
use App\Models\Admingudang\TandaTanganModel;
use App\Models\Admingudang\VariasiModel;
use App\Models\InvetoriPembelianModel;
use App\Models\KoleksiModel;
use App\Models\Pengaturan\TokoModel;
use App\Models\User;
use App\Services\AdminGudangServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class BuyingSuppliesController extends Controller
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
        $pembelian = InvetoriPembelianModel::with('user')->get();
        // dd($pembelian);

        return view('admin-gudang.buying-supplies.index', [
            'pembelian' => $pembelian
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = User::where('role', 'supplier')->get();
        $tandaTangan = TandaTanganModel::all();

        // Inisialisasi pembelian sebagai objek model kosong
        $pembelian = new InvetoriPembelianModel();

        // Cek jika ada data toko, jika tidak buat objek kosong
        $toko =  new TokoModel();

        return view('admin-gudang.buying-supplies.create', [
            'suppliers' => $suppliers,
            'tandaTangan' => $tandaTangan,
            'toko' => $toko,
            'pembelian' => $pembelian
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            "user_id" => 'required',
            "tanggal_pembelian" => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_pembelian',
            "deskripsi" => 'nullable',
            "total_semua_harga" => 'required|numeric',
            "tanda_tangan" => 'required',
            'group-a' => 'required|array|min:1',
        ]);

        try {
            DB::beginTransaction();

            // Hitung total pembelian untuk menentukan nomor urut
            $count = InvetoriPembelianModel::count() + 1;

            // Format nomor invoice dengan padding nol agar memiliki minimal 3 digit
            $invoiceNumber = str_pad($count, 5, '0', STR_PAD_LEFT);
            $invoice = 'INV-' . $invoiceNumber;

            // Create purchase header
            $pembelian = InvetoriPembelianModel::create([
                'id' => Str::uuid(),
                'user_id' => $request->user_id,
                'invoice' => $invoice,
                'tanggal_pembelian' => $request->tanggal_pembelian,
                'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo,
                'deskripsi' => $request->deskripsi,
                'tanda_tangan' => $request->tanda_tangan,
                'total_semua_harga' => $request->total_semua_harga,
                'status' => 'proses',
            ]);

            // Process purchase details
            foreach ($request->input('group-a') as $item) {
                // Validate required fields for each item
                if (!isset(
                    $item['produk_id'],
                    $item['varian_id'],
                    $item['sub_varian_id'],
                    $item['kuantitas'],
                    $item['harga_beli'],
                    $item['total_harga']
                )) {
                    throw new \Exception('Data produk pembelian tidak lengkap');
                }

                // Create purchase detail
                InventoriProdukPembelianModel::create([
                    'id' => Str::uuid(), // Add this since you're using UUID
                    'inventori_pembelian_id' => $pembelian->id,
                    'produk_id' => $item['produk_id'],
                    'varian_id' => $item['varian_id'],
                    'sub_varian_id' => $item['sub_varian_id'],
                    'kuantitas' => $item['kuantitas'],
                    'harga' => $item['harga_beli'],
                    'total_harga' => $item['total_harga'],
                ]);
            }

            DB::commit();

            return redirect()
                ->route('pembelian-pemasok.index')
                ->with('success', 'Data pembelian berhasil disimpan');
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            return redirect()
                ->back()
                ->withInput()
                ->with('errors', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pembelian = InvetoriPembelianModel::with([
            'user',
            'inventoriProduk',
            'inventoriProduk.produk',
            'inventoriProduk.varian',
            'inventoriProduk.subvarian'
        ])->findOrFail($id);
        // dd($pembelian);

        $toko = TokoModel::first();


        return view('admin-gudang.buying-supplies.show', [
            'pembelian' => $pembelian,
            'toko' => $toko
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $suppliers = User::where('role', 'supplier')->get();
        $tandaTangan = TandaTanganModel::all();
        $pembelian = InvetoriPembelianModel::with([
            'user',
            'inventoriProduk',
            'inventoriProduk.produk',
            'inventoriProduk.varian',
            'inventoriProduk.subvarian'
        ])->findOrFail($id);

        $toko = TokoModel::first();
        return view('admin-gudang.buying-supplies.edit', [
            'suppliers' => $suppliers,
            'tandaTangan' => $tandaTangan,
            'toko' => $toko,
            'pembelian' => $pembelian
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            DB::beginTransaction();

            // Validasi input
            $request->validate([
                "tanggal_pembelian" => 'required|date',  // Ubah validasi
                'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_pembelian',
                "deskripsi" => 'nullable',
                "total_semua_harga" => 'required',
                "tanda_tangan" => 'required',
                'group-a' => 'required|array|min:1',
                "status" => "required",
            ]);

            // Temukan data pembelian
            $pembelian = InvetoriPembelianModel::findOrFail($id);

            // Update tanpa perlu konversi format tanggal
            $pembelian->update([
                'tanggal_pembelian' => $request->tanggal_pembelian,
                'tanggal_jatuh_tempo' => $request->tanggal_jatuh_tempo,
                'deskripsi' => trim($request->deskripsi),
                'tanda_tangan' => $request->tanda_tangan,
                'total_semua_harga' => str_replace(['Rp', '.', ' '], '', $request->total_semua_harga),
                'status' => $request->status,
            ]);

            // Hapus detail pembelian lama
            InventoriProdukPembelianModel::where('inventori_pembelian_id', $pembelian->id)->delete();

            // Tambahkan detail pembelian baru
            foreach ($request->input('group-a') as $item) {
                // Fix nama field harga_beli
                $harga_beli = isset($item['harga_beli hargaInput']) ?
                    str_replace(['Rp', '.', ' '], '', $item['harga_beli hargaInput']) :
                    str_replace(['Rp', '.', ' '], '', $item['harga_beli']);

                InventoriProdukPembelianModel::create([
                    'id' => Str::uuid(),
                    'inventori_pembelian_id' => $pembelian->id,
                    'produk_id' => $item['produk_id'],
                    'varian_id' => $item['varian_id'],
                    'sub_varian_id' => $item['sub_varian_id'],
                    'kuantitas' => $item['kuantitas'],
                    'harga' => $harga_beli,
                    'total_harga' => str_replace(['Rp', '.', ' '], '', $item['total_harga']),
                ]);

                // Update stok jika status selesai
                if ($request->status === 'selesai') {
                    $subvarian = SubVariasiModel::find($item['sub_varian_id']);
                    if ($subvarian) {
                        $subvarian->stok += $item['kuantitas'];
                        $subvarian->save();
                    }
                }
            }

            DB::commit();
            return redirect()
                ->route('pembelian-pemasok.index')
                ->with('success', 'Data pembelian berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in update:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()]);
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function invoice(string $id)
    {
        $pembelian = InvetoriPembelianModel::with([
            'user',
            'inventoriProduk',
            'inventoriProduk.produk',
            'inventoriProduk.varian',
            'inventoriProduk.subvarian'
        ])->findOrFail($id);
        // dd($pembelian);

        $toko = TokoModel::first();

        return view('admin-gudang.buying-supplies.invoice', [
            'pembelian' => $pembelian,
            'toko' => $toko
        ]);
    }

    public function getProductBySupplier($id)
    {
        $products = ProdukModel::where('user_id', $id)->get();

        // Return response sebagai JSON
        return response()->json($products);
    }

    public function getVariantByProduct($id)
    {
        $variants = VariasiModel::where('produk_id', $id)->get();
        // Return response como JSON
        return response()->json($variants);
    }

    public function getSubVariantByVariant($id)
    {
        $subvariants = SubVariasiModel::where('variasi_id', $id)->get();
        // Return response como JSON
        return response()->json($subvariants);
    }

    public function getPricesBySubvariant($id)
    {
        $subVariant = SubVariasiModel::where('id', $id)->first();
        // Pastikan $subVariantId valid dan sub-varian ada di database

        if (!$subVariant) {
            return response()->json(['error' => 'Sub-variant not found'], 404);
        }

        // Ambil harga jual dan beli
        $hargaJual = $subVariant->harga_jual; // Pastikan atribut ini ada
        $hargaBeli = $subVariant->harga_beli; // Pastikan atribut ini ada
        // Return response como JSON
        return response()->json([
            'harga_jual' => $hargaJual,
            'harga_beli' => $hargaBeli,
        ]);
    }
}
