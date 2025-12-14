@extends('layouts.app')

@section('content')
<style>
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
  <div class="mb-4">
    <div class="card shadow-sm border-0 p-3 pill">
      <h6 class="m-0"><i class="bi bi-file-earmark-text"></i> Proforma Invoice</h6>
    </div>
  </div>

  <div class="card border-0 shadow-sm p-4">
    <div class="d-flex justify-content-between mb-3">
      <div class="flex-grow-1 d-flex justify-content-center">
        <div class="px-4 py-2 title text-center" style="min-width:330px;">
          <strong>Data Proforma Invoice</strong>
        </div>
      </div>
      
    </div>
    <div class="text-end mb-3">
      <button class="btn btn-primary-soft" data-bs-toggle="modal" data-bs-target="#modalCreate">
        <i class="bi bi-plus-lg"></i> Tambah
      </button>
    </div>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th style="width:70px;">No</th>
            <th>Applicant</th>
            <th>Bank Name</th>
            <th>Deposit</th>
            <th style="width:180px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pis as $i => $row)
            <tr>
              <td>{{ $pis->firstItem() + $i }}</td>
              <td>{{ $row->customer->applicant ?? '-' }}</td>
              <td>{{ $row->bankcv->bank_name ?? '-' }}</td>
              <td>{{ $row->deposit ? '$' . number_format($row->deposit, 2) : '-' }}</td>
              <td>
               <div class="d-flex gap-2">
                  {{-- Lihat (Detail) --}}
                  <a href="{{ route('pi.products',$row->id) }}" 
                    class="btn btn-view btn-sm" data-bs-toggle="tooltip" title="Lihat Detail">
                    <i class="bi bi-eye-fill"></i>
                  </a>

                  <!-- {{-- Lihat (Detail) --}}
                  <a href="{{ route('pi.show',$row->id) }}" 
                    class="btn btn-view btn-sm" data-bs-toggle="tooltip" title="Lihat Detail">
                    <i class="bi bi-eye-fill"></i>
                  </a> -->

                  <!-- {{-- Produk / Order List --}}
                  <a href="{{ route('pi.products',$row->id) }}" 
                    class="btn btn-prod btn-sm" data-bs-toggle="tooltip" title="Daftar Produk">
                    <i class="bi bi-box-seam-fill"></i>
                  </a> -->

                  {{-- Edit --}}
                  <button class="btn btn-edit btn-sm"
                          data-bs-toggle="modal" data-bs-target="#modalEdit"
                          data-id="{{ $row->id }}"
                          data-customer_id="{{ $row->customer_id }}"
                          data-bankcv_id="{{ $row->bankcv_id }}"
                          data-deposit="{{ $row->deposit }}"
                          title="Edit Data">
                    <i class="bi bi-pencil-fill"></i>
                  </button>

                  {{-- Hapus --}}
                  <form action="{{ route('pi.destroy',$row->id) }}" method="POST"
                        onsubmit="return confirm('Yakin ingin menghapus PI ini?')" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-del btn-sm" title="Hapus Data">
                      <i class="bi bi-trash3-fill"></i>
                    </button>
                  </form>
                  {{-- Print PDF --}}
                  <a href="{{ route('pi.print',$row->id) }}" 
                    class="btn btn-print btn-sm" data-bs-toggle="tooltip" title="Cetak / Download PDF" target="_blank">
                    <i class="bi bi-printer-fill"></i>
                  </a>
                </div>
                </td>

            </tr>
          @empty
            <tr><td colspan="5" class="text-center text-muted">Belum ada data.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
        {{-- Pagination --}}
            <div class="mt-4 pager-wrap text-end">
          {{ $pis->links('pagination::bootstrap-5') }}
        </div>  
    {{-- Tombol Kembali --}}
        <div class="mt-3">
            <a href="{{ route('home') }}" class="btn btn-back">
                <i class="bi bi-arrow-left-short"></i> Kembali
            </a>
        </div>
  </div>
</div>

{{-- MODAL CREATE --}}
<div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content" style="border-radius:14px;">
      <form action="{{ route('pi.store') }}" method="POST">
        @csrf
        <input type="hidden" name="modal_source" value="create">
        <div class="modal-header" style="background:#6f7f86;color:#fff;">
          <h6 class="modal-title">Tambah Proforma Invoice</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label">Applicant</label>
            <select name="customer_id" class="form-select" required>
              <option value="">-- Pilih Applicant --</option>
              @foreach($customers as $c)
                <option value="{{ $c->id }}" @selected(old('customer_id')==$c->id)>{{ $c->applicant }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Bank Name</label>
            <select name="bankcv_id" class="form-select" required>
              <option value="">-- Pilih Bank --</option>
              @foreach($banks as $b)
                <option value="{{ $b->id }}" @selected(old('bankcv_id')==$b->id)>{{ $b->bank_name }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Deposit</label>
            <input type="number" step="0.01" name="deposit" class="form-control" value="{{ old('deposit') }}" placeholder="Masukkan jumlah deposit" readonly>
          </div>

          @if($errors->any() && old('modal_source')==='create')
            <div class="alert alert-danger mb-0">
              <strong>Periksa kembali:</strong>
              <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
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

{{-- MODAL EDIT --}}
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-md modal-dialog-centered">
    <div class="modal-content" style="border-radius:14px;">
      <form id="formEdit" method="POST">
        @csrf @method('PUT')
        <input type="hidden" name="modal_source" value="edit">
        <div class="modal-header" style="background:#6f7f86;color:#fff;">
          <h6 class="modal-title">Edit Proforma Invoice</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label">Applicant</label>
            <select id="edit_customer_id" name="customer_id" class="form-select" required>
              @foreach($customers as $c)
                <option value="{{ $c->id }}">{{ $c->applicant }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Bank Name</label>
            <select id="edit_bankcv_id" name="bankcv_id" class="form-select" required>
              @foreach($banks as $b)
                <option value="{{ $b->id }}">{{ $b->bank_name }}</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Deposit</label>
            <input id="edit_deposit" type="number" step="0.01" name="deposit" class="form-control" readonly>
          </div>

          @if($errors->any() && old('modal_source')==='edit')
            <div class="alert alert-danger mb-0">
              <strong>Periksa kembali:</strong>
              <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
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

<script>
document.addEventListener('DOMContentLoaded', () => {
  const editBtns = document.querySelectorAll('.btn-edit');
  const formEdit = document.getElementById('formEdit');

  editBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const id          = btn.dataset.id;
      const customer_id = btn.dataset.customer_id || '';
      const bankcv_id   = btn.dataset.bankcv_id   || '';
      const deposit     = btn.dataset.deposit     || '';

      formEdit.action = "{{ url('pi') }}/" + id;
      document.getElementById('edit_customer_id').value = customer_id;
      document.getElementById('edit_bankcv_id').value   = bankcv_id;
      document.getElementById('edit_deposit').value     = deposit;
    });
  });

  @if($errors->any())
    @if(old('modal_source')==='create')
      new bootstrap.Modal('#modalCreate').show();
    @elseif(old('modal_source')==='edit')
      new bootstrap.Modal('#modalEdit').show();
    @endif
  @endif
});
</script>
<script>
  // Aktifkan tooltip Bootstrap
  document.addEventListener('DOMContentLoaded', function () {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl)
    })
  })
</script>
@endsection
