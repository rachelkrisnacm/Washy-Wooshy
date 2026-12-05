<?php

namespace App\Http\Controllers;

use App\Models\Supply;
use Illuminate\Http\Request;

class SupplyController extends Controller
{
    public function index()
    {
        $supplies = Supply::orderBy('name')->get();

        return view('supplies.index', compact('supplies'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'stock'    => ['required', 'integer', 'min:0'],
            'capacity' => ['required', 'integer', 'min:1', 'gte:stock'],
        ]);

        Supply::create($data);

        return redirect()->route('supplies.index')
            ->with('success', 'Supply berhasil ditambahkan.');
    }

    public function update(Request $request, Supply $supply)
    {
    $data = $request->validate([
        'name'     => ['required', 'string', 'max:255'],
        'stock'    => ['required', 'integer', 'min:0'],
        'capacity' => ['required', 'integer', 'min:1', 'gte:stock'],
    ]);

    $supply->update($data);

    return redirect()->route('supplies.index')
        ->with('success', 'Supply berhasil diperbarui.');
    }
    
    public function destroy(Supply $supply)
    {
        $supply->delete();

        return redirect()->route('supplies.index')
            ->with('success', 'Supply berhasil dihapus.');
    }

}