@extends('layouts.panel')

@section('title', 'Orders')

@section('content')
  <div class="page-head">
    <h1>Orders</h1>
      <form method="GET" action="{{ route('orders.index') }}" class="orders-search">
      <input type="text" name="q" value="{{ $q }}" placeholder="Cari customer, layanan, ID, atau status">
      <button type="submit" class="btn">Cari</button>
      @if ($q !== '')
        <a href="{{ route('orders.index') }}" class="btn">Reset</a>
      @endif
    </form>
    <button type="button" class="btn primary" onclick="document.getElementById('createOrder').showModal()">+ Tambah Order</button>
  </div>
  <div class="card table-card">
    <table class="data">
      <thead>
        <tr>
          <th>ID</th><th>Customer</th><th>Layanan</th><th>Berat</th>
          <th>Total</th><th>Status</th><th>Bayar</th><th>Tanggal</th><th></th>
        </tr>
      </thead>
    <tbody>
      @forelse ($orders as $order)
        <tr>
          <td>{{ $order->id }}</td>

          <td>{{ $order->customer?->name ?? '-' }}</td>

          <td>{{ $order->service?->name ?? '-' }}</td>

          <td>{{ $order->weight }} kg</td>

          <td>
            Rp {{ number_format($order->weight * $order->service->price_per_kg, 0, ',', '.') }}
          </td>

          <td>{{ $order->status ?? '-' }}</td>

          <td>
            {{ $order->is_paid ? 'Lunas' : 'Belum Lunas' }}
          </td>

          <td>
            {{ $order->created_at?->format('d/m/Y') ?? '-' }}
          </td>

          <td>
            <div class="order-actions">
            <form method="POST" action="{{ route('orders.destroy', $order) }}"
                  onsubmit="return confirm('Hapus order #{{ $order->id }}?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn sm danger">Hapus</button>
            </form>

             {{-- TOMBOL EDIT --}}
        <button type="button" class="btn sm"
            onclick="document.getElementById('editOrder{{ $order->id }}').showModal()">
            Edit
        </button>

    </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="9" class="empty">
            {{ $q !== '' ? 'Tidak ada order yang cocok dengan "'.$q.'".' : 'Belum ada order.' }}
          </td>
        </tr>
      @endforelse
    </tbody>
    </table>
  </div>

  {{-- MODAL EDIT/UPDATE ORDER --}}
@foreach ($orders as $order)
    <dialog id="editOrder{{ $order->id }}" class="create-modal">
        <form method="POST"
            action="{{ route('orders.update', $order) }}">

            @csrf
            @method('PUT')

            <h2>Edit Order #{{ $order->id }}</h2>

            <label>Customer
                <select name="customer_id" required>
                    @foreach ($customers as $c)
                        <option value="{{ $c->id }}"
                            @selected($order->customer_id == $c->id)>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </label>

            <label>Layanan
                <select name="service_id" required>
                    @foreach ($services as $s)
                        <option value="{{ $s->id }}"
                            @selected($order->service_id == $s->id)>
                            {{ $s->name }} (Rp {{ number_format($s->price_per_kg, 0, ',', '.') }}/kg)
                        </option>
                    @endforeach
                </select>
            </label>

            <label>Berat (kg)
                <input type="number" name="weight"
                    step="0.1" min="0.1"
                    value="{{ $order->weight }}" required>
            </label>

            <label class="check">
                <input type="checkbox" name="is_paid" value="1"
                    @checked($order->is_paid)>
                Sudah dibayar
            </label>

            <div class="actions">
                <button type="button" class="btn"
                    onclick="this.closest('dialog').close()">
                    Batal
                </button>

                <button type="submit" class="btn primary">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </dialog>
@endforeach

  {{-- MODAL CREATE ORDER --}}
    <x-create-modal id="createOrder" title="Tambah Order" :action="route('orders.store')">
    <label>Customer
      <select name="customer_id" required>
        <option value="">-- Pilih customer --</option>
        @foreach ($customers as $c)
          <option value="{{ $c->id }}" @selected(old('customer_id') == $c->id)>{{ $c->name }}</option>
        @endforeach
      </select>
    </label>
    <label>Layanan
      <select name="service_id" required>
        <option value="">-- Pilih layanan --</option>
        @foreach ($services as $s)
          <option value="{{ $s->id }}" @selected(old('service_id') == $s->id)>{{ $s->name }} (Rp {{ number_format($s->price_per_kg, 0, ',', '.') }}/kg)</option>
        @endforeach
      </select>
    </label>
    <label>Berat (kg)
      <input type="number" name="weight" step="0.1" min="0.1" value="{{ old('weight') }}" required>
    </label>
    <label class="check">
      <input type="checkbox" name="is_paid" value="1" @checked(old('is_paid'))> Sudah dibayar
    </label>
  </x-create-modal>
    <style>
    .orders-search{display:flex;gap:8px;align-items:center;flex:1;max-width:420px;margin:0 16px}
    .orders-search input{flex:1;padding:9px 12px;border:1px solid #d1d5db;border-radius:8px;font:inherit}
  </style>
@endsection