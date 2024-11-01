<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User\Cart;
use App\Models\User\OrderModel;
use App\Services\UserService;
use Dotenv\Exception\ValidationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use RealRashid\SweetAlert\Facades\Alert;

class CheckoutController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->middleware('role:user');
        $this->userService = $userService; // Tambahkan ini
    }

    public function index(Request $request)
    {
        try {
            // Log auth status and role
            Log::info('Checkout access attempt', [
                'user_id' => Auth::id(),
                'is_authenticated' => Auth::check(),
                'user_role' => Auth::user()->role ?? 'no role',
            ]);

            // Get active address
            $alamat = \App\Models\User\AlamatUserModel::where('user_id', Auth::id())
                ->where('is_active', true)
                ->first();

            // Jika ada parameter data, proses checkout dari cart/product
            if ($request->has('data')) {
                // Decode JSON data from URL parameter
                $data = json_decode(urldecode($request->get('data')), true);

                // Log data untuk debugging
                Log::info('Decoded checkout data:', ['data' => $data]);

                // Validate data structure dengan lebih longgar
                if (!empty($data) && isset($data['items'])) {
                    try {
                        // Get product details for each item
                        $items = collect($data['items'])->map(function ($item) {
                            Log::info('Processing checkout item', ['item' => $item]);

                            $product = \App\Models\Admingudang\ProdukModel::with('fotoproduk')
                                ->find($item['product']);

                            if (!$product) {
                                Log::error('Product not found:', ['product_id' => $item['product']]);
                                return null;
                            }

                            $variant = \App\Models\Admingudang\VariasiModel::find($item['variant']);
                            if (!$variant) {
                                Log::error('Variant not found:', ['variant_id' => $item['variant']]);
                                return null;
                            }

                            $subVariant = \App\Models\Admingudang\SubVariasiModel::find($item['subVariant']);
                            if (!$subVariant) {
                                Log::error('SubVariant not found:', ['subvariant_id' => $item['subVariant']]);
                                return null;
                            }

                            return [
                                'product' => $product,
                                'variant' => $variant,
                                'subVariant' => $subVariant,
                                'qty' => $item['qty'],
                                'price' => $subVariant->harga_jual,
                                'subtotal' => $subVariant->harga_jual * $item['qty']
                            ];
                        })->filter()->values()->all();

                        // Jika items berhasil diproses
                        if (!empty($items)) {
                            return view('user.checkout.index', compact('items', 'alamat'));
                        }
                    } catch (\Exception $e) {
                        Log::error('Error processing items:', [
                            'message' => $e->getMessage(),
                            'trace' => $e->getTraceAsString()
                        ]);
                    }
                }
            }

            // Jika tidak ada data atau terjadi error, redirect ke cart
            return redirect()->route('user.cart.index')
                ->with('error', 'Pilih produk yang akan dicheckout');
        } catch (\Exception $e) {
            Log::error('Checkout error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_id' => Auth::id()
            ]);

            return redirect()->route('user.cart.index')
                ->with('error', 'Terjadi kesalahan saat memproses checkout');
        }
    }

    public function post(Request $request)
    {
        try {
            Log::info('Checkout request received:', $request->all());

            // Validate input
            $validatedData = $request->validate([
                'items' => 'required|array',
                'shipping_method' => 'required|string',
                'payment_method' => 'required|string',
                'total_price' => 'required|numeric',
                'final_price' => 'required|numeric',
                'catatan' => 'nullable|string'
            ]);

            // Prepare order data
            $order = [
                'user_id' => Auth::id(),
                'invoice' => $this->userService->generateInvoice($request->type ?? 'online'),
                'catatan' => $request->catatan,
                'total_price' => $request->total_price,
                'discount_price' => $request->discount_price ?? 0,
                'final_price' => $request->final_price,
                'payment_method' => $request->payment_method,
                'shipping_method' => $request->shipping_method,
                'status' => OrderModel::STATUS_MENUNGGU_KONFIRMASI,
                'type' => $request->type ?? 'online'
            ];

            // Get order items
            $orderItems = collect($request->items)->map(function ($item) {
                return [
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'variant_name' => $item['variant_name'],
                    'subvariant_name' => $item['subvariant_name'],
                    'subvariant_id' => $item['subVariant'],
                    'qty' => $item['qty'],
                    'price' => $item['price'],
                    'total' => $item['total']
                ];
            })->all();

            $result = $this->userService->postCheckout($order, $orderItems);

            return response()->json($result);
        } catch (\Exception $e) {
            Log::error('Checkout error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function storeLastRoute()
    {
        // Simpan nama route saat ini ke dalam session jika sesuai
        $currentRouteName = Route::currentRouteName();
        if (in_array($currentRouteName, ['user.carts', 'user.products.show'])) {
            Session::put('last_route_checkout', $currentRouteName);
        }
    }

    public function storeLastRouteAddress()
    {
        // Simpan route terakhir
        app(AddressController::class)->storeLastRoute();
    }
}
