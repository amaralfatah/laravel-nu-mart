<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Admingudang\ProdukModel;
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
use Xendit\Configuration;
use Xendit\Invoice\CreateInvoiceRequest;
use Xendit\Invoice\InvoiceApi;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->middleware('role:user');
        $this->userService = $userService; // Tambahkan ini
        Configuration::setXenditKey(env('XENDIT_SECRET_KEY'));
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
                'status' => $request->payment_method === "Cash On Delivery (COD)" ?
                    OrderModel::STATUS_MENUNGGU_KONFIRMASI : "belum_bayar",
                'type' => $request->type ?? 'online',
                'status_bayar' => "PENDING",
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

            // Create order in database
            $orderResult = $this->userService->postCheckout($order, $orderItems);

            // Only process Xendit payment if not COD
            if ($request->payment_method !== "Cash On Delivery (COD)") {
                // Generate item description
                $itemDescriptions = collect($orderItems)->map(function ($item) {
                    return "{$item['product_name']} ({$item['variant_name']}) x {$item['qty']}";
                })->join(', ');

                // Setup Xendit invoice request
                $apiInstance = new InvoiceApi();
                $externalId = (string) Str::uuid();

                $create_invoice_request = new CreateInvoiceRequest([
                    'external_id' => $externalId,
                    'description' => "Order: " . $itemDescriptions,
                    'amount' => $request->final_price,
                    'currency' => 'IDR',
                    'customer' => [
                        'given_names' => Auth::user()->name,
                        'email' => Auth::user()->email,
                    ],
                    'success_redirect_url' => env('APP_URL') . '/notification' . '/' . $externalId,
                    'failure_redirect_url' => env('APP_URL') . '/transactions',
                    'invoice_duration' => 86400, // 24 hours in seconds
                    'should_send_email' => true,
                ]);

                try {
                    $xenditResult = $apiInstance->createInvoice($create_invoice_request);
                    // Update order dengan payment_url
                    // Ambil order yang baru dibuat
                    $lastOrder = OrderModel::latest()->first();

                    if (!$lastOrder) {
                        throw new \Exception('Order tidak ditemukan');
                    }

                    // Update payment_url ke order terakhir
                    $lastOrder->payment_url = $xenditResult['invoice_url'];
                    $lastOrder->external_id = $externalId;
                    $lastOrder->save();
                    return response()->json([
                        'success' => true,
                        'message' => 'Order created successfully',
                        'data' => [
                            'order' => $orderResult,
                            'payment_url' => $xenditResult['invoice_url']
                        ]
                    ]);
                } catch (\Exception $xenditError) {
                    Log::error('Xendit payment error:', [
                        'message' => $xenditError->getMessage(),
                        'trace' => $xenditError->getTraceAsString()
                    ]);

                    return response()->json([
                        'success' => false,
                        'message' => 'Payment processing failed: ' . $xenditError->getMessage()
                    ], 422);
                }
            }

            // Return response for COD orders
            return response()->json([
                'success' => true,
                'message' => 'Order created successfully',
                'data' => [
                    'order' => $orderResult
                ]
            ]);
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

    public function notification($id)
    {

        $apiInstance = new InvoiceApi();
        $result = $apiInstance->getInvoices(null, $id);

        // getd data
        $order = OrderModel::where('external_id', $id)->firstOrFail();

        if ($order->status == "settled") {
            // update status
            $order->status_bayar = $result[0]['status'];
            $order->status = "menunggu_konfirmasi";
            // return response()->json('payment anda telah berhasil di proses');
            return redirect()->route('user.transactions');
        }


        $order->status_bayar = $result[0]['status'];
        $order->save();

        // return response()->json('success');
        return redirect()->route('user.transactions');
    }
}
