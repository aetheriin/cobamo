{{-- resources/views/ProformaInvoice/show.blade.php --}}
@extends('layouts.app')

@section('content')
<style>
  .pill {background:#6f7f86;color:#fff;border-radius:12px}
  .title {background:#6f7f86;color:#fff;border-radius:12px}
  .table thead th{background:#6f7f86;color:#fff}
  .btn-primary-soft{background:#6f7f86;color:#fff;border-radius:10px}
  .btn-edit{background:#28a745;color:#fff;border-radius:8px}
  .btn-del{background:#dc3545;color:#fff;border-radius:8px}
  .badge-img{width:56px;height:40px;object-fit:cover;border-radius:6px;border:1px solid #e5e7eb}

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

  /* efek hover halus */
  .table tbody tr   { transition: background-color .15s ease; }
  .table tbody tr:hover { background:#fafafa; }

  /* tombol Edit hijau stabil */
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
    background-color:#218838 !important;
    border-color:#1e7e34 !important;
    color:#fff !important;
  }

  /* tombol plus/back konsisten */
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
</style>

@php
  // === Hitung total SEBELUM tabel ===
  $items      = $pi->items ?? collect();
  $hasItems   = $items->count() > 0;

  // Total CBM dari kolom total_cbm (tabel pi_items)
  $totalCbm = $items->sum(fn($it) => (float)($it->total_cbm ?? 0));

  // Grand total = jumlah * price (price dari relasi products)
  $grandTotal = $items->sum(function($it){
      $qty   = (int)($it->number_of_product ?? 0);
      $price = (float)($it->product->price ?? 0);
      return $qty * $price;
  });
@endphp

<div class="container">
  {{-- Header --}}
  <div class="mb-4">
    <div class="card shadow-sm border-0 p-3 pill">
      <h6 class="m-0"><i class="bi bi-file-earmark-text"></i> Proforma Invoice</h6>
    </div>
  </div>

  <div class="card border-0 shadow-sm p-4">
    <div class="d-flex justify-content-center mb-3">
      <div class="px-4 py-2 title text-center" style="min-width:330px;">
        <strong>Data Order List</strong>
      </div>
    </div>

    <div class="mb-3 fw-semibold">
      <i class="bi bi-person-badge"></i>
      Applicant – {{ $pi->customer->applicant ?? '-' }} –
      {{ $pi->customer->proforma_no ?? '-' }}
      {{ $pi->code ? ' / '.$pi->code : (' / PI-'.$pi->id) }}
    </div>

    {{-- Tombol tambah --}}
    <div class="mb-3 text-end">
      <button class="btn btn-primary-soft" data-bs-toggle="modal" data-bs-target="#modalCreate">
        <i class="bi bi-plus-lg"></i> Tambah
      </button>
    </div>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Tabel Items --}}
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th style="width:60px;">No</th>
            <th style="width:160px;">Product Image</th>
            <th style="width:160px;">Article Numb.</th>
            <th>Product Desc.</th>
            <th style="width:140px;">Product Detail</th>
            <th style="width:120px;">Number of Product</th>
            <th style="width:90px;">Parcel</th>
            <th style="width:90px;">Price</th>
            <th style="width:90px;">Total CBM</th>
            <th style="width:90px;">Amount</th>
            <th style="width:160px;">Aksi</th>
          </tr>
        </thead>

        {{-- TFOOT dipindah ke sini (standar HTML) --}}
        @if($hasItems)
          <tfoot>
            <tr style="border-top:2px solid #dee2e6;">
              <td colspan="8" class="text-end pe-3"><strong>GRAND TOTAL</strong></td>
              {{-- Total CBM: tampilkan 0 desimal seperti versi kamu sebelumnya --}}
              <td><strong>{{ number_format($totalCbm, 2, ',', '.') }}</strong></td>
              {{-- Grand Total: tampilkan tanpa desimal, format ribuan --}}
              <td><strong>${{ number_format($grandTotal, 2, ',', '.') }}</strong></td>
              <td></td>
            </tr>
          </tfoot>
        @endif

        <tbody>
          @forelse($pi->items as $i => $it)
            @php
              $p         = $it->product;
              $qty       = (int)($it->number_of_product ?? 0);
              $parcel    = (int)($it->parcel ?? 0);
              $price     = (float)($p->price ?? 0);
              $rowCbm    = (float)($it->total_cbm ?? 0);
              $rowAmount = $qty * $price;
            @endphp
            <tr>
              <td>{{ $i+1 }}</td>

              <td>
                @if($p?->image_path)
                  <img class="badge-img" src="{{ asset('storage/'.$p->image_path) }}" alt="img">
                @else
                  <span class="text-muted">-</span>
                @endif
                <div class="small text-muted mt-1">{{ $p?->bank_name ?? '' }}</div>
              </td>

              <td>{{ $p?->article_number ?? '-' }}</td>
              <td>{{ $p?->product_description ?? '-' }}</td>
              <td>{{ $p?->product_detail ?? '-' }}</td>
              <td>{{ number_format($qty) }}</td>
              <td>{{ $parcel > 0 ? $parcel : '-' }}</td>

              <td>{{ $price ? '$'.number_format($price, 2) : '-' }}</td>

              {{-- Total CBM dari kolom total_cbm (pi_items) --}}
              <td>{{ $rowCbm > 0 ? number_format($rowCbm, 2, ',', '.') : '-' }}</td>

              {{-- Amount = qty * price --}}
              <td>{{ ($price && $qty) ? '$'.number_format($rowAmount, 2, '.', ',') : '-' }}</td>

              <td>
                <div class="d-flex gap-2">
                  <button class="btn btn-edit btn-sm"
                          data-bs-toggle="modal" data-bs-target="#modalEdit"
                          data-id="{{ $it->id }}"
                          data-product_id="{{ $p?->id }}"
                          data-number="{{ $it->number_of_product }}"
                          data-parcel="{{ $it->parcel }}"
                          data-total_cbm="{{ $it->total_cbm }}">
                    <i class="bi bi-pencil-square"></i> Edit
                  </button>

                  <form class="d-inline"
                        action="{{ route('pi.products.destroy', [$pi->id, $it->id]) }}"
                        method="POST"
                        onsubmit="return confirm('Hapus item ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-del btn-sm">
                      <i class="bi bi-trash"></i> Hapus
                    </button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="11" class="text-center text-muted">Belum ada item.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- Tombol Kembali --}}
    <div class="mt-3">
      <a href="{{ route('pi.index') }}" class="btn btn-back">
        <i class="bi bi-arrow-left-short"></i> Kembali
      </a>
    </div>
  </div>
</div>

{{-- MODAL CREATE --}}
<div class="modal fade" id="modalCreate" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius:14px;">
      <form action="{{ route('pi.products.store', $pi->id) }}" method="POST">
        @csrf
        <input type="hidden" name="modal_source" value="create">
        <div class="modal-header" style="background:#6f7f86;color:#fff;">
          <h6 class="modal-title">Tambah Order List</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-12">
              <label class="form-label">Product</label>
              <select name="product_id" class="form-select" required>
                <option value="">Pilih Produk</option>
                @foreach($products as $prod)
                  <option value="{{ $prod->id }}">{{ $prod->article_number }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">Number of Product</label>
              <input name="number_of_product" class="form-control" type="number" min="0" placeholder="Masukkan jumlah produk">
            </div>

            <div class="col-md-6">
              <label class="form-label">Parcel</label>
              <input name="parcel" class="form-control" type="number" min="0" placeholder="Masukkan jumlah parcel">
            </div>

            <div class="col-md-6">
              <label class="form-label">Total CBM</label>
              <input name="total_cbm" class="form-control" type="text"
                inputmode="decimal" autocomplete="off"
                oninput="this.value=this.value
                  .replace(',', '.')
                  .replace(/[^0-9.]/g,'')
                  .replace(/(\..*)\./g,'$1');"
                placeholder="Masukkan total CBM">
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

{{-- MODAL EDIT --}}
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content" style="border-radius:14px;">
      <form id="formEdit" method="POST">
        @csrf @method('PUT')
        <input type="hidden" name="modal_source" value="edit">
        <div class="modal-header" style="background:#6f7f86;color:#fff;">
          <h6 class="modal-title">Edit Order List</h6>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-12">
              <label class="form-label">Product</label>
              <select id="edit_product_id" name="product_id" class="form-select" required>
                @foreach($products as $prod)
                  <option value="{{ $prod->id }}">{{ $prod->article_number }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">Number of Product</label>
              <input id="edit_number" name="number_of_product" class="form-control" type="number" min="0">
            </div>

            <div class="col-md-6">
              <label class="form-label">Parcel</label>
              <input id="edit_parcel" name="parcel" class="form-control" type="number" min="0">
            </div>

            <div class="col-md-6">
              <label class="form-label">Total CBM</label>
              <input id="edit_total_cbm" name="total_cbm" class="form-control" type="text"
                     oninput="this.value=this.value.replace(/[^0-9.]/g,'')"
                     placeholder="Masukkan total CBM">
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
      const id        = btn.dataset.id;
      const product   = btn.dataset.product_id || '';
      const number    = btn.dataset.number || '';
      const parcel    = btn.dataset.parcel || '';
      const totalCbm  = btn.dataset.total_cbm || '';

      formEdit.action = "{{ url('pi') }}/{{ $pi->id }}/produk/" + id;
      document.getElementById('edit_product_id').value = product;
      document.getElementById('edit_number').value     = number;
      document.getElementById('edit_parcel').value     = parcel;
      document.getElementById('edit_total_cbm').value  = totalCbm;
    });
  });
});
</script>
@endsection
