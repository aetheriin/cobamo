@extends('layouts.app')

@section('content')
<style>
  /* ——— Gaya umum (match halaman lain) ——— */
  .pill-beranda{background:#6f7f86;color:#fff;border-radius:12px}
  .wrap-card{border-radius:14px}
  .title-pill{background:#6f7f86;color:#fff;border-radius:12px}
  .table thead th{background:#6f7f86;color:#fff;border-color:#6f7f86}
  .table tbody tr{transition:background-color .15s ease}
  .table tbody tr:hover{background:#fafafa}
  th,td{vertical-align:top}

  /* Tombol */
  .btn-kembali{
    background-color:#6f7f86!important;border-color:#6f7f86!important;color:#fff!important;border-radius:10px;padding:.45rem .9rem
  }
  .btn-kembali:hover,.btn-kembali:focus,.btn-kembali:active{background:#626f76!important;border-color:#626f76!important;color:#fff!important}

  .btn-tambah{
    background-color:#6f7f86!important;border-color:#6f7f86!important;color:#fff!important;border-radius:10px;padding:.45rem .9rem
  }
  .btn-tambah:hover,.btn-tambah:focus{background:#626f76!important;border-color:#626f76!important;color:#fff!important}
  .btn-tambah i{margin-right:.35rem}

  .btn-edit{background:#28a745!important;border-color:#28a745!important;color:#fff!important;border-radius:8px;padding:.25rem .55rem}
  .btn-edit:hover,.btn-edit:focus,.btn-edit:active{background:#218838!important;border-color:#1e7e34!important;color:#fff!important}

  .btn-hapus{
    background:#fff!important;border:1.5px solid #e05252!important;color:#e05252!important;border-radius:8px;padding:.25rem .45rem
  }
  .btn-hapus:hover,.btn-hapus:focus,.btn-hapus:active{background:#e05252!important;border-color:#e05252!important;color:#fff!important}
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
  /* date cursor */
  input[type="date"]{cursor:pointer}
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
  {{-- Pill Beranda --}}
  <div class="mb-4">
    <div class="card shadow-sm border-0 p-3 pill-beranda">
      <h6 class="m-0"><i class="bi bi-house-door-fill"></i> <strong>Beranda</strong></h6>
    </div>
  </div>

  <div class="card border-0 shadow-sm p-4 wrap-card">
    {{-- Judul + Tambah --}}
    <div class="d-flex align-items-center justify-content-between mb-3">
      <div class="flex-grow-1 d-flex justify-content-center">
        <div class="px-4 py-2 title-pill text-center" style="min-width:320px;">
          <strong>Daftar Data Customer</strong>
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
          <th>Applicant</th>
          <th>Address</th>
          <th>Payment Term</th>
          <th>Proforma No.</th>
          <th>Purchase Order No.</th>
          <th>Date of Order</th>
          <th>Cargo Ready</th>
          <th>Latest Shipment</th>
          <th>Port of Loading</th>
          <th>Port of Delivery</th>
          <th>Incoterm</th>
          
          <th style="width:170px;">Aksi</th>
        </tr>
        </thead>
        <tbody>
        @forelse($items as $i => $row)
          <tr>
            <td>{{ $items->firstItem() + $i }}</td>
            <td>{{ $row->applicant }}</td>
            <td>{!! nl2br(e($row->address)) !!}</td>
            <td>{{ $row->payment_term }}</td>
            <td>{{ $row->proforma_no }}</td>
            <td>{{ $row->purchase_order_no }}</td>
            <td>{{ $row->date_of_order }}</td>
            <td>{{ $row->cargo_ready }}</td>
            <td>{{ $row->latest_shipment }}</td>
            <td>{{ $row->port_of_loading }}</td>
            <td>{{ $row->port_of_delivery }}</td>
            <td>{{ $row->incoterm }}</td>
            <td>
              <div class="d-flex gap-2">
                <button class="btn btn-edit btn-sm"
                        data-bs-toggle="modal" data-bs-target="#modalEdit"
                        data-id="{{ $row->id }}"
                        data-applicant="{{ $row->applicant }}"
                        data-address="{{ $row->address }}"
                        data-payment_term="{{ $row->payment_term }}"
                        data-proforma_no="{{ $row->proforma_no }}"
                        data-purchase_order_no="{{ $row->purchase_order_no }}"
                        data-date_of_order="{{ $row->date_of_order }}"
                        data-cargo_ready="{{ $row->cargo_ready }}"
                        data-latest_shipment="{{ $row->latest_shipment }}"
                        data-port_of_loading="{{ $row->port_of_loading }}"
                        data-port_of_delivery="{{ $row->port_of_delivery }}"
                        data-incoterm="{{ $row->incoterm }}">
                  <i class="bi bi-pencil-square"></i> Edit
                </button>

                <button class="btn btn-hapus btn-sm btn-delete"
                        data-bs-toggle="modal" data-bs-target="#modalDelete"
                        data-id="{{ $row->id }}"
                        data-name="{{ $row->applicant }}">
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
      <form action="{{ route('customer.store') }}" method="POST">
        @csrf
        <input type="hidden" name="modal_source" value="create">
        <div class="modal-header" style="background:#6f7f86;color:#fff;">
          <h6 class="modal-title">Data Customer</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Applicant</label>
              <input name="applicant" class="form-control" placeholder="Masukkan Nama Konsumen" value="{{ old('applicant') }}" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Cargo Ready</label>
              <input type="date" name="cargo_ready" class="form-control" value="{{ old('cargo_ready') }}">
            </div>

            <div class="col-md-6">
              <label class="form-label">Address</label>
              <input name="address" class="form-control" placeholder="Masukkan Address Konsumen" value="{{ old('address') }}">
            </div>

            <div class="col-md-6">
              <label class="form-label">Latest Shipment</label>
              <input type="date" name="latest_shipment" class="form-control" placeholder="Masukkan Pengiriman Terbaru" value="{{ old('latest_shipment') }}">
            </div>

            <div class="col-md-6">
              <label class="form-label">Payment Term</label>
              <input name="payment_term" class="form-control" placeholder="Masukkan Payment Term" value="{{ old('payment_term') }}">
            </div>

            <div class="col-md-6">
              <label class="form-label">Port of Loading</label>
              <input name="port_of_loading" class="form-control" placeholder="Masukkan Tujuan Pelabuhan Pemuatan" value="{{ old('port_of_loading') }}">
            </div>

            <div class="col-md-6">
              <label class="form-label">Proforma No.</label>
              <input name="proforma_no" class="form-control" placeholder="Masukkan Nomor Proforma" value="{{ old('proforma_no') }}">
            </div>

            <div class="col-md-6">
              <label class="form-label">Port of Delivery</label>
              <input name="port_of_delivery" class="form-control" placeholder="Masukkan Tujuan Pelabuhan Pengiriman" value="{{ old('port_of_delivery') }}">
            </div>

            <div class="col-md-6">
              <label class="form-label">Purchase Order No.</label>
              <input name="purchase_order_no" class="form-control" placeholder="Masukkan Nomor Purchase Order" value="{{ old('purchase_order_no') }}">
            </div>

            <div class="col-md-6">
              <label class="form-label">Incoterm</label>
              <input name="incoterm" class="form-control" placeholder="Masukkan Incoterm" value="{{ old('incoterm') }}">
            </div>

            <div class="col-md-6">
              <label class="form-label">Date of Order</label>
              <input type="date" name="date_of_order" class="form-control" value="{{ old('date_of_order') }}">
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
          <h6 class="modal-title">Edit Data Customer</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Applicant</label>
              <input id="edit_applicant" name="applicant" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Cargo Ready</label>
              <input type="date" id="edit_cargo_ready" name="cargo_ready" class="form-control">
            </div>

            <div class="col-md-6">
              <label class="form-label">Address</label>
              <input id="edit_address" name="address" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Latest Shipment</label>
              <input type="date" id="edit_latest_shipment" name="latest_shipment" class="form-control">
            </div>

            <div class="col-md-6">
              <label class="form-label">Payment Term</label>
              <input id="edit_payment_term" name="payment_term" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Port of Loading</label>
              <input id="edit_port_of_loading" name="port_of_loading" class="form-control">
            </div>

            <div class="col-md-6">
              <label class="form-label">Proforma No.</label>
              <input id="edit_proforma_no" name="proforma_no" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Port of Delivery</label>
              <input id="edit_port_of_delivery" name="port_of_delivery" class="form-control">
            </div>

            <div class="col-md-6">
              <label class="form-label">Purchase Order No.</label>
              <input id="edit_purchase_order_no" name="purchase_order_no" class="form-control">
            </div>
            <div class="col-md-6">
              <label class="form-label">Incoterm</label>
              <input id="edit_incoterm" name="incoterm" class="form-control">
            </div>

            <div class="col-md-6">
              <label class="form-label">Date of Order</label>
              <input type="date" id="edit_date_of_order" name="date_of_order" class="form-control">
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
          <h6 class="modal-title">Hapus Data Customer</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body p-4">
          Yakin ingin menghapus data milik: <strong id="del_name">-</strong> ?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
          <button class="btn btn-danger"><i class="bi bi-trash"></i> Hapus</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- JS: isi modal edit & delete + reopen saat error --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
  const editBtns = document.querySelectorAll('.btn-edit');
  const delBtns  = document.querySelectorAll('.btn-delete');

  const formEdit   = document.getElementById('formEdit');
  const formDelete = document.getElementById('formDelete');

  editBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.id;
      formEdit.action = "{{ url('customer') }}/" + id;

      document.getElementById('edit_applicant').value         = btn.dataset.applicant || '';
      document.getElementById('edit_address').value           = btn.dataset.address || '';
      document.getElementById('edit_payment_term').value      = btn.dataset.payment_term || '';
      document.getElementById('edit_proforma_no').value       = btn.dataset.proforma_no || '';
      document.getElementById('edit_purchase_order_no').value = btn.dataset.purchase_order_no || '';
      document.getElementById('edit_date_of_order').value     = btn.dataset.date_of_order || '';
      document.getElementById('edit_cargo_ready').value       = btn.dataset.cargo_ready || '';
      document.getElementById('edit_latest_shipment').value   = btn.dataset.latest_shipment || '';
            document.getElementById('edit_port_of_loading').value   = btn.dataset.port_of_loading || '';
      document.getElementById('edit_port_of_delivery').value  = btn.dataset.port_of_delivery || '';
      document.getElementById('edit_incoterm').value          = btn.dataset.incoterm || '';
    });
  });

  delBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.id;
      formDelete.action = "{{ url('customer') }}/" + id;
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
