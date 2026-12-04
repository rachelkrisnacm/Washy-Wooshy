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
}