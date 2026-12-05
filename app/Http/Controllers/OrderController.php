<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Hanya untuk mengisi dropdown di form "Tambah Order"
     public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $orders = Order::with(['customer', 'service'])
            ->when($q !== '', function ($query) use ($q) {

            $id = ltrim(ltrim($q, '#'), '0');

                $query->where(function ($w) use ($q, $id) {

                $w->whereHas('customer', function ($c) use ($q) {
                        $c->where('name', 'like', "%{$q}%");
                    })
                    ->orWhereHas('service', function ($s) use ($q) {
                        $s->where('name', 'like', "%{$q}%");
                    })
                    ->orWhere('status', 'like', "%{$q}%");

                    if ($id !== '' && ctype_digit($id)) {
                        $w->orWhere('id', (int) $id);
                    }
                });
            })
            ->latest()
            ->get();

        return view('orders.index', [
            'customers' => Customer::orderBy('name')->get(),
            'services'  => Service::orderBy('name')->get(),
            'orders'    => $orders,
            'q'         => $q,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'service_id'  => ['required', 'exists:services,id'],
            'weight'      => ['required', 'numeric', 'min:0.1'],
            'is_paid'     => ['nullable', 'boolean'],
        ]);

        $service = Service::findOrFail($data['service_id']);

        Order::create([
            'customer_id' => $data['customer_id'],
            'service_id'  => $data['service_id'],
            'weight'      => $data['weight'],
            'total'       => (int) round(
                $data['weight'] * $service->price_per_kg
            ),
            'status'      => 'pending',
            'is_paid'     => $request->boolean('is_paid'),
        ]);

        return redirect()->route('orders.index')
            ->with('success', 'Order berhasil ditambahkan.');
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
            'total'       => (int) round(
                $data['weight'] * $service->price_per_kg
            ),
            'is_paid'     => $request->boolean('is_paid'),
        ]);

        return redirect()->route('orders.index')
            ->with('success', 'Order berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => [
                'required',
                'in:pending,progress,finished',
            ],
        ]);

        $order->update([
            'status' => $data['status'],
        ]);

        return redirect()->back()->with(
            'success',
            'Status order ' . $order->code .
            ' diubah menjadi ' . $order->status_label . '.'
        );
    }

    // Menghapus order
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Order berhasil dihapus.');
            
    }
}