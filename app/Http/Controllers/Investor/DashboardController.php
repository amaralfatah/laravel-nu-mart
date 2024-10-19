<?php

namespace App\Http\Controllers\Investor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('investor.dashboard');
    }

    public function withdraw(Request $request)
    {
        //todo : store withdraw
    }

    public function salesReport(Request $request)
    {
        return view('investor.sales-report');
    }
}
