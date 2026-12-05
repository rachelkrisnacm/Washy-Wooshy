<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('name')->get();

        return view('pricelist.index', compact('services'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'price_per_kg' => ['required', 'integer', 'min:0'],
        ]);

        Service::create($data);

        return redirect()->route('pricelist.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function update(Request $request, Service $service)
    {
    $data = $request->validate([
        'name'         => ['required', 'string', 'max:255'],
        'price_per_kg' => ['required', 'integer', 'min:0'],
    ]);

    $service->update($data);

    return redirect()->route('pricelist.index')
        ->with('success', 'Layanan berhasil diperbarui.');
    }
    
        public function destroy(Service $service)
    {
        // Layanan yang masih dipakai order tidak boleh dihapus
        if ($service->orders()->exists()) {
            return redirect()->route('pricelist.index')
                ->withErrors(['Layanan ini masih dipakai oleh order, sehingga tidak dapat dihapus.']);
        }

        $service->delete();

        return redirect()->route('pricelist.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }

}