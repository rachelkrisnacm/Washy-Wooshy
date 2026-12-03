@extends('layouts.panel')

@section('title', 'Orders')

@section('content')
  <div class="page-head">
    <h1>Orders</h1>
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
            <form method="POST" action="{{ route('orders.destroy', $order) }}"
                  onsubmit="return confirm('Hapus order #{{ $order->id }}?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn sm danger">Hapus</button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="9" class="empty">
            Belum ada order.
          </td>
        </tr>
      @endforelse
    </tbody>
    </table>
  </div>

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
@endsection