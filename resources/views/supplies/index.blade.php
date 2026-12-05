
@extends('layouts.panel')

@section('title', 'Supplies')

@section('content')
  <div class="page-head">
    <h1>Supplies</h1>
    <button type="button" class="btn primary"
      onclick="document.getElementById('createSupply').showModal()">
      + Tambah Supply
    </button>
  </div>

  <div class="card table-card">
    <table class="data">
      <thead>
        <tr>
          <th>Nama</th>
          <th>Stok</th>
          <th>Kapasitas</th>
          <th>Level</th>
          <th></th>
          <th></th>
        </tr>
      </thead>

      <tbody>
        @forelse ($supplies as $supply)
          @php
            $level = $supply->capacity > 0
              ? min(100, round(($supply->stock / $supply->capacity) * 100))
              : 0;
          @endphp

          <tr>
            <td>{{ $supply->name }}</td>
            <td>{{ $supply->stock }}</td>
            <td>{{ $supply->capacity }}</td>

            <td>
              <div class="bar mini">
                <div class="fill" style="--w: {{ $level }}%"></div>
              </div>
              <small>{{ $level }}%</small>
            </td>

            <td>
              <span class="badge {{ $level <= 20 ? 'pending' : 'finished' }}">
                {{ $level <= 20 ? 'Stok Rendah' : 'Tersedia' }}
              </span>
            </td>
            <td>
              <div class ="supply-actions">
                {{--TOMBOL HAPUS--}}
              <form method="POST" action="{{ route('supplies.destroy', $supply) }}"
                    onsubmit="return confirm('Hapus {{ $supply->name }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn sm danger">Hapus</button>
              </form>

                {{-- TOMBOL EDIT --}}
                <button type="button" class="btn sm"
                    onclick="document.getElementById('editSupply{{ $supply->id }}').showModal()">
                    Edit
                </button>       
</div>       
            </td>
          </tr>

        @empty
          <tr>
            <td colspan="5" class="empty">
              Belum ada supply.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- MODAL EDIT SUPPLY --}}
@foreach ($supplies as $supply)
    <dialog id="editSupply{{ $supply->id }}" class="create-modal">
        <form method="POST"
            action="{{ route('supplies.update', $supply) }}">

            @csrf
            @method('PUT')

            <h2>Edit Supply</h2>

            <label>Nama
                <input type="text" name="name"
                    value="{{ $supply->name }}" required>
            </label>

            <label>Stok
                <input type="number" name="stock"
                    min="0" value="{{ $supply->stock }}" required>
            </label>

            <label>Kapasitas
                <input type="number" name="capacity"
                    min="1" value="{{ $supply->capacity }}" required>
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

  {{-- MODAL TAMBAH SUPPLY --}}
  <x-create-modal id="createSupply" title="Tambah Supply"
    :action="route('supplies.store')">

    <label>Nama
      <input type="text" name="name"
        value="{{ old('name') }}" required>
    </label>

    <label>Stok
      <input type="number" name="stock"
        min="0" value="{{ old('stock') }}" required>
    </label>

    <label>Kapasitas
      <input type="number" name="capacity"
        min="1" value="{{ old('capacity') }}" required>
    </label>

  </x-create-modal>
@endsection
