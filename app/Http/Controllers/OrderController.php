<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Hanya untuk mengisi dropdown di form "Tambah Order"
    public function index()
    {
        return view('orders.index', [
            'customers' => Customer::orderBy('name')->get(),
            'services'  => Service::orderBy('name')->get(),
            'orders'    => Order::with(['customer', 'service'])
                            ->latest()
                            ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'service_id'  => ['required', 'exists:services,id'],
            'weight'      => ['required', 'numeric', 'min:0.1'],
            'is_paid'     => ['nullable', 'boolean'],
            'from'        => ['nullable', 'in:dashboard'],
        ]);

        $service = Service::findOrFail($data['service_id']);

        Order::create([
            'customer_id' => $data['customer_id'],
            'service_id'  => $data['service_id'],
            'weight'      => $data['weight'],
            'total'       => (int) round($data['weight'] * $service->price_per_kg),
            'status'      => 'pending',
            'is_paid'     => $request->boolean('is_paid'),
        ]);

        $route = ($data['from'] ?? null) === 'dashboard' ? 'dashboard' : 'orders.index';

        return redirect()->route($route)->with('success', 'Order berhasil ditambahkan.');
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'service_id'  => ['required', 'exists:services,id'],
            'weight'      => ['required', 'numeric', 'min:0.1'],
            'is_paid'     => ['nullable', 'boolean'],
        ]);

        $service = Service::findOrFail($data['service_id']);

        $order->update([
            'customer_id' => $data['customer_id'],
            'service_id'  => $data['service_id'],
            'weight'      => $data['weight'],
            'total'       => (int) round($data['weight'] * $service->price_per_kg),
            'is_paid'     => $request->boolean('is_paid'),
        ]);

        return redirect()->route('orders.index')
            ->with('success', 'Order berhasil diperbarui.');
    }

    // Update status order (dipakai tombol "Update Status" di dashboard)
    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,progress,finished'],
        ]);

        $order->update(['status' => $data['status']]);

        return redirect()->back()
            ->with('success', 'Status order ' . $order->code . ' diubah menjadi ' . $order->status_label . '.');
    }

    // delete order
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Order berhasil dihapus.');
    }
}