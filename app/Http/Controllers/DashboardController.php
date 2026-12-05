<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use App\Models\Supply;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'orders'    => Order::with(['customer', 'service'])->latest()->take(10)->get(),
            'customers' => Customer::orderBy('name')->get(),
            'services'  => Service::orderBy('name')->get(),
            'supplies'  => Supply::orderBy('name')->get(),
        ]);
    }
}