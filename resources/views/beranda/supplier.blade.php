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
  input[type="date"]{cursor:pointer}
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
<style>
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

</style>

<div class="container">
  {{-- Pill header --}}
  <div class="mb-4">
    <div class="card shadow-sm border-0 p-3 pill-beranda">
      <h6 class="m-0"><i class="bi bi-house-door-fill"></i> <strong>Beranda</strong></h6>
    </div>
  </div>

  <div class="card border-0 shadow-sm p-4 wrap-card">
    <div class="d-flex align-items-center justify-content-between mb-3">
      <div class="flex-grow-1 d-flex justify-content-center">
        <div class="px-4 py-2 title-pill text-center" style="min-width:320px;">
          <strong>Daftar Supplier</strong>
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
            <th style="width:70px;">No</th>
            <th>Nomor SKK</th>
            <th>Tanggal SKK</th>
            <th>Nama Supplier</th>
            <th>Alamat Supplier</th>
            <th>Nomor Telepon Supplier</th>
            <th>Produk Kerja</th>
            <th style="width:170px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($items as $i => $row)
            <tr>
              <td>{{ $items->firstItem() + $i }}</td>
              <td>{{ $row->no_skk }}</td>
              <td>{{ optional($row->tanggal_skk)->format('Y-m-d') }}</td>
              <td>{{ $row->nama_supplier }}</td>
              <td>{!! nl2br(e($row->alamat_supplier)) !!}</td>
              <td>{{ $row->telepon_supplier }}</td>
              <td>{{ $row->produk_kerja }}</td>
              <td>
                <div class="d-flex gap-2">
                  <button class="btn btn-edit btn-sm"
                          data-bs-toggle="modal" data-bs-target="#modalEdit"
                          data-id="{{ $row->id }}"
                          data-no_skk="{{ $row->no_skk }}"
                          data-tanggal_skk="{{ optional($row->tanggal_skk)->format('Y-m-d') }}"
                          data-nama_supplier="{{ $row->nama_supplier }}"
                          data-alamat_supplier="{{ $row->alamat_supplier }}"
                          data-telepon_supplier="{{ $row->telepon_supplier }}"
                          data-produk_kerja="{{ $row->produk_kerja }}">
                    <i class="bi bi-pencil-square"></i> Edit
                  </button>

                  <button class="btn btn-hapus btn-sm btn-delete"
                          data-bs-toggle="modal" data-bs-target="#modalDelete"
                          data-id="{{ $row->id }}"
                          data-name="{{ $row->nama_supplier }}">
                    <i class="bi bi-trash"></i> Hapus
                  </button>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="8" class="text-center text-muted">Belum ada data.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    {{-- Pagination --}}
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

{{-- ================= MODAL CREATE ================= --}}
<div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content" style="border-radius:14px;">
      <form action="{{ route('supplier.store') }}" method="POST">
        @csrf
        <input type="hidden" name="modal_source" value="create">
        <div class="modal-header" style="background:#6f7f86;color:#fff;">
          <h6 class="modal-title">Data Supplier</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">No. SKK</label>
              <input name="no_skk" class="form-control" placeholder="Masukkan Nomor SKK"
                    value="{{ old('no_skk') }}" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Alamat</label>
              <input name="alamat_supplier" class="form-control" placeholder="Masukkan Alamat Supplier"
                    value="{{ old('alamat_supplier') }}">
            </div>

            <div class="col-md-6">
              <label class="form-label">Tanggal SKK</label>
              <input type="date" name="tanggal_skk" class="form-control" value="{{ old('tanggal_skk') }}">
            </div>

            <div class="col-md-6">
              <label class="form-label">Nomor Telepon Supplier</label>
              <input name="telepon_supplier" class="form-control"
                    placeholder="Masukkan Nomor Telepon Supplier"
                    value="{{ old('telepon_supplier') }}"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '')">
            </div>

            <div class="col-md-6">
              <label class="form-label">Nama Supplier</label>
              <input name="nama_supplier" class="form-control"
                    placeholder="Masukkan Nama Supplier"
                    value="{{ old('nama_supplier') }}" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Produk Kerja</label>
              <input name="produk_kerja" class="form-control"
                    placeholder="Masukkan Produk Kerja"
                    value="{{ old('produk_kerja') }}">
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

{{-- ================= MODAL EDIT ================= --}}
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered">
    <div class="modal-content" style="border-radius:14px;">
      <form id="formEdit" method="POST">
        @csrf @method('PUT')
        <input type="hidden" name="modal_source" value="edit">
        <div class="modal-header" style="background:#6f7f86;color:#fff;">
          <h6 class="modal-title">Edit Data Supplier</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">No. SKK</label>
              <input id="edit_no_skk" name="no_skk" class="form-control" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Alamat</label>
              <input id="edit_alamat_supplier" name="alamat_supplier" class="form-control">
            </div>

            <div class="col-md-6">
              <label class="form-label">Tanggal SKK</label>
              <input type="date" id="edit_tanggal_skk" name="tanggal_skk" class="form-control">
            </div>

            <div class="col-md-6">
              <label class="form-label">Nomor Telepon Supplier</label>
              <input id="edit_telepon_supplier" name="telepon_supplier" class="form-control"
                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                    placeholder="Masukkan hanya angka">
            </div>

            <div class="col-md-6">
              <label class="form-label">Nama Supplier</label>
              <input id="edit_nama_supplier" name="nama_supplier" class="form-control" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Produk Kerja</label>
              <input id="edit_produk_kerja" name="produk_kerja" class="form-control">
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

{{-- ================= MODAL DELETE ================= --}}
<div class="modal fade" id="modalDelete" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:14px;">
      <form id="formDelete" method="POST">
        @csrf @method('DELETE')
        <div class="modal-header" style="background:#6f7f86;color:#fff;">
          <h6 class="modal-title">Hapus Data Supplier</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-4">
          Yakin ingin menghapus supplier: <strong id="del_name">-</strong> ?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button class="btn btn-danger"><i class="bi bi-trash"></i> Hapus</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- JS: isi modal + reopen saat error --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
  const editBtns = document.querySelectorAll('.btn-edit');
  const delBtns  = document.querySelectorAll('.btn-delete');

  const formEdit   = document.getElementById('formEdit');
  const formDelete = document.getElementById('formDelete');

  editBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      formEdit.action = "{{ url('supplier') }}/" + btn.dataset.id;

      document.getElementById('edit_no_skk').value           = btn.dataset.no_skk || '';
      document.getElementById('edit_tanggal_skk').value      = btn.dataset.tanggal_skk || '';
      document.getElementById('edit_nama_supplier').value    = btn.dataset.nama_supplier || '';
      document.getElementById('edit_alamat_supplier').value  = btn.dataset.alamat_supplier || '';
      document.getElementById('edit_telepon_supplier').value = btn.dataset.telepon_supplier || '';
      document.getElementById('edit_produk_kerja').value     = btn.dataset.produk_kerja || '';
    });
  });

  delBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      formDelete.action = "{{ url('supplier') }}/" + btn.dataset.id;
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
