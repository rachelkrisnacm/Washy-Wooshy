<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use App\Models\Supply;
use Illuminate\Http\Request; 

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $periods = [
            '7'  => '7 Hari Terakhir',
            '30' => '30 Hari Terakhir',
            '90' => '90 Hari Terakhir',
        ];

        $period = $request->query('period', '7');
        if (! array_key_exists($period, $periods)) {
            $period = '7';
        }

        $start = now()->subDays((int) $period - 1)->startOfDay();
        $periodOrders = Order::where('created_at', '>=', $start);
        $balance = (clone $periodOrders)->where('is_paid', true)->sum('total');

        $unpaidCount = (clone $periodOrders)->where('is_paid', false)->count();
        $unpaidTotal = (clone $periodOrders)->where('is_paid', false)->sum('total');

        $activeCustomers = Customer::whereHas('orders', function ($query) use ($start) {
            $query->where('created_at', '>=', $start);
        });

        $newCustomers = (clone $activeCustomers)
            ->whereDoesntHave('orders', function ($query) use ($start) {
                $query->where('created_at', '<', $start);
            })
            ->count();

        $returningCustomers = (clone $activeCustomers)
            ->whereHas('orders', function ($query) use ($start) {
                $query->where('created_at', '<', $start);
            })
            ->count();

        $totalCustomers = $newCustomers + $returningCustomers;

        $newPercent = $totalCustomers > 0
            ? round(($newCustomers / $totalCustomers) * 100, 1)
            : 0;

        $activeCustomers = Customer::whereHas('orders', function ($query) use ($start) {
            $query->where('created_at', '>=', $start);
        });

        $newCustomers = (clone $activeCustomers)
            ->whereDoesntHave('orders', function ($query) use ($start) {
                $query->where('created_at', '<', $start);
            })
            ->count();

        $returningCustomers = (clone $activeCustomers)
            ->whereHas('orders', function ($query) use ($start) {
                $query->where('created_at', '<', $start);
            })
            ->count();

        $totalCustomers = $newCustomers + $returningCustomers;

        $newPercent = $totalCustomers > 0
            ? round(($newCustomers / $totalCustomers) * 100, 1)
            : 0;

        return view('dashboard', [
            'orders'        => Order::with(['customer', 'service'])->latest()->take(10)->get(),
            'customers'     => Customer::orderBy('name')->get(),
            'services'      => Service::orderBy('name')->get(),
            'supplies'      => Supply::orderBy('name')->get(),
            'pendingCount'  => Order::where('status', 'pending')->count(),
            'progressCount' => Order::where('status', 'progress')->count(),
            'finishedCount' => Order::where('status', 'finished')->count(),

            'periods'     => $periods,
            'period'      => $period,
            'balance'     => $balance,
            'unpaidCount' => $unpaidCount,
            'unpaidTotal' => $unpaidTotal,

            'totalCustomers'     => $totalCustomers,
            'newCustomers'       => $newCustomers,
            'returningCustomers' => $returningCustomers,
            'newPercent'         => $newPercent,

            'totalCustomers'     => $totalCustomers,
            'newCustomers'       => $newCustomers,
            'returningCustomers' => $returningCustomers,
            'newPercent'         => $newPercent,
        ]);
    }
}