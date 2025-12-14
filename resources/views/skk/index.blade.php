{{-- resources/views/skk/index.blade.php --}}
@extends('layouts.app')

@section('content')
<style>
  .header-pill {
    background: #6f7f86;
    color: #fff;
    border-radius: 12px;
    padding: 0.6rem 1rem;
    font-weight: 600;
  }
.pill {background:#6f7f86;color:#fff;border-radius:12px}
  .title {background:#6f7f86;color:#fff;border-radius:12px}
  .table thead th{background:#6f7f86;color:#fff}
  .btn-primary-soft{background:#6f7f86;color:#fff;border-radius:10px}
  .btn-view{background:#0d6efd;color:#fff;border-radius:8px}
  .btn-edit{background:#28a745;color:#fff;border-radius:8px}
  .btn-del{background:#dc3545;color:#fff;border-radius:8px}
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
 
  .btn-main {
    background: #6f7f86;
    color: #fff;
    border-radius: 10px;
    transition: 0.3s;
  }
  .btn-main:hover {
    background: #5d6d74;
    color: #fff;
  }
  .btn-edit {
    background: #28a745;
    color: #fff;
    border-radius: 8px;
  }
  .btn-edit:hover {
    background: #218838;
    color: #fff;
  }
  .btn-del {
    background: #dc3545;
    color: #fff;
    border-radius: 8px;
  }
  .btn-del:hover {
    background: #c82333;
    color: #fff;
  }
  .btn-prod {
    background: #0d6efd;
    color: #fff;
    border-radius: 8px;
  }
  .btn-prod:hover {
    background: #0b5ed7;
  }
  .btn-print {
  background: #6f7f86;
  border-color: #6f7f86;
  color: #fff;
  border-radius: 10px;
}
.btn-print:hover {
  filter: brightness(1.05);
  color: #fff;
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
/* Warna dasar tema */
:root {
  --color-primary: #6f7f86;
  --color-success: #28a745;
  --color-danger: #e05252;
  --color-warning: #f0ad4e;
}

/* Tombol umum */
.btn-sm {
  border-radius: 8px;
  padding: .3rem .6rem;
}

/* Tombol Produk */
.btn-prod {
  background-color: var(--color-primary) !important;
  border-color: var(--color-primary) !important;
  color: #fff !important;
}
.btn-prod:hover {
  background-color: #5d6b72 !important;
  border-color: #5d6b72 !important;
}

/* Tombol Edit */
.btn-edit {
  background-color: var(--color-success) !important;
  border-color: var(--color-success) !important;
  color: #fff !important;
}
.btn-edit:hover {
  background-color: #218838 !important;
  border-color: #1e7e34 !important;
}

/* Tombol Print */
.btn-print {
  background-color: var(--color-warning) !important;
  border-color: var(--color-warning) !important;
  color: #fff !important;
}
.btn-print:hover {
  background-color: #ec9c21 !important;
  border-color: #ec9c21 !important;
}

/* Tombol Delete */
.btn-del {
  background-color: var(--color-danger) !important;
  border-color: var(--color-danger) !important;
  color: #fff !important;
}
.btn-del:hover {
  background-color: #c13f3f !important;
  border-color: #c13f3f !important;
}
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
  .btn-view  { background:#0d6efd; color:#fff; border-radius:8px; }
  .btn-prod  { background:#6f42c1; color:#fff; border-radius:8px; }
  .btn-print { background:#20c997; color:#fff; border-radius:8px; }
  .btn-edit  { background:#28a745; color:#fff; border-radius:8px; }
  .btn-del   { background:#dc3545; color:#fff; border-radius:8px; }

  .btn-view:hover,
  .btn-prod:hover,
  .btn-print:hover,
  .btn-edit:hover,
  .btn-del:hover {
    opacity: 0.85;
    transform: scale(1.05);
    transition: all .15s ease-in-out;
  }
  :root {
  --color-primary: #6f7f86;
  --color-info: #0d6efd;
  --color-success: #28a745;
  --color-warning: #f0ad4e;
  --color-danger: #e05252;
}

/* tombol kecil seragam */
.btn-sm {
  border-radius: 8px;
  padding: .3rem .6rem;
  color: #fff !important;
}

/* View (Lihat Detail) */
.btn-view {
  background-color: var(--color-info) !important;
  border-color: var(--color-info) !important;
}
.btn-view:hover {
  background-color: #0b5ed7 !important;
  border-color: #0a58ca !important;
}

/* Produk */
.btn-prod {
  background-color: var(--color-primary) !important;
  border-color: var(--color-primary) !important;
}
.btn-prod:hover {
  background-color: #5d6b72 !important;
  border-color: #5d6b72 !important;
}

/* Print */
.btn-print {
  background-color: var(--color-warning) !important;
  border-color: var(--color-warning) !important;
}
.btn-print:hover {
  background-color: #ec9c21 !important;
  border-color: #ec9c21 !important;
}

/* Edit */
.btn-edit {
  background-color: var(--color-success) !important;
  border-color: var(--color-success) !important;
}
.btn-edit:hover {
  background-color: #218838 !important;
  border-color: #1e7e34 !important;
}

/* Delete */
.btn-del {
  background-color: var(--color-danger) !important;
  border-color: var(--color-danger) !important;
}
.btn-del:hover {
  background-color: #c13f3f !important;
  border-color: #c13f3f !important;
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
  {{-- Header --}}
  <div class="header-pill mb-3">
    <i class="bi bi-file-earmark-text"></i> Surat Kontrak Kerja
  </div>


  <div class="card border-0 shadow-sm p-4">

      <div class="flex-grow-1 d-flex justify-content-center">
        <div class="px-4 py-2 title text-center" style="min-width:330px;">
          <strong>Data Surat Kontrak Kerja</strong>
        </div>
      </div>



    {{-- Tombol Tambah --}}
    <div class="text-end mb-3">
      <button class="btn btn-main" data-bs-toggle="modal" data-bs-target="#modalCreate">
        <i class="bi bi-plus-lg"></i> Tambah
      </button>
    </div>
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <div class="table-responsive">
      <table class="table table-bordered align-middle text-center">
        <thead class="table-secondary">
          <tr>
            <th>No</th>
            <th>Nama Supplier</th>
            <th>Tanggal SKK</th>
            <th>Batas Waktu Produksi</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($items as $i => $row)
            <tr>
              <td>{{ $items->firstItem() + $i }}</td>
              <td>{{ $row->supplier->nama_supplier ?? '-' }}</td>
              <td>{{ $row->tanggal_skk ? \Carbon\Carbon::parse($row->tanggal_skk)->format('d/m/Y') : '-' }}</td>
              <td>{{ $row->batas_waktu_produksi ? \Carbon\Carbon::parse($row->batas_waktu_produksi)->format('d/m/Y') : '-' }}</td>
              <td>
                <div class="d-flex justify-content-center gap-2">
                  {{-- Lihat (Detail) --}}
                  <a href="{{ route('skk.items.index', $row->id) }}" 
                    class="btn btn-view btn-sm" data-bs-toggle="tooltip" title="Lihat Detail">
                    <i class="bi bi-eye-fill"></i>
                  </a>

                  <!-- {{-- Produk / Items --}}
                  <a href="{{ route('skk.items.index', $row->id) }}" 
                    class="btn btn-prod btn-sm" title="Produk">
                    <i class="bi bi-box-seam"></i>
                  </a> -->

                  {{-- Edit --}}
                  <button class="btn btn-edit btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit"
                    data-id="{{ $row->id }}"
                    data-supplier_id="{{ $row->supplier_id }}"
                    data-tanggal_skk="{{ $row->tanggal_skk }}"
                    data-batas_waktu_produksi="{{ $row->batas_waktu_produksi }}">
                    <i class="bi bi-pencil-square"></i>
                  </button>

                  

                  {{-- Hapus --}}
                  <form action="{{ route('skk.destroy', $row->id) }}" method="POST" 
                        onsubmit="return confirm('Hapus SKK ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-del btn-sm"><i class="bi bi-trash"></i></button>
                  </form>
                  {{-- Print PDF --}}
                  <a href="{{ route('skk.print', $row->id) }}" 
                    class="btn btn-print btn-sm" title="Cetak PDF" target="_blank">
                    <i class="bi bi-printer"></i>
                  </a>
                </div>

              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="text-muted">Belum ada data SKK.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    {{-- Pagination --}}
        <div class="mt-4 pager-wrap text-end">
          {{ $items->links('pagination::bootstrap-5') }}
        </div>
        {{-- tombol kembali bawah kiri --}}
        <div class="mt-3">
            <a href="{{ route('home') }}" class="btn btn-back">
                <i class="bi bi-arrow-left-short"></i> Kembali
            </a>
        </div>
    </div>
</div>

{{-- Modal Tambah --}}
<div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content">
      <form action="{{ route('skk.store') }}" method="POST">
        @csrf
        <div class="modal-header" style="background:#6f7f86;color:#fff;">
          <h6 class="modal-title">Tambah Surat Kontrak Kerja</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row g-3 p-4">
          <div class="col-md-12">
            <label class="form-label">Nama Supplier</label>
            <select name="supplier_id" class="form-select" required>
              <option value="">— Pilih Supplier —</option>
              @foreach($suppliers as $s)
                <option value="{{ $s->id }}">{{ $s->nama_supplier }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">Tanggal SKK</label>
            <input type="date" name="tanggal_skk" class="form-control">
          </div>
          <div class="col-md-6">
            <label class="form-label">Batas Waktu Produksi</label>
            <input type="date" name="batas_waktu_produksi" class="form-control">
          </div>
          <div class="col-md-12">
            <label class="form-label">Nomor PI</label>
            <select name="pi_id" class="form-select" required>
              <option value="">— Pilih Nomor PI —</option>
              @foreach($pi as $p)
                <option value="{{ $p->id }}">{{ $p->code }}</option>
              @endforeach
            </select>
          </div>

        </div>
        
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button class="btn btn-primary"><i class="bi bi-save2"></i> Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Modal Edit --}}
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content">
      <form id="formEdit" method="POST">
        @csrf @method('PUT')
        <div class="modal-header" style="background:#6f7f86;color:#fff;">
          <h6 class="modal-title">Edit Surat Kontrak Kerja</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body row g-3 p-4">
          <div class="col-md-12">
            <label class="form-label">Nama Supplier</label>
            <select id="edit_supplier_id" name="supplier_id" class="form-select" required>
              @foreach($suppliers as $s)
                <option value="{{ $s->id }}">{{ $s->nama_supplier }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label">Tanggal SKK</label>
            <input type="date" id="edit_tanggal_skk" name="tanggal_skk" class="form-control">
          </div>
          <div class="col-md-6">
            <label class="form-label">Batas Waktu Produksi</label>
            <input type="date" id="edit_batas_waktu_produksi" name="batas_waktu_produksi" class="form-control">
          </div>
          <div class="col-md-12">
            <label class="form-label">Nomor PI</label>
            <select id="edit_pi_id" name="pi_id" class="form-select" required>
              @foreach($pi as $p)
                <option value="{{ $p->id }}">{{ $p->code }}</option>
              @endforeach
            </select>
          </div>

        </div>
        
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button class="btn btn-primary"><i class="bi bi-save2"></i> Update</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- JS Modal Edit --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
  const formEdit = document.getElementById('formEdit');
  document.querySelectorAll('.btn-edit').forEach(btn => {
    btn.addEventListener('click', () => {
      formEdit.action = "{{ url('skk') }}/" + btn.dataset.id;
      document.getElementById('edit_supplier_id').value = btn.dataset.supplier_id;
      document.getElementById('edit_tanggal_skk').value = btn.dataset.tanggal_skk || '';
      document.getElementById('edit_batas_waktu_produksi').value = btn.dataset.batas_waktu_produksi || '';
    });
  });
});
</script>
@endsection
