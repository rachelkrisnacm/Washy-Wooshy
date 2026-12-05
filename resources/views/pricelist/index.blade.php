@extends('layouts.panel')

@section('title', 'Pricelist')

@section('content')
  <div class="page-head">
    <h1>Pricelist</h1>
    <button type="button" class="btn primary" onclick="document.getElementById('createService').showModal()">+ Tambah Layanan</button>  </div>

  <div class="card table-card">
    <table class="data">
      <thead><tr><th>Layanan</th><th>Harga per kg</th><th></th></tr></thead>
      <tbody>
          @forelse ($services as $service)
              <tr>
                  <td>{{ $service->name }}</td>
                  <td>
                      Rp {{ number_format($service->price_per_kg, 0, ',', '.') }}
                  </td>
                  <td>
                    <form method="POST" action="{{ route('pricelist.destroy', $service) }}"
                            onsubmit="return confirm('Hapus layanan {{ $service->name }}?')">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="btn sm danger">Hapus</button>
                      </form>

                  </td>
              </tr>
          @empty
              <tr>
                  <td colspan="3" class="empty">Belum ada layanan.</td>
              </tr>
          @endforelse
      </tbody>
    </table>
  </div>

    <x-create-modal id="createService" title="Tambah Layanan" :action="route('pricelist.store')">
    <label>Nama Layanan
      <input type="text" name="name" value="{{ old('name') }}" required>
    </label>
    <label>Harga per kg (Rp)
      <input type="number" name="price_per_kg" min="0" value="{{ old('price_per_kg') }}" required>
    </label>
  </x-create-modal>
@endsection