@extends('layouts.app')

@section('content')
<style>
    /* ====== Warna & komponen utama ====== */
    .pill-beranda{background:#6f7f86;color:#fff;border-radius:12px}
    .wrap-card{border-radius:14px}
    .title-pill{background:#6f7f86;color:#fff;border-radius:12px}
    .table thead th{background:#6f7f86;color:#fff;border-color:#6f7f86}
    .table tbody tr{transition:background-color .15s ease}
    .table tbody tr:hover{background:#fafafa}

    /* Tombol */
    .btn-kembali{background:#6f7f86;border-color:#6f7f86;color:#fff;border-radius:10px}
    .btn-kembali:hover{filter:brightness(1.05);color:#fff}

    .btn-tambah{background:#6f7f86;border-color:#6f7f86;color:#fff;border-radius:10px;padding:.55rem 1rem}
    .btn-tambah:hover{filter:brightness(1.05);color:#fff}
    .btn-tambah i{margin-right:.35rem}

    .btn-edit{background:#28a745;border-color:#28a745;color:#fff;border-radius:10px}
    .btn-edit:hover,.btn-edit:focus,.btn-edit:active{background:#21913c;border-color:#1e7e34;color:#fff}

    .btn-hapus{background:#e05252;border-color:#e05252;color:#fff;border-radius:10px}
    .btn-hapus:hover{filter:brightness(0.95);color:#fff}

    /* Kolom supaya mirip screenshot */
    th, td{vertical-align:top}
    th[style*="width:60px"]{text-align:center}
    /* KEMBALI – abu-abu solid, stabil di semua state */
.btn-kembali{
  background-color:#6f7f86 !important;
  border-color:#6f7f86 !important;
  color:#fff !important;
  border-radius:10px;
}
.btn-kembali:hover,
.btn-kembali:focus,
.btn-kembali:active,
.btn-kembali:disabled{
  background-color:#626f76 !important; /* sedikit lebih gelap */
  border-color:#626f76 !important;
  color:#fff !important;
}

/* HAPUS – outline merah; saat hover jadi merah solid */
.btn-hapus{
  background-color:#ffffff !important;
  border:1.5px solid #e05252 !important;
  color:#e05252 !important;
  border-radius:10px;
}
.btn-hapus:hover,
.btn-hapus:focus,
.btn-hapus:active{
  background-color:#e05252 !important;
  border-color:#e05252 !important;
  color:#ffffff !important;            /* teks & ikon tetap terlihat */
}
.btn-hapus{
  background-color:#e05252 !important;
  border-color:#e05252 !important;
  color:#fff !important;
  border-radius:10px;
}
.btn-hapus:hover,
.btn-hapus:focus,
.btn-hapus:active{
  background-color:#cc4747 !important;
  border-color:#cc4747 !important;
  color:#fff !important;
}
    /* warna & shape mengikuti screenshot */
    .pill-header      { background:#7a858a; color:#fff; border-radius:10px; }
    .section-title    { background:#7a858a; color:#fff; border-radius:10px; }
    .card-shell       { border-radius:14px; }
    .table thead th   { background:#6d7a80; color:#fff; border-color:#6d7a80; }
    .btn-plus         { background:#6d7a80; color:#fff; border-radius:8px; }
    .btn-plus:hover   { filter: brightness(1.05); color:#fff; }
    .btn-back         { background:#6d7a80; color:#fff; border-radius:8px; }
    .btn-back:hover   { filter: brightness(1.05); color:#fff; }
    .btn-edit         { background:#28a745; color:#fff; border-radius:8px; }
    .btn-edit:hover   { filter: brightness(1.05); color:#fff; }
    .btn-delete       { border-radius:8px; }

    /* sentuhan halus */
    .table tbody tr   { transition: background-color .15s ease; }
    .table tbody tr:hover { background:#fafafa; }
    /* tombol Edit hijau stabil (tidak "hilang" saat hover) */
.btn-edit{
  background-color:#28a745 !important;
  border-color:#28a745 !important;
  color:#fff !important;
  border-radius:8px;
}
.btn-edit:hover,
.btn-edit:focus,
.btn-edit:active,
.btn-edit:disabled{
  background-color:#218838 !important; /* sedikit lebih gelap saat hover */
  border-color:#1e7e34 !important;
  color:#fff !important;
}

/* opsional: samakan juga tombol lain biar konsisten */
.btn-plus, .btn-back{
  background-color:#6d7a80 !important;
  border-color:#6d7a80 !important;
  color:#fff !important;
  border-radius:8px;
}
.btn-plus:hover, .btn-back:hover{
  background-color:#5e6a70 !important;
  border-color:#5a656a !important;
  color:#fff !important;
}
/* Bungkus pagination */
.pager-wrap nav {
  display: flex;
  justify-content: flex-end; /* kanan */
  margin-top: 10px;
}

/* Hilangkan teks "Showing x to y of z results" */
.pager-wrap nav > div:first-child {
  display: none !important;
}

/* Styling tombol pagination */
.pager-wrap .pagination {
  display: flex;
  gap: 6px;
  margin: 0;
}

.pager-wrap .page-link {
  color: #6f7f86;
  border: 1px solid #dee2e6;
  border-radius: 6px;
  padding: 6px 14px;
  font-size: 0.9rem;
  font-weight: 500;
  background: #fff;
  transition: all 0.2s ease;
}

.pager-wrap .page-link:hover {
  background-color: #6f7f86;
  color: #fff;
  border-color: #6f7f86;
}

.pager-wrap .page-item.active .page-link {
  background-color: #6f7f86;
  border-color: #6f7f86;
  color: #fff;
  font-weight: 600;
}

.pager-wrap .page-item.disabled .page-link {
  color: #adb5bd;
  background-color: #f8f9fa;
  border-color: #dee2e6;
  cursor: not-allowed;
}

.pager-wrap svg {
  width: 14px;
  height: 14px;
}
</style>

<div class="container">

    {{-- Pill "Beranda" --}}
    <div class="mb-4">
        <div class="card shadow-sm border-0 p-3 pill-beranda">
            <h6 class="m-0">
                <i class="bi bi-house-door-fill"></i>
                <strong> Beranda</strong>
            </h6>
        </div>
    </div>

    {{-- Kartu utama --}}
    <div class="card border-0 shadow-sm p-4 wrap-card">
        {{-- Judul tengah + tombol tambah di kanan --}}
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="flex-grow-1 d-flex justify-content-center">
                <div class="px-4 py-2 title-pill text-center" style="min-width:330px;">
                    <strong>Daftar Bank CV</strong>
                </div>
            </div>
            <button class="btn btn-tambah ms-3" data-bs-toggle="modal" data-bs-target="#modalCreate">
                <i class="bi bi-plus-lg"></i> Tambah
            </button>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Tabel --}}
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th style="width:60px;">No</th>
                        <th style="width:170px;">Bank<br> Name</th>
                        <th style="width:170px;">Account No.</th>
                        <th style="width:190px;">Account<br> Name</th>
                        <th style="width:110px;">SWIFT<br> Code</th>
                        <th>Bank Address</th>
                        <th style="width:210px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $i => $row)
                        <tr>
                            <td>{{ $items->firstItem() + $i }}</td>
                            <td>{!! nl2br(e($row->bank_name)) !!}</td>
                            <td>{{ $row->account_no }}</td>
                            <td>{{ $row->account_name }}</td>
                            <td>{{ $row->swift_code ?? '-' }}</td>
                            <td>{!! nl2br(e($row->bank_address)) !!}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-edit btn-sm"
                                        data-bs-toggle="modal" data-bs-target="#modalEdit"
                                        data-id="{{ $row->id }}"
                                        data-bank_name="{{ $row->bank_name }}"
                                        data-account_no="{{ $row->account_no }}"
                                        data-account_name="{{ $row->account_name }}"
                                        data-swift_code="{{ $row->swift_code }}"
                                        data-bank_address="{{ $row->bank_address }}">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                    <button class="btn btn-hapus btn-sm btn-delete"
                                        data-bs-toggle="modal" data-bs-target="#modalDelete"
                                        data-id="{{ $row->id }}"
                                        data-name="{{ $row->bank_name }}">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4 pager-wrap text-end">
          {{ $items->links('pagination::bootstrap-5') }}
        </div>
        <div class="mt-3">
                    <a href="{{ route('home') }}" class="btn btn-back">
                        <i class="bi bi-arrow-left-short"></i> Kembali
                    </a>
        </div>
    </div>
</div>

{{-- ================= MODALS (tetap sama) ================= --}}

{{-- CREATE --}}
<div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius:14px;">
      <form action="{{ route('bankcv.store') }}" method="POST">
        @csrf
        <input type="hidden" name="modal_source" value="create">
        <div class="modal-header" style="background:#6f7f86;color:#fff;">
          <h6 class="modal-title">Bank CV</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row g-3 p-4">
          <div class="col-md-6">
            <label class="form-label">Bank Name</label>
            <input name="bank_name" class="form-control" placeholder="Masukkan Nama Bank CV" value="{{ old('bank_name') }}" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Bank Address</label>
            <input name="bank_address" class="form-control" placeholder="Masukkan Alamat Bank CV" value="{{ old('bank_address') }}">
          </div>
          <div class="col-md-6">
            <label class="form-label">Account No.</label>
            <input name="account_no" class="form-control" placeholder="Masukkan Nomor Account Bank CV" value="{{ old('account_no') }}" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">SWIFT Code</label>
            <input name="swift_code" class="form-control" placeholder="Masukkan SWIFT Code Bank CV" value="{{ old('swift_code') }}">
          </div>
          <div class="col-md-12">
            <label class="form-label">Account Name</label>
            <input name="account_name" class="form-control" placeholder="Masukkan Nama Account Bank CV" value="{{ old('account_name') }}" required>
          </div>

          @if($errors->any() && old('modal_source')==='create')
            <div class="col-12">
              <div class="alert alert-danger mb-0">
                <strong>Periksa kembali:</strong>
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
              </div>
            </div>
          @endif
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button class="btn btn-primary"><i class="bi bi-save2"></i> Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- EDIT --}}
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius:14px;">
      <form id="formEdit" method="POST">
        @csrf @method('PUT')
        <input type="hidden" name="modal_source" value="edit">
        <div class="modal-header" style="background:#6f7f86;color:#fff;">
          <h6 class="modal-title">Edit Bank CV</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row g-3 p-4">
          <div class="col-md-6">
            <label class="form-label">Bank Name</label>
            <input id="edit_bank_name" name="bank_name" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Bank Address</label>
            <input id="edit_bank_address" name="bank_address" class="form-control">
          </div>
          <div class="col-md-6">
            <label class="form-label">Account No.</label>
            <input id="edit_account_no" name="account_no" class="form-control" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">SWIFT Code</label>
            <input id="edit_swift_code" name="swift_code" class="form-control">
          </div>
          <div class="col-md-12">
            <label class="form-label">Account Name</label>
            <input id="edit_account_name" name="account_name" class="form-control" required>
          </div>

          @if($errors->any() && old('modal_source')==='edit')
            <div class="col-12">
              <div class="alert alert-danger mb-0">
                <strong>Periksa kembali:</strong>
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
              </div>
            </div>
          @endif
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button class="btn btn-primary"><i class="bi bi-save2"></i> Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- DELETE --}}
<div class="modal fade" id="modalDelete" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:14px;">
      <form id="formDelete" method="POST">
        @csrf @method('DELETE')
        <div class="modal-header" style="background:#6f7f86;color:#fff;">
          <h6 class="modal-title">Hapus Bank CV</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-4">
          Yakin menghapus: <strong id="del_name">-</strong> ?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button class="btn btn-danger"><i class="bi bi-trash"></i> Hapus</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- JS untuk isi modal + reopen saat error --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
  const editBtns = document.querySelectorAll('.btn-edit');
  const delBtns  = document.querySelectorAll('.btn-delete');

  const formEdit   = document.getElementById('formEdit');
  const formDelete = document.getElementById('formDelete');

  editBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      formEdit.action = "{{ url('bankcv') }}/" + btn.dataset.id;
      document.getElementById('edit_bank_name').value    = btn.dataset.bank_name || '';
      document.getElementById('edit_account_no').value   = btn.dataset.account_no || '';
      document.getElementById('edit_account_name').value = btn.dataset.account_name || '';
      document.getElementById('edit_swift_code').value   = btn.dataset.swift_code || '';
      document.getElementById('edit_bank_address').value = btn.dataset.bank_address || '';
    });
  });

  delBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      formDelete.action = "{{ url('bankcv') }}/" + btn.dataset.id;
      document.getElementById('del_name').textContent = btn.dataset.name || '';
    });
  });

  @if($errors->any())
    @if(old('modal_source')==='create')
      new bootstrap.Modal(document.getElementById('modalCreate')).show();
    @elseif(old('modal_source')==='edit')
      new bootstrap.Modal(document.getElementById('modalEdit')).show();
    @endif
  @endif
});
</script>
@endsection
