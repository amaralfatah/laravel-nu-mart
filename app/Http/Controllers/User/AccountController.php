<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\user\AddressController;
use App\Services\CountryService;

class AccountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->storeLastRouteCart();


        return view('user.account.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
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

        $countries = CountryService::getCountries();
        usort($countries, function ($a, $b) {
            return strcmp($a['name']['common'], $b['name']['common']);
        });



        return view('user.account.edit', compact('countries'));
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

    public function accountSetting()
    {
        $this->storeLastRouteAddress();

        return view('user.account.account-setting');
    }

    public function editPassword()
    {
        return view('user.account.edit-password');
    }

    public function editBankAccount()
    {
        return view('user.account.edit-bank-account');
    }

    public function storeLastRouteCart()
    {
        // Simpan route terakhir
        app(CartController::class)->storeLastRoute();
    }

    public function storeLastRouteAddress()
    {
        // Simpan route terakhir
        app(AddressController::class)->storeLastRoute();
    }
}