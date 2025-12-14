{{-- resources/views/skk/items.blade.php --}}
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

  .btn-kembali,.btn-prod,.btn-edit,.btn-del,.btn-primary{border-radius:10px}
  .btn-kembali{background:#6f7f86!important;border-color:#6f7f86!important;color:#fff!important}
  .btn-kembali:hover,.btn-prod:hover,.btn-edit:hover,.btn-del:hover,.btn-primary:hover{
    filter:brightness(1.05);color:#fff
  }
  .btn-del{background:#e05252!important;border-color:#e05252!important;color:#fff!important}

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

  .btn-back{
    background-color:#6d7a80 !important;
    border-color:#6d7a80 !important;
    color:#fff !important;
    border-radius:8px;
  }
  .btn-back:hover{
    background-color:#5e6a70 !important;
    border-color:#5a656a !important;
    color:#fff !important;
  }

  .text-end { text-align:right!important; }
  .text-center { text-align:center!important; }

  .row-total { background:#f3f5f6; font-weight:700; }
</style>

@php
  // Helper format rupiah
  $rupiah = fn($n) => 'Rp. ' . number_format((float)$n, 0, ',', '.');

  // Koleksi items & flag
  $items    = $skk->items ?? collect();
  $hasItems = $items->count() > 0;

  // Hitung total SEBELUM tabel (stabil)
  $totalQty = $items->sum(fn($it) => (int)($it->order_qty ?? 0));
  // (Opsional) totalHarga = penjumlahan harga satuan; tetap dipertahankan agar sesuai layoutmu
  $totalHarga = $items->sum(function($it){
      $harga = is_numeric($it->product->harga ?? null) ? (float)$it->product->harga : 0;
      return $harga;
  });
  $grandTotal = $items->sum(function($it){
      $qty   = (int)($it->order_qty ?? 0);
      $harga = is_numeric($it->product->harga ?? null) ? (float)$it->product->harga : 0;
      return $qty * $harga;
  });
@endphp

<div class="container">
  {{-- Header pill --}}
  <div class="mb-4">
    <div class="card shadow-sm border-0 p-3 pill-beranda">
      <h6 class="m-0 d-flex justify-content-between align-items-center">
        <span>
          <i class="bi bi-box-seam"></i>
          <strong> Data List Produk Supplier</strong>
        </span>
        <span class="small">
          Supplier: <strong>{{ $skk->supplier?->nama_supplier ?? '-' }}</strong>
          &middot; Kode: <strong>{{ $skk->code ?? ('SKK-'.str_pad($skk->id,3,'0',STR_PAD_LEFT)) }}</strong>
        </span>
      </h6>
    </div>
  </div>

  {{-- Main card --}}
  <div class="card border-0 shadow-sm p-4 wrap-card">

    {{-- Alerts --}}
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if($errors->any())
      <div class="alert alert-danger">
        <strong>Periksa kembali:</strong>
        <ul class="mb-0">
          @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- Form tambah item --}}
    <form action="{{ route('skk.items.store',$skk->id) }}" method="POST" class="row g-3 mb-3">
      @csrf

      <div class="col-md-6">
        <label class="form-label">Product</label>
        <select name="supplier_product_id" class="form-select" required>
          <option value="">— Pilih Produk —</option>
          @foreach($products as $p)
            <option value="{{ $p->id }}" @selected(old('supplier_product_id')==$p->id)>
              {{ $p->article_number }} — {{ $p->nama_produk }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label">Order Qty</label>
        <input
          type="number"
          name="order_qty"
          class="form-control"
          inputmode="numeric"
          pattern="[0-9]*"
          min="0"
          step="1"
          placeholder="Masukkan Jumlah Produk"
          required
          value="{{ old('order_qty', 0) }}"
        >
      </div>

      <div class="col-md-2 d-flex align-items-end">
        <button class="btn btn-primary w-100">
          <i class="bi bi-save2"></i> Simpan
        </button>
      </div>
    </form>

    {{-- Tabel --}}
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th class="text-center" style="width:60px;">No</th>
            <th>Nama Produk</th>
            <th>Art. Number</th>
            <th>Unit</th>
            <th class="text-end">Order</th>
            <th class="text-end">Harga</th>
            <th class="text-end">Sub Total</th>
            <th class="text-center" style="width:160px;">Aksi</th>
          </tr>
        </thead>

        {{-- TFOOT (setelah thead, sebelum tbody) --}}
        @if($hasItems)
          <tfoot>
            <tr style="border-top:2px solid #dee2e6;">
              <td colspan="4" class="text-end pe-3"><strong>GRAND TOTAL</strong></td>
              <td class="text-end"><strong>{{ number_format($totalQty, 0, ',', '.') }}</strong></td>
              <td class="text-end"><strong>{{ $rupiah($totalHarga) }}</strong></td>
              <td class="text-end"><strong>{{ $rupiah($grandTotal) }}</strong></td>
              <td></td>
            </tr>
          </tfoot>
        @endif

        <tbody>
          @forelse($items as $i => $it)
            @php
              $qty   = (int) ($it->order_qty ?? 0);
              $harga = is_numeric($it->product->harga ?? null) ? (float) $it->product->harga : 0;
              $sub   = $qty * $harga;
            @endphp
            <tr>
              <td class="text-center">{{ $i+1 }}</td>
              <td>{{ $it->product->nama_produk ?? '-' }}</td>
              <td>{{ $it->product->article_number ?? '-' }}</td>
              <td>{{ $it->product->unit ?? '-' }}</td>
              <td class="text-end">{{ number_format($qty, 0, ',', '.') }}</td>
              <td class="text-end">{{ $rupiah($harga) }}</td>
              <td class="text-end">{{ $rupiah($sub) }}</td>
              <td class="text-center">
                {{-- Tombol buka modal edit khusus item ini (tanpa JS dinamis) --}}
                <button type="button" class="btn btn-edit btn-sm"
                        data-bs-toggle="modal"
                        data-bs-target="#modalEditItem{{ $it->id }}">
                  <i class="bi bi-pencil-square"></i>
                </button>

                {{-- Hapus --}}
                <form action="{{ route('skk.items.destroy',[$skk->id,$it->id]) }}"
                      method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus item ini?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-del btn-sm">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center text-muted">Belum ada item.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- Tombol kembali --}}
    <div class="mt-3">
      <a href="{{ route('skk.index') }}" class="btn btn-back">
        <i class="bi bi-arrow-left-short"></i> Kembali
      </a>
    </div>
  </div>
</div>

{{-- ===== Modal Edit: render di LUAR tabel, satu per item (tidak pakai JS) ===== --}}
@foreach($items as $it)
  <div class="modal fade" id="modalEditItem{{ $it->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
      <div class="modal-content">
        <form method="POST" action="{{ route('skk.items.update', [$skk->id, $it->id]) }}">
          @csrf
          @method('PUT')

          <div class="modal-header" style="background:#6f7f86;color:#fff;">
            <h6 class="modal-title">Edit Item Produk</h6>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body row g-3 p-4">
            <div class="col-md-12">
              <label class="form-label">Product</label>
              <select id="edit_supplier_product_id_{{ $it->id }}" name="supplier_product_id" class="form-select" required>
                @foreach($products as $p)
                  <option value="{{ $p->id }}"
                    @selected(($it->supplier_product_id ?? $it->product->id ?? null) == $p->id)>
                    {{ $p->nama_produk }}
                  </option>
                @endforeach
              </select>
            </div>


            <div class="col-md-6">
              <label class="form-label">Order Qty</label>
              <input type="number"
                     name="order_qty"
                     class="form-control"
                     min="0" step="1" required
                     value="{{ $it->order_qty ?? 0 }}">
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
@endforeach
@endsection
