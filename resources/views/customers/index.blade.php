
@extends('layouts.panel')

@section('title', 'Customers')

@section('content')
  <div class="page-head">
    <h1>Customers</h1>
    <button type="button" class="btn primary"
      onclick="document.getElementById('createCustomer').showModal()">
      + Tambah Customer
    </button>
  </div>

  <div class="card table-card">
    <table class="data">
      <thead>
        <tr>
          <th>Nama</th>
          <th>No. HP</th>
          <th>Alamat</th>
          <th>Jumlah order</th>
          <th></th>
        </tr>
      </thead>

      <tbody>
        @forelse ($customers as $customer)
          <tr>
            <td>{{ $customer->name }}</td>
            <td>{{ $customer->phone }}</td>
            <td>{{ $customer->address ?? '-' }}</td>
            <td>{{ $customer->orders_count }}</td>
            <td>
              <div class="customer-actions">

                {{-- TOMBOL HAPUS --}}
                <form method="POST"
                  action="{{ route('customers.destroy', $customer) }}"
                  onsubmit="return confirm('Hapus {{ $customer->name }}?')">
                  @csrf
                  @method('DELETE')

                  <button type="submit" class="btn sm danger">
                    Hapus
                  </button>
                </form>

                {{-- TOMBOL EDIT --}}
                <button type="button" class="btn sm"
                  onclick="document.getElementById('editCustomer{{ $customer->id }}').showModal()">
                  Edit
                </button>

              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="empty">
              Belum ada customer.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- MODAL EDIT CUSTOMER --}}
  @foreach ($customers as $customer)
    <dialog id="editCustomer{{ $customer->id }}" class="create-modal">
      <form method="POST"
        action="{{ route('customers.update', $customer) }}">

        @csrf
        @method('PUT')

        <h2>Edit Customer</h2>

        <label>Nama
          <input type="text" name="name"
            value="{{ $customer->name }}" required>
        </label>

        <label>No. HP
          <input type="text" name="phone"
            value="{{ $customer->phone }}" required>
        </label>

        <label>Alamat
          <textarea name="address" rows="3">{{ $customer->address }}</textarea>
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

  {{-- MODAL TAMBAH CUSTOMER --}}
  <x-create-modal id="createCustomer" title="Tambah Customer"
    :action="route('customers.store')">

    <label>Nama
      <input type="text" name="name" value="{{ old('name') }}" required>
    </label>

    <label>No. HP
      <input type="text" name="phone" value="{{ old('phone') }}" required>
    </label>

    <label>Alamat
      <textarea name="address" rows="3">{{ old('address') }}</textarea>
    </label>

  </x-create-modal>
@endsection
