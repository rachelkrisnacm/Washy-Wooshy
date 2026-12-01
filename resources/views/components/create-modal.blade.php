@props(['id', 'title', 'action'])

<dialog id="{{ $id }}" class="create-modal">
  <form method="POST" action="{{ $action }}">
    @csrf
    <h2>{{ $title }}</h2>
    {{ $slot }}
    <div class="actions">
      <button type="button" class="btn" onclick="this.closest('dialog').close()">Batal</button>
      <button type="submit" class="btn primary">Simpan</button>
    </div>
  </form>
</dialog>

<style>
  .create-modal{border:0;border-radius:14px;padding:24px;width:min(420px,92vw);box-shadow:0 20px 50px rgba(0,0,0,.2)}
  .create-modal::backdrop{background:rgba(0,0,0,.4)}
  .create-modal h2{margin:0 0 16px;font-size:18px}
  .create-modal label{display:block;margin-bottom:12px;font-size:13px;font-weight:600}
  .create-modal input,.create-modal select,.create-modal textarea{display:block;width:100%;margin-top:4px;padding:9px 11px;border:1px solid #d1d5db;border-radius:8px;font:inherit;box-sizing:border-box}
  .create-modal .check{display:flex;gap:8px;align-items:center}
  .create-modal .check input{width:auto;margin:0}
  .create-modal .actions{display:flex;justify-content:flex-end;gap:8px;margin-top:16px}
</style>