<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\User\AlamatUserModel;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

class AddressController extends Controller
{

    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }
    public function index()
    {
        $lastRoute      = Session::get('last_route_address', 'user.dashboard');
        $alamat_user    = AlamatUserModel::showData(Auth::user()->id);;
        return view('user.address.index', compact('lastRoute', 'alamat_user'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            $provinces = Http::get('https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json')->json();
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal mengambil data provinsi'], 500);
        }
        return view('user.address.add', compact('provinces'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'hp' => 'required|unique:alamat_user_models,hp',
            'label_alamat' => 'required',
            'provinsi' => 'required',
            'kabupaten' => 'required',
            'kecamatan' => 'required',
            'kelurahan' => 'required',
            'kode_pos' => 'required|numeric',
            'alamat' => 'required',
            'lat' => 'required',
            'long' => 'required',
        ], [
            'label_alamat.required' => 'Label alamat harus diisi',
            'provinsi.required' => 'Provinsi harus diisi',
            'kabupaten.required' => 'Kabupaten harus diisi',
            'kecamatan.required' => 'Kecamatan harus diisi',
            'lat.required' => 'Lokasi harus diisi',
            'long.required' => 'Lokasi harus diisi',
            'kode_pos.required' => 'Kode pos harus diisi',
            'alamat.required' => 'Alamat harus diisi',
            'kelurahan.required' => 'Kelurahan harus diisi',
            'hp.required' => 'Nomor HP harus diisi',
            'nama.required' => 'Nama harus diisi',
            'kode_pos.numeric' => 'Kode pos harus angka',
            'hp.unique' => 'Nomor HP sudah terdaftar',
        ]);
        $data = $request->except('_token');
        $data['user_id'] = Auth::user()->id;

        if (AlamatUserModel::tambahData($data)) {
            return redirect(route('user.addresses'))->with('success', 'Data Alamat Berhasil Ditambahkan');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        $lastRoute = Session::get('last_route_address', 'user.dashboard');
        return view('user.address.edit', compact('lastRoute'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function editMap()
    {
        return view('user.address.edit-map');
    }

    public function fetch($id)
    {
        try {
            AlamatUserModel::find($id)->update(['is_active' => true]);
            return response()->json(['success' => true, 'message' => 'Data Berhasil diupdate!'], 200);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'message' => $th->getMessage()], 500);
        }
    }

    public function storeLastRoute()
    {
        $currentRouteName = Route::currentRouteName();
        $allowedRoutes = ['user.accounts.settings', 'user.checkouts'];

        if (in_array($currentRouteName, $allowedRoutes)) {
            // Get the current request
            $request = request();

            // Store the route name
            $routeData = [
                'name' => $currentRouteName,
                'parameters' => []
            ];

            // If it's the checkout route, store the query parameters
            if ($currentRouteName === 'user.checkouts') {
                $routeData['parameters'] = [
                    'product' => $request->query('product'),
                    'variant' => $request->query('variant'),
                    'subVariant' => $request->query('subVariant'),
                    'qty' => $request->query('qty')
                ];
            }

            Session::put('last_route_address', $routeData);
        }
    }
}
