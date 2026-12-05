@extends('layouts.panel')

@section('title', 'Dashboard')

@section('content')
  <div class="title-row">
    <h1>Dashboard</h1>
    <p class="date" id="today"></p>
  </div>

  <div class="grid">
    <!-- KOLOM KIRI -->
    <section class="left">
      <div class="section-head">
        <h2>Orders</h2>
        <a href="{{ route('orders.index') }}" class="link">View All</a>
      </div>

      <div class="orders-wrap">
        <button type="button" class="add-order" aria-label="Tambah order" onclick="document.getElementById('createOrderDashboard').showModal()">
          <svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
        </button>

        <div class="orders-scroll" id="orderList">
          @foreach ($orders as $order)
            <article class="order-card">
              <div class="order-top">
                <span class="order-id">{{ $order->code }}</span>
                <span class="order-badge status-{{ $order->status }}">
                    {{ $order->status_label }}
                </span>              </div>
              <div class="order-info">
                <strong>{{ $order->customer?->name ?? '-' }}</strong>
                <span>{{ $order->service?->name ?? '-' }} &middot; {{ rtrim(rtrim(number_format($order->weight, 2, ',', '.'), '0'), ',') }} kg</span>
                <span>Rp {{ number_format($order->total, 0, ',', '.') }} &middot; {{ $order->is_paid ? 'Lunas' : 'Belum bayar' }}</span>
              </div>
              <button type="button" class="update update-status" onclick="document.getElementById('statusOrder{{ $order->id }}').showModal()">Update Status</button>
            </article>
          @endforeach

          {{-- Kartu kosong supaya minimal tetap ada 3 kartu --}}
          @for ($i = $orders->count(); $i < 3; $i++)
            <article class="order-card">
              <div class="order-top"><span class="order-id"></span></div>
              <p class="order-none">Belum ada pesanan</p>
              <button type="button" class="update update-status" disabled>Update Status</button>
            </article>
          @endfor
        </div>
      </div>

      <div class="stats">
        <div class="stats-money">
          <div class="card balance">
            <div class="card-head">
              <h3>Balance</h3>
              <form method="GET" action="{{ route('dashboard') }}">
                <select name="period" class="range" onchange="this.form.submit()">
                  @foreach ($periods as $value => $label)
                    <option value="{{ $value }}" @selected($period == $value)>{{ $label }}</option>
                  @endforeach
                </select>
              </form>
            </div>
            <div class="amount">
              <span class="value masked" id="balanceValue">Rp {{ number_format($balance, 0, ',', '.') }}</span>
              <button class="eye" data-target="balanceValue" aria-label="Tampilkan atau sembunyikan"><svg viewBox="0 0 24 24"><path d="M3 3l18 18"/><path d="M10.6 6.1A9.7 9.7 0 0 1 12 6c6 0 9.5 6 9.5 6a16 16 0 0 1-3 3.6"/><path d="M6.3 7.6A16 16 0 0 0 2.5 12S6 18 12 18a9.6 9.6 0 0 0 4-.9"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg></button>
            </div>
          </div>

          <div class="card unpaid">
            <div class="card-head">
              <h3>Unpaid Orders</h3>
              <form method="GET" action="{{ route('dashboard') }}">
                <select name="period" class="range plain" onchange="this.form.submit()">
                  @foreach ($periods as $value => $label)
                    <option value="{{ $value }}" @selected($period == $value)>{{ $label }}</option>
                  @endforeach
                </select>
              </form>
        </div>
        <div class="amount">
              <span class="value masked" id="unpaidValue">Rp {{ number_format($unpaidTotal, 0, ',', '.') }}</span>
              <button class="eye" data-target="unpaidValue" aria-label="Tampilkan atau sembunyikan"><svg viewBox="0 0 24 24"><path d="M3 3l18 18"/><path d="M10.6 6.1A9.7 9.7 0 0 1 12 6c6 0 9.5 6 9.5 6a16 16 0 0 1-3 3.6"/><path d="M6.3 7.6A16 16 0 0 0 2.5 12S6 18 12 18a9.6 9.6 0 0 0 4-.9"/><path d="M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg></button>
            </div>
          </div>
        </div>
        <div class="card order-status">
          <div class="status-row">
            <span class="status-icon grey"><svg viewBox="0 0 24 24"><path d="M10.3 3.9 2.4 18a2 2 0 0 0 1.7 3h15.8a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/></svg></span>
            <div><p>Pending Orders</p><strong>{{ $pendingCount }}</strong></div>
          </div>
          <div class="status-row">
            <span class="status-icon orange"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9.5"/><path d="M12 7v5l3 2"/></svg></span>
            <div><p>On Progress Orders</p><strong>{{ $progressCount }}</strong></div>
          </div>
          <div class="status-row">
            <span class="status-icon navy"><svg viewBox="0 0 24 24"><path d="M5 7h14l1 13H4z"/><path d="M9 10V6a3 3 0 0 1 6 0v4"/></svg></span>
            <div><p>Finished Orders</p><strong>{{ $finishedCount }}</strong></div>
          </div>
        </div>
      </div>
    </section>

    <!-- KOLOM KANAN -->
    <aside class="right">
      <div class="card supply">
        <div class="card-head">
          <h3>Supply List</h3>
          <a href="{{ route('supplies.index') }}" class="link small">Update</a>
        </div>

        <ul class="supply-list" id="supplyList">
          @forelse ($supplies as $supply)
            @php
              $level = $supply->capacity > 0
                ? min(100, round(($supply->stock / $supply->capacity) * 100))
                : 0;
            @endphp

            <li data-level="{{ $level }}"
                class="{{ $level <= 20 ? 'low' : '' }}">

              <div class="supply-top">
                <span>{{ $supply->name }}</span>
                <small>
                    {{ $supply->stock }}/{{ $supply->capacity }}

                    @if ($level <= 20)
                        <span class="stock-low">⚠ Stok Rendah</span>
                    @endif
                </small>              </div>

              <div class="bar">
                <div class="fill"></div>
              </div>

            </li>

          @empty
            <li>
              <p>Belum ada supply.</p>
              <small>Tambahkan supply melalui menu Supplies.</small>
            </li>
          @endforelse
        </ul>
      </div>

    <div class="customer-card">
        <div class="customer-card-header">
            <h2>Total Customer</h2>
                <form method="GET" action="{{ route('dashboard') }}">
        <select name="period" class="customer-period" onchange="this.form.submit()">
            @foreach ($periods as $value => $label)
                <option value="{{ $value }}" @selected($period == $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        </div>

        <div class="customer-total">
            {{ $totalCustomers }}
        </div>

        @php
            $chartBackground = $newPercent >= 100
                ? '#254b76'
                : ($newPercent <= 0
                    ? '#d5dfec'
                    : "conic-gradient(#254b76 0% {$newPercent}%, #d5dfec {$newPercent}% 100%)");
        @endphp

        <div class="customer-chart" style="background: {{ $chartBackground }};">
        </div>
        
        <div class="customer-legend">
            <div>
                <span class="legend-dot new"></span>
                <span>{{ $newCustomers }} new customers</span>
            </div>

            <div>
                <span class="legend-dot returning"></span>
                <span>{{ $returningCustomers }} returning customers</span>
            </div>
        </div>
    </div>
    </aside>
  </div>

  <x-create-modal id="createOrderDashboard" title="Tambah Order" :action="route('orders.store')">
    <input type="hidden" name="from" value="dashboard">
    <label>Customer
      <select name="customer_id" required>
        <option value="">-- Pilih customer --</option>
        @foreach ($customers as $c)
          <option value="{{ $c->id }}">{{ $c->name }}</option>
        @endforeach
      </select>
    </label>
    <label>Layanan
      <select name="service_id" required>
        <option value="">-- Pilih layanan --</option>
        @foreach ($services as $s)
          <option value="{{ $s->id }}">{{ $s->name }} (Rp {{ number_format($s->price_per_kg, 0, ',', '.') }}/kg)</option>
        @endforeach
      </select>
    </label>
    <label>Berat (kg)
      <input type="number" name="weight" step="0.1" min="0.1" required>
    </label>
    <label class="check">
      <input type="checkbox" name="is_paid" value="1"> Sudah dibayar
    </label>
  </x-create-modal>

  {{-- MODAL UPDATE STATUS (satu per order) --}}
  @foreach ($orders as $order)
    <dialog id="statusOrder{{ $order->id }}" class="create-modal">
      <form method="POST" action="{{ route('orders.status', $order) }}">
        @csrf
        @method('PATCH')
        <h2>Update Status {{ $order->code }}</h2>
        <p class="status-hint">Pilih status baru untuk order {{ $order->customer?->name ?? '' }}:</p>
        <div class="status-options">
          <button type="submit" name="status" value="pending" class="status-opt {{ $order->status === 'pending' ? 'current' : '' }}">Pending</button>
          <button type="submit" name="status" value="progress" class="status-opt {{ $order->status === 'progress' ? 'current' : '' }}">On Progress</button>
          <button type="submit" name="status" value="finished" class="status-opt {{ $order->status === 'finished' ? 'current' : '' }}">Finished</button>
        </div>
        <div class="actions">
          <button type="button" class="btn" onclick="this.closest('dialog').close()">Batal</button>
        </div>
      </form>
    </dialog>
  @endforeach

  <style>

  .stock-low {
      color: #dc2626;
      font-weight: 600;
  }
    .order-card .order-top{display:flex;justify-content:space-between;align-items:center;gap:8px}

    .order-card .order-badge {
        font-size: 11px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 999px;
    }

    .order-card .order-badge.status-finished {
        background: #dcfce7;
        color: #15803d;
    }

    .order-card .order-badge.status-progress {
        background: #ffedd5;
        color: #c2410c;
    }

.order-card .order-badge.status-pending {
    background: #fee2e2;
    color: #dc2626;
}    .order-card .order-info{display:flex;flex-direction:column;gap:2px;font-size:12px;margin:8px 0}
    .order-card .order-info strong{font-size:14px}
    .order-card button.update-status{background:#3b4a7a;color:#fff;border:0;border-radius:8px;padding:8px 16px;font-weight:600;font-size:13px;text-decoration:none;cursor:pointer}
    .order-card button.update-status:hover{background:#2c3a63}
    .order-card button.update-status:disabled{background:#d1d5db;color:#fff;cursor:not-allowed}
    .status-hint{margin:0 0 12px;font-size:13px;color:#6b7280}
    .status-options{display:flex;flex-direction:column;gap:8px}
    .status-opt{padding:11px;border:1px solid #d1d5db;border-radius:8px;background:#fff;font:inherit;font-weight:600;cursor:pointer}
    .status-opt:hover{background:#eef2ff;border-color:#3b4a7a}
    .status-opt.current{background:#3b4a7a;color:#fff;border-color:#3b4a7a}
    .card-head form{margin:0}

    .card select.range{
      -webkit-appearance:none;
      appearance:none;
      background-color:transparent;  
      border:0;
      outline:0;
      box-shadow:none;
      margin:0;
      padding:0 18px 0 0;          
      font:inherit;
      font-size:13px;
      font-weight:600;
      cursor:pointer;
      text-align:right;
      background-repeat:no-repeat;
      background-position:right center;
      background-size:12px;
    }
    .card.balance select.range{
      color:rgba(255,255,255,.9);
      background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23ffffff' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
    }

    .card.unpaid select.range{
      color:#1f3a63;
      background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%231f3a63' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
    }
    .card select.range option{
      color:#0f1b3d;
      background:#fff;
    }
    .card select.range:focus,
    .card select.range:focus-visible{
      outline:none;
      box-shadow:none;
    }

    .customer .customer-total {
        font-size: 28px;
        font-weight: 600;
        margin-bottom: 16px;
    }

    .customer .pie {
        background: conic-gradient(
            #254b76 0% var(--new-percent),
            #d5dfec var(--new-percent) 100%
        );
    }

    .customer .legend {
        text-align: center;
        line-height: 1.8;
    }
  </style>
@endsection

@push('scripts')
  <script src="{{ asset('js/dashboard.js') }}"></script>
@endpush