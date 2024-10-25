<?php

namespace App\Http\Controllers\User\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Controllers\User\CartController;
use App\Services\PublicService;

class DashboardController extends Controller
{
    protected $PublicService;
    public function __construct(PublicService $PublicService) {
        $this->PublicService = $PublicService;
    }
    public function index()
    {
        $this->storeLastRoute();
        return view('user.index');
    }

    public function storeLastRoute()
    {
        app(CartController::class)->storeLastRoute();
    }
}
