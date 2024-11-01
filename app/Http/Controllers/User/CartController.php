<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Admingudang\SubVariasiModel;
use App\Models\User\Cart;
use App\Models\User\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    /**
     * Display the cart page
     */
    public function index(Request $request)
    {
        // Store full URL instead of route name for product pages
        $lastRoute = Session::get('last_route_cart', ['url' => route('user.dashboard')]);

        $cart = Cart::with(['items' => function ($query) {
            $query->with(['product.fotoproduk', 'variant', 'subVariant'])
                ->where('status', 'available')
                ->orderBy('created_at', 'desc');
        }])->firstOrCreate(['user_id' => Auth::id()]);

        return view('user.cart.index', compact('lastRoute', 'cart'));
    }


    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|uuid|exists:produk_models,id',
            'variant_id' => 'required|uuid|exists:variasi_models,id',
            'sub_variant_id' => 'required|uuid|exists:sub_variasi_models,id',
            'qty' => 'required|integer|min:1',
        ]);

        try {
            $cart = Cart::firstOrCreate(['user_id' => Auth::id()]);

            $subVariant = SubVariasiModel::find($request->sub_variant_id);
            $price = $subVariant->harga_jual;

            $existingItem = $cart->items()
                ->where('product_id', $request->product_id)
                ->where('variant_id', $request->variant_id)
                ->where('sub_variant_id', $request->sub_variant_id)
                ->first();

            if ($existingItem) {
                $existingItem->update([
                    'qty' => $existingItem->qty + $request->qty,
                    'price' => $price,
                    'subtotal' => $price * ($existingItem->qty + $request->qty)
                ]);
            } else {
                $cart->items()->create([
                    'product_id' => $request->product_id,
                    'variant_id' => $request->variant_id,
                    'sub_variant_id' => $request->sub_variant_id,
                    'qty' => $request->qty,
                    'price' => $price,
                    'subtotal' => $price * $request->qty,
                    'status' => 'available'
                ]);
            }

            return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan produk ke keranjang. Pesan error: ' . $e->getMessage());
        }
    }

    public function updateQuantity(CartItem $cartItem, Request $request)
    {
        $action = $request->action;
        $success = $cartItem->updateQuantity($action);

        return response()->json([
            'success' => $success,
            'quantity' => $cartItem->qty,
            'subtotal' => $cartItem->subtotal
        ]);
    }

    public function removeItem(CartItem $cartItem)
    {
        if ($cartItem->cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cartItem->delete();

        return redirect()->back()->with('success', 'Item berhasil dihapus dari keranjang');
    }


    /**
     * Store the current route name in session
     */
    public function storeLastRoute()
    {
        // Ignore service worker requests
        if (str_contains(request()->getRequestUri(), 'service-worker.js')) {
            return;
        }

        $currentRouteName = Route::currentRouteName();
        $currentPath = request()->path();

        if (in_array($currentRouteName, ['user.dashboard', 'user.accounts', 'user.products.show'])) {
            $lastRoute = [
                'name' => $currentRouteName,
                'url' => url($currentPath)
            ];
            Session::put('last_route_cart', $lastRoute);
        }
    }

    /**
     * Store last route for checkout
     */
    public function storeLastRouteCheckout()
    {
        app(CheckoutController::class)->storeLastRoute();
    }
}
