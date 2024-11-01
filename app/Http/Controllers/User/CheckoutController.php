<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use RealRashid\SweetAlert\Facades\Alert;

class CheckoutController extends Controller
{
    protected $userService;
    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }
    public function index(Request $request)
    {
        $lastRoute = Session::get('last_route_checkout', 'user.dashboard');
        $this->storeLastRouteAddress();

        return view('user.checkout.index', compact('lastRoute'));
    }

    public function post(Request $request)
    {
        try {
            $order = [
                'user_id' => Auth::user()->id,
                'catatan' => $request->catatan,
                'total_price' => $request->total_price,
                'discount_price' => $request->discount_price,
                'final_price' => $request->final_price,
                'payment_method' => $request->payment_method,
                'shipping_method' => $request->shipping_method,
                'status'        => 'dikemas',
                'type'          => $request->type,
            ];

            $order_item = [
                'subvariant_id' => $request->subvariant_id,
                'product_id' => $request->product_id,
                'product_name' => $request->product_name,
                'variant_name' => $request->variant_name,
                'subvariant_name' => $request->subVariant_name,
                'qty' => $request->qty,
                'price' => $request->price,
                'total' => $request->total,
            ];

            $order['invoice'] = $this->userService->generateInvoice($request->type);

            return response()->json($this->userService->postCheckout($order, $order_item), 200);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => $th->getMessage()], 500);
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
