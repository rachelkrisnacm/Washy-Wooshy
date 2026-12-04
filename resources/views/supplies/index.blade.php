@extends('layouts.panel')

@section('title', 'Supplies')

@section('content')
  <div class="page-head">
    <h1>Supplies</h1>
    <button type="button" class="btn primary" onclick="document.getElementById('createSupply').showModal()">+ Tambah Supply</button>  </div>

  <div class="card table-card">
    <table class="data">
      <thead><tr><th>Nama</th><th>Stok</th><th>Kapasitas</th><th>Level</th><th></th></tr></thead>
      <tbody>
          @forelse ($supplies as $supply)
              <tr>
                  <td>{{ $supply->name }}</td>

                  <td>{{ $supply->stock }}</td>

                  <td>{{ $supply->capacity }}</td>

                  <td>
                      {{ round(($supply->stock / $supply->capacity) * 100) }}%
                  </td>

                  <td></td>
              </tr>
          @empty
              <tr>
                  <td colspan="5" class="empty">Belum ada supply.</td>
              </tr>
          @endforelse
      </tbody>
    </table>
  </div>

    <x-create-modal id="createSupply" title="Tambah Supply" :action="route('supplies.store')">
    <label>Nama
      <input type="text" name="name" value="{{ old('name') }}" required>
    </label>
    <label>Stok
      <input type="number" name="stock" min="0" value="{{ old('stock') }}" required>
    </label>
    <label>Kapasitas
      <input type="number" name="capacity" min="1" value="{{ old('capacity') }}" required>
    </label>
  </x-create-modal>
@endsection