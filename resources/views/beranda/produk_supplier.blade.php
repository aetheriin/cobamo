@extends('layouts.app')

@section('content')
<style>
  .pill-beranda{background:#6f7f86;color:#fff;border-radius:12px}
  .wrap-card{border-radius:14px}
  .title-pill{background:#6f7f86;color:#fff;border-radius:12px}
  .table thead th{background:#6f7f86;color:#fff;border-color:#6f7f86}
  .table tbody tr{transition:background-color .15s ease}
  .table tbody tr:hover{background:#fafafa}
  th,td{vertical-align:top}

  .btn-kembali{background:#6f7f86!important;border-color:#6f7f86!important;color:#fff!important;border-radius:10px;padding:.45rem .9rem}
  .btn-kembali:hover{background:#626f76!important;border-color:#626f76!important}

  .btn-tambah{background:#6f7f86!important;border-color:#6f7f86!important;color:#fff!important;border-radius:10px;padding:.45rem .9rem}
  .btn-tambah:hover{background:#626f76!important;border-color:#626f76!important}
  .btn-edit{background:#28a745!important;border-color:#28a745!important;color:#fff!important;border-radius:8px;padding:.25rem .55rem}
  .btn-edit:hover{background:#218838!important;border-color:#1e7e34!important}
  .btn-hapus{background:#fff!important;border:1.5px solid #e05252!important;color:#e05252!important;border-radius:8px;padding:.25rem .45rem}
  .btn-hapus:hover{background:#e05252!important;color:#fff!important}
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
  {{-- Pill Beranda --}}
  <div class="mb-4">
    <div class="card shadow-sm border-0 p-3 pill-beranda">
      <h6 class="m-0"><i class="bi bi-house-door-fill"></i> <strong>Beranda</strong></h6>
    </div>
  </div>

  {{-- Kartu utama --}}
  <div class="card border-0 shadow-sm p-4 wrap-card">
    <div class="d-flex align-items-center justify-content-between mb-3">
      <div class="flex-grow-1 d-flex justify-content-center">
        <div class="px-4 py-2 title-pill text-center" style="min-width:320px;">
          <strong>Daftar Data Produk Supplier</strong>
        </div>
      </div>
      <button class="btn btn-tambah ms-3" data-bs-toggle="modal" data-bs-target="#modalCreate">
        <i class="bi bi-plus-lg"></i> Tambah
      </button>
    </div>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th style="width:70px;">No</th>
            <th>Art. Number</th>
            <th>Nama Produk</th>
            <th>Unit</th>
            <th>Harga</th>
            <th style="width:170px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($items as $i => $row)
            <tr>
              <td>{{ $items->firstItem() + $i }}</td>
              <td>{{ $row->article_number }}</td>
              <td>{{ $row->nama_produk }}</td>
              <td>{{ $row->unit ?? '-' }}</td>
              <td>{{ $row->harga ? 'Rp. ' . number_format($row->harga, 0, ',', '.') : '-' }}</td>
              <td>
                <div class="d-flex gap-2">
                  <button class="btn btn-edit btn-sm"
                          data-bs-toggle="modal" data-bs-target="#modalEdit"
                          data-id="{{ $row->id }}"
                          data-article_number="{{ $row->article_number }}"
                          data-nama_produk="{{ $row->nama_produk }}"
                          data-unit="{{ $row->unit }}"
                          data-harga="{{ $row->harga }}">
                    <i class="bi bi-pencil-square"></i> Edit
                  </button>

                  <button class="btn btn-hapus btn-sm btn-delete"
                          data-bs-toggle="modal" data-bs-target="#modalDelete"
                          data-id="{{ $row->id }}"
                          data-name="{{ $row->nama_produk }}">
                    <i class="bi bi-trash"></i> Hapus
                  </button>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" class="text-center text-muted">Belum ada data.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    {{-- Pagination --}}
            <div class="mt-4 pager-wrap text-end">
          {{ $items->links('pagination::bootstrap-5') }}
        </div>  

    {{-- Tombol Kembali --}}
<div class="mt-3">
            <a href="{{ route('home') }}" class="btn btn-back">
                <i class="bi bi-arrow-left-short"></i> Kembali
            </a>
        </div>
  </div>
</div>

{{-- ============ MODAL CREATE ============ --}}
<div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius:14px;">
      <form action="{{ route('produk-supplier.store') }}" method="POST">
        @csrf
        <input type="hidden" name="modal_source" value="create">
        <div class="modal-header" style="background:#6f7f86;color:#fff;">
          <h6 class="modal-title">Data Produk Supplier</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Art. Number</label>
              <input name="article_number" class="form-control"
                    placeholder="Masukkan Article Number"
                    value="{{ old('article_number') }}" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Unit</label>
              <input name="unit" class="form-control"
                    placeholder="Masukkan Bentuk Unit"
                    value="{{ old('unit') }}">
            </div>

            <div class="col-md-6">
              <label class="form-label">Nama Produk</label>
              <input name="nama_produk" class="form-control"
                    placeholder="Masukkan Nama Produk"
                    value="{{ old('nama_produk') }}" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Harga</label>
              <input name="harga" class="form-control"
                    placeholder="Masukkan Harga (angka saja)"
                    value="{{ old('harga') }}"
                    oninput="this.value = this.value.replace(/[^0-9.]/g, '')">
            </div>
          </div>

          @if($errors->any() && old('modal_source')==='create')
            <div class="alert alert-danger mt-3 mb-0">
              <strong>Periksa kembali:</strong>
              <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
          @endif
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
          <button class="btn btn-primary"><i class="bi bi-save2"></i> Simpan</button>
        </div>

      </form>
    </div>
  </div>
</div>

{{-- ============ MODAL EDIT ============ --}}
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius:14px;">
      <form id="formEdit" method="POST">
        @csrf @method('PUT')
        <input type="hidden" name="modal_source" value="edit">
        <div class="modal-header" style="background:#6f7f86;color:#fff;">
          <h6 class="modal-title">Edit Produk Supplier</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Art. Number</label>
              <input id="edit_article_number" name="article_number" class="form-control" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Unit</label>
              <input id="edit_unit" name="unit" class="form-control">
            </div>

            <div class="col-md-6">
              <label class="form-label">Nama Produk</label>
              <input id="edit_nama_produk" name="nama_produk" class="form-control" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Harga</label>
              <input id="edit_harga" name="harga" class="form-control"
                    placeholder="Masukkan angka saja"
                    oninput="this.value = this.value.replace(/[^0-9.]/g, '')">
            </div>
          </div>

          @if($errors->any() && old('modal_source')==='edit')
            <div class="alert alert-danger mt-3 mb-0">
              <strong>Periksa kembali:</strong>
              <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
          @endif
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
          <button class="btn btn-primary"><i class="bi bi-save2"></i> Update</button>
        </div>

      </form>
    </div>
  </div>
</div>

{{-- ============ MODAL DELETE ============ --}}
<div class="modal fade" id="modalDelete" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:14px;">
      <form id="formDelete" method="POST">
        @csrf @method('DELETE')
        <div class="modal-header" style="background:#6f7f86;color:#fff;">
          <h6 class="modal-title">Hapus Produk Supplier</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-4">
          Yakin menghapus produk: <strong id="del_name">-</strong> ?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button class="btn btn-danger"><i class="bi bi-trash"></i> Hapus</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- JS --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
  const editBtns = document.querySelectorAll('.btn-edit');
  const delBtns  = document.querySelectorAll('.btn-delete');
  const formEdit   = document.getElementById('formEdit');
  const formDelete = document.getElementById('formDelete');

  editBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      formEdit.action = "{{ url('produk-supplier') }}/" + btn.dataset.id;
      document.getElementById('edit_article_number').value = btn.dataset.article_number || '';
      document.getElementById('edit_nama_produk').value    = btn.dataset.nama_produk || '';
      document.getElementById('edit_unit').value           = btn.dataset.unit || '';
      document.getElementById('edit_harga').value          = btn.dataset.harga || '';
    });
  });

  delBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      formDelete.action = "{{ url('produk-supplier') }}/" + btn.dataset.id;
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
