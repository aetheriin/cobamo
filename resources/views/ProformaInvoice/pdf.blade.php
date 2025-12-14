{{-- resources/views/ProformaInvoice/pdf.blade.php --}}
@php
    use Carbon\Carbon;

    // Formatter tanggal aman
    $fmtDate = function ($value) {
        if (empty($value)) return '-';
        try { return Carbon::parse($value)->translatedFormat('l, d F Y'); }
        catch (\Exception $e) { return e($value); }
    };

    $c = $pi->customer;
    $b = $pi->bankcv;

    // Ringkasan items
    $itemsCount  = $pi->items?->count() ?? 0;
    $goodsQty    = $pi->items?->sum('number_of_product') ?? 0;
    $totalCBM    = 0;
    $projectAmount = 0;

    if ($pi->relationLoaded('items')) {
        foreach ($pi->items as $it) {
            $p     = $it->product;
            $qty   = (int)($it->number_of_product ?? 0);
            
            // 1. Ambil data parcel (Terapkan disini)
            $parcel = (int)($it->parcel ?? 0);

            $price = (float)($p->price ?? 0);
            $cbm   = (float)($p->cbm ?? 0);

            $projectAmount += ($qty * $price);
            
            // 2. Update rumus Total CBM: (Qty + Parcel) * CBM
            $totalCBM      += (($qty + $parcel) * $cbm);
        }
    }

    $depositRate   = 0.2897;
    $depositPctTxt = 'Deposit 28,97%';
    $depositAmount = $pi->deposit ?? round($projectAmount * $depositRate, 2);
    $money = fn($v) => '$'.number_format((float)$v, 2, '.', ',');
@endphp

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Proforma Invoice</title>
  <style>
    @page { margin: 20px; }
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    body{
      font-family: Arial, sans-serif;
      font-size: 11px;
      color:#111;
      padding: 20px;
      background-color: #f5f5f5;
    }
    .invoice-container {
      max-width: 1100px;
      margin: 0 auto;
      background-color: white;
      padding: 30px;
    }
    table{ width:100%; border-collapse:collapse; }
    
    /* Header Styles */
    .header {
      display: table;
      width: 100%;
      margin-bottom: 20px;
    }
    .logo-section {
      display: table-cell;
      width: 100%;
      vertical-align: top;
    }
    .company-info {
      display: table-cell;
      width: 40%;
      text-align: right;
      font-size: 10px;
      line-height: 1.5;
      vertical-align: top;
    }
    .company-info p {
      margin: 2px 0;
    }
    
    /* Title */
    .invoice-title {
      text-align: center;
      font-size: 20px;
      font-weight: bold;
      margin: 15px 0;
      letter-spacing: 2px;
    }
    
    /* Main Info Table */
    .main-info-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 0;
      border: 3px solid #000;
    }
    .main-info-table td {
      border: 1px solid #000;
      padding: 10px;
      font-size: 10px;
      vertical-align: middle;
    }
    .label-cell {
      background-color: #fff;
      font-weight: bold;
      width: 15%;
      text-align: left;
      color: #8B4513;
    }
    .value-cell {
      background-color: #fff;
      width: 35%;
    }
    .label-cell-right {
      background-color: #fff;
      font-weight: bold;
      width: 20%;
      text-align: right;
      color: #8B4513;
      padding-right: 10px;
    }
    .value-cell-right {
      background-color: #fff;
      width: 30%;
    }
    
    /* Section Title */
    .section-title {
      text-align: center;
      font-size: 14px;
      font-weight: bold;
      background-color: #000;
      color: white;
      padding: 10px;
      margin: 0;
      letter-spacing: 2px;
    }
    
    /* Payment Table */
    .payment-table {
      width: 100%;
      border-left: 3px solid #000;
      border-right: 3px solid #000;
      border-bottom: 3px solid #000;
      border-collapse: collapse;
      margin-bottom: 0;
    }
    .payment-table td {
      border: 1px solid #000;
      padding: 10px 12px;
      font-size: 11px;
      vertical-align: middle;
    }
    .payment-col1 {
      width: 10%;
      text-align: right;
      color: #8B4513;
      font-weight: normal;
      padding: 15px 12px;
      vertical-align: top;
    }
    .payment-col2 {
      width: 12%;
      text-align: left;
      font-weight: bold;
      padding: 15px 12px;
      vertical-align: top;
    }
    .summary-item {
      padding: 10px 0;
      line-height: 1.8;
    }
    .summary-value {
      padding: 10px 0;
      line-height: 1.8;
    }
    .payment-col3 {
      width: 18%;
      text-align: center;
      color: #00008B;
      font-weight: bold;
      font-size: 11px;
      vertical-align: middle;
    }
    .amount-value {
      display: block;
      font-size: 24px;
      color: #000;
      font-weight: bold;
      margin-top: 15px;
    }
    .payment-col4 {
      text-align: center;
      color: #00008B;
      font-weight: bold;
      font-size: 11px;
    }
    .payment-col5 {
      width: 17%;
      text-align: left;
      color: #8B4513;
      font-weight: normal;
    }
    .payment-col6 {
      width: 33%;
      text-align: left;
      font-weight: bold;
    }
    
    /* Footer Table */
    .footer-table {
      width: 100%;
      border: 3px solid #000;
      border-collapse: collapse;
      margin-bottom: 30px;
    }
    .footer-table td {
      border: 1px solid #000;
      padding: 15px;
      vertical-align: top;
    }
    .notes-cell-top {
      width: 50%;
      font-size: 10px;
      line-height: 1.8;
      padding: 15px;
      vertical-align: top;
      border-bottom: 1px solid #000;
    }
    .notes-cell-bottom {
      font-size: 10px;
      font-style: italic;
      padding: 10px 15px;
      vertical-align: top;
    }
    .signature-cell-top {
      width: 50%;
      text-align: right;
      padding: 15px;
      vertical-align: top;
      border-bottom: 1px solid #000;
    }
    .signature-cell-bottom {
      text-align: center;
      padding: 8px 15px;
      vertical-align: top;
    }
    .signature-date {
      font-size: 11px;
      margin-bottom: 20px;
      text-align: right;
    }
    .signature-row {
      display: table;
      width: 100%;
    }
    .buyer-section {
      display: table-cell;
      width: 50%;
      text-align: center;
      vertical-align: top;
    }
    .buyer-label {
      font-size: 11px;
      margin-bottom: 50px;
    }
    .signature-line-buyer {
      border-bottom: 1px solid #000;
      width: 200px;
      margin: 0 auto;
    }
    .seller-section {
      display: table-cell;
      width: 50%;
      text-align: center;
      vertical-align: top;
    }
    .director-name {
      font-size: 12px;
      font-weight: bold;
      text-decoration: underline;
      margin-bottom: 5px;
    }
    .director-title {
      font-size: 11px;
      font-weight: bold;
      margin-top: 5px;
    }
    
    /* Order List */
    .order-list-title {
      text-align: center;
      font-size: 16px;
      font-weight: bold;
      background-color: #000;
      color: white;
      padding: 12px;
      margin: 30px 0 0 0;
      letter-spacing: 2px;
    }
    .order-list-subtitle {
      text-align: right;
      font-size: 11px;
      font-weight: bold;
      padding: 10px 0;
    }
    
    /* Order Table */
    .order-table {
      width: 100%;
      border-collapse: collapse;
      border: 3px solid #000;
      margin-bottom: 20px;
    }
    .order-table th {
      background-color: #5a8a5a;
      color: white;
      padding: 10px 8px;
      font-size: 11px;
      font-weight: bold;
      border: 1px solid #000;
      text-align: center;
    }
    .order-table td {
      border: 1px solid #000;
      padding: 12px 10px;
      font-size: 10px;
      vertical-align: top;
      text-align: left;
    }
    .order-table td.center {
      text-align: center;
    }
    .product-img {
      width: 90px;
      height: 90px;
      display: block;
      margin: 5px auto;
    }
    .order-table tfoot tr {
      background-color: #c8ddc8;
    }
    .grand-total-label {
      font-weight: bold;
      font-size: 11px;
      text-align: right;
      padding-right: 15px;
    }
    .grand-total-cbm {
      font-weight: bold;
      font-size: 11px;
      text-align: center;
    }
    .grand-total-amount {
      font-weight: bold;
      font-size: 12px;
      text-align: center;
    }
    
    /* Document Footer */
    .document-footer {
      display: table;
      width: 100%;
      font-size: 9px;
      font-style: italic;
      margin-top: 15px;
    }
    .copyright {
      display: table-cell;
      text-align: left;
    }
    
    .mono { font-family: DejaVu Sans Mono, Consolas, monospace; }
    .nowrap { white-space: nowrap; }
      /* ===== Payment (rewrite) ===== */
  .payment-wrap{
    width:100%; border:3px solid #000; border-collapse:collapse; margin:0 0 0 0;
  }
  .payment-wrap td{ border:1px solid #000; vertical-align:top; padding:10px 12px; font-size:11px; }
  .payment-left{ width:42%; }
  .payment-right{ width:58%; }
  .payment-box-title{
    text-align:center; font-weight:bold; font-size:12px; color:#00008B; letter-spacing:.5px;
  }
  .payment-big{
    display:block; margin-top:10px; font-size:24px; font-weight:bold; color:#000;
  }
  .summary-row{ display:table; width:100%; margin:2px 0; }
  .summary-key{ display:table-cell; width:45%; color:#8B4513; }
  .summary-val{ display:table-cell; width:55%; font-weight:bold; }
  .bank-table{ width:100%; border-collapse:collapse; }
  .bank-table td{ border:1px solid #000; padding:10px 12px; font-size:11px; }
  .bank-key{ width:28%; color:#8B4513; }
  .bank-val{ width:72%; font-weight:bold; }
  .mono{ font-family: DejaVu Sans Mono, Consolas, monospace; }

  /* Payment Table - Revised */
    .payment-table {
      width: 100%;
      border: 3px solid #000; /* Garis luar tebal */
      border-collapse: collapse;
      margin-bottom: 20px;
    }
    .payment-table td {
      border: 1px solid #000; /* Garis dalam tipis */
      padding: 5px 10px;
      font-size: 11px;
      vertical-align: middle;
    }
    
    /* Kolom Kiri: Label Summary */
    .col-summary-label {
      width: 12%;
      color: #8B4513;
      vertical-align: top;
      padding-top: 15px;
    }
    .col-summary-val {
      width: 15%;
      font-weight: bold;
      vertical-align: top;
      padding-top: 15px;
    }
    .summary-item { margin-bottom: 8px; }
    
    /* Kolom Tengah: Amount Boxes */
    .col-amount-box {
      width: 20%;
      text-align: center;
      color: #00008B;
      font-weight: bold;
      vertical-align: middle;
    }
    .amount-big {
      display: block;
      font-size: 20px; /* Sedikit dikecilkan agar muat */
      color: #000;
      margin-top: 10px;
    }

    /* Kolom Kanan: Bank Details */
    .col-bank-header {
      color: #00008B;
      font-weight: bold;
      text-align: left;
      padding-left: 10px;
    }
    .col-bank-label {
      width: 15%;
      color: #8B4513;
    }
    .col-bank-val {
      width: 38%;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <div class="invoice-container">
    {{-- HEADER --}}
    <div class="header">
      <div class="logo-section">
          @php
              // Path logo baru di storage
              $logoPath = storage_path('logo/NurissahLogo.png');
          @endphp

          @if (file_exists($logoPath))
              <img src="{{ $logoPath }}" alt="Company Logo" width="170" style="margin-top:5px;">
          @else
              <div style="font-size:18px; font-weight:bold;">NURISSAH</div>
          @endif
      </div>

      <div class="company-info">
        @if($profile)
          <p><strong>Address :</strong> {{ $profile->address }}</p>
          <p><strong>Mail to :</strong> {{ $profile->email }}</p>
          <p><strong>Fax :</strong> {{ $profile->fax }}</p>
        @else
          <p><em>Company profile not found</em></p>
        @endif
      </div>

    </div>

    <h1 class="invoice-title">PROFORMA INVOICE</h1>

    {{-- MAIN INFO TABLE --}}
    <table class="main-info-table">
      <tr>
        <td class="label-cell" rowspan="2">APPLICANT</td>
        <td class="value-cell" rowspan="2">{{ $c->applicant ?? '-' }}</td>
        <td class="label-cell-right">PROFORMA NO</td>
        <td class="value-cell-right">{{ $pi->code ?? ('PI-'.$pi->id) }}</td>
      </tr>
      <tr>
        <td class="label-cell-right">PURCHASE ORDER NO</td>
        <td class="value-cell-right">{{ $c->purchase_order_no ?? '-' }}</td>
      </tr>
      <tr>
        <td class="label-cell" rowspan="3">ADDRESS</td>
        <td class="value-cell" rowspan="3">
          {{ $c->address ?? '-' }}
          @if(!empty($c?->vat_number))<br>VAT N. {{ $c->vat_number }}@endif
        </td>
        <td class="label-cell-right">DATE OF ORDER</td>
        <td class="value-cell-right">{{ $fmtDate($c?->date_of_order ?? null) }}</td>
      </tr>
      <tr>
        <td class="label-cell-right">CARGO READY</td>
        <td class="value-cell-right">{{ $fmtDate($c?->cargo_ready ?? null) }}</td>
      </tr>
      <tr>
        <td class="label-cell-right">LATEST SHIPMENT</td>
        <td class="value-cell-right">{{ $fmtDate($c?->latest_shipment ?? null) }}</td>
      </tr>
      <tr>
        <td class="label-cell" rowspan="3">PAYMENT TERM</td>
        <td class="value-cell" rowspan="3">{{ $c->payment_term ?? '-' }}</td>
        <td class="label-cell-right">PORT OF LOADING</td>
        <td class="value-cell-right">{{ $c->port_of_loading ?? '-' }}</td>
      </tr>
      <tr>
        <td class="label-cell-right">PORT OF DELIVERY</td>
        <td class="value-cell-right">{{ $c->port_of_delivery ?? '-' }}</td>
      </tr>
      <tr>
        <td class="label-cell-right">INCOTERM</td>
        <td class="value-cell-right">{{ $c->incoterm ?? '-' }}</td>
      </tr>
    </table>

    {{-- PAYMENT DETAIL --}}
    <h2 class="section-title">PAYMENT DETAIL</h2>

    <table class="payment-table">
      {{-- ROW 1: Header Bank & Project Amount Top --}}
      <tr>
        {{-- Kiri 1 & 2: Summary (Span 6 baris ke bawah) --}}
        <td class="col-summary-label" rowspan="6">
          <div class="summary-item">Item Qty</div>
          <div class="summary-item">Goods Qty</div>
          <div class="summary-item">Total CBM</div>
          <div class="summary-item">Total Order</div>
        </td>
        <td class="col-summary-val" rowspan="6">
          <div class="summary-item">{{ number_format($itemsCount) }} Item(s)</div>
          <div class="summary-item">
            {{ number_format($pi->items->sum('number_of_product') + $pi->items->sum('parcel')) }} Pcs
          </div>
          
          {{-- FIX: Ambil langsung total_cbm dari tabel pi_items dan ubah ke 0 desimal --}}
          @php
            $totalCBM = $pi->items->sum('total_cbm');
          @endphp
          <div class="summary-item">{{ number_format((float)($totalCBM ?? 0), 2, '.', ',') }}</div>

          
          <div class="summary-item">{{ $money($projectAmount) }}</div>
        </td>

        {{-- Tengah: Project Amount (Span 3 baris: Header, Bank Name, Acc No) --}}
        <td class="col-amount-box" rowspan="3">
          Project Amount<br>
          <span class="amount-big">{{ $money($projectAmount) }}</span>
        </td>

        {{-- Kanan: Header Bank --}}
        <td class="col-bank-header" colspan="2">
            Please Kindly Transfer to Following Bank:
        </td>
      </tr>

      {{-- ROW 2: Bank Name --}}
      <tr>
        <td class="col-bank-label">Bank Name</td>
        <td class="col-bank-val">{{ $b->bank_name ?? '-' }}</td>
      </tr>

      {{-- ROW 3: Account No --}}
      <tr>
        <td class="col-bank-label">Account No</td>
        <td class="col-bank-val">{{ $b->account_no ?? '-' }}</td>
      </tr>

      {{-- ROW 4: Deposit Box & Account Name --}}
      <tr>
        {{-- Tengah Bawah: Deposit (Span 3 baris: Acc Name, Swift, Address) --}}
        <td class="col-amount-box" rowspan="3">
          {{ $depositPctTxt }}<br>
          <span class="amount-big">{{ $money($depositAmount) }}</span>
        </td>

        {{-- Kanan --}}
        <td class="col-bank-label">Account Name</td>
        <td class="col-bank-val">{{ $b->account_name ?? '-' }}</td>
      </tr>

      {{-- ROW 5: SWIFT Code --}}
      <tr>
        <td class="col-bank-label">SWIFT Code</td>
        <td class="col-bank-val">{{ $b->swift_code ?? '-' }}</td>
      </tr>

      {{-- ROW 6: Address --}}
      <tr>
        <td class="col-bank-label" style="height: 50px; vertical-align: top;">Address</td>
        <td class="col-bank-val" style="vertical-align: top;">{{ $b->bank_address ?? '-' }}</td>
      </tr>
    </table>

    {{-- FOOTER WITH NOTES & SIGNATURE --}}
    <table class="footer-table">
      <tr>
        <td class="notes-cell-top">
          <strong>Notes:</strong><br>
          Please kindly check and sign it with chop then send it back to CV. NURISSAH INDOMAKMUR by e-mail.<br>
          The goods as ordered in this PI and it cannot be canceled by buyer without exception.
        </td>
        <td class="signature-cell-top">
          <div class="signature-date">Cirebon, {{ now()->format('d F Y') }}</div>
          <div class="signature-row">
            <div class="buyer-section">
              <div class="buyer-label">Buyer</div>
              <div class="signature-line-buyer"></div>
            </div>
            <div class="seller-section">
              @php
                  // Path tanda tangan baru di storage
                  $ttdPath = storage_path('ttd/ttd.png');
              @endphp

              @if(file_exists($ttdPath))
                  <img src="{{ $ttdPath }}" alt="Director Signature" width="150" style="margin-bottom:5px;">
              @endif

              <div class="director-name">SAMSUDIN</div>
              <div class="director-title">DIRECTOR</div>
            </div>

          </div>
        </td>
      </tr>
      <tr>
        <td class="notes-cell-bottom">
          <em>Working site: {{ $c->working_site ?? 'KRN' }}</em>
        </td>
        <td class="signature-cell-bottom"></td>
      </tr>
    </table>

  {{-- ORDER LIST --}}
    @if(($pi->items?->count() ?? 0) > 0)
      <h2 class="order-list-title">ORDER LIST</h2>
      <div class="order-list-subtitle">{{ $c->applicant ?? '-' }} - PI Nr. {{ $pi->code ?? ('PI-'.$pi->id) }}</div>

      <table class="order-table">
        <thead>
          <tr>
            {{-- Total sekarang jadi 9 Kolom --}}
            <th>No</th>
            <th>Article Numb.</th>
            <th>Product Description</th>
            <th>Product Detail</th>
            <th>Number of Product</th>
            <th>Parcel</th>
            <th>Price</th>
            {{-- Kolom CBM Satuan Dihapus --}}
            <th>Total<br>CBM</th>
            <th>Amount</th>
          </tr>
        </thead>
        <tbody>
          @foreach($pi->items as $i => $it)
            @php
              $p = $it->product;
              $qty = (int)($it->number_of_product ?? 0);
              
              // Ambil Parcel sebagai angka
              $parcelQty = (int)($it->parcel ?? 0);
              
              $price = (float)($p->price ?? 0);
              $cbm = (float)($p->cbm ?? 0); // Tetap diambil untuk hitungan rumus
              
              $amount = $qty * $price;
              
              // RUMUS TETAP JALAN: (Qty + Parcel) * CBM
              $totalItemCBM = ($qty + $parcelQty) * $cbm;
              
              $img = $p?->image_path ? public_path('storage/'.$p->image_path) : null;
            @endphp
            <tr>
              <td class="center">{{ $i+1 }}</td>
              
              {{-- Article --}}
              <td>
                {{ $p->article_number ?? '-' }}<br>
                @if($img && file_exists($img))
                  <div class="product-img">
                    <img src="{{ $img }}" alt="" width="80">
                  </div>
                @endif
              </td>

              {{-- Description --}}
              <td>
                {{ $p->product_description ?? '-' }}<br>
                @if(!empty($p->size))Size: {{ $p->size }}<br>@endif
                @if(!empty($p->color))Color: {{ $p->color }}<br><br>@endif
                @if(!empty($p->remarks))
                  Remarks:<br>{{ $p->remarks }}
                @endif
              </td>

              {{-- Product Detail --}}
              <td>{{ $p->product_detail ?? '-' }}</td>
              
              {{-- Order Detail (Qty) --}}
              <td>
                {{ number_format($qty) }} Pcs
              </td>

              {{-- Parcel --}}
              <td>
                 @if(!empty($it->parcel))
                   {{ $it->parcel }} Pcs/Wrappedby paper
                 @else
                   -
                 @endif
              </td>

              {{-- Price --}}
              <td class="center">{{ $money($price) }}</td>

              {{-- Kolom CBM Satuan DIHILANGKAN DI SINI --}}

              {{-- Total CBM Baris (3 Desimal) --}}
              <td class="center">
                {{ number_format((float)($it->total_cbm ?? 0), 2, ',', '.') }}
              </td>


              {{-- Amount --}}
              <td class="center">{{ $money($amount) }}</td>
            </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr>
            <td colspan="7" class="grand-total-label">Grand Total</td>
            {{-- Jumlah semua total_cbm (3 Desimal) --}}
            <td class="center">{{ number_format((float)($totalCBM ?? 0), 2, ',', '.') }}</td>

            {{-- Jumlah total amount --}}
            <td class="grand-total-amount">{{ $money($projectAmount) }}</td>
          </tr>
        </tfoot>

      </table>
    @endif
    
    {{-- DOCUMENT FOOTER --}}
    <div class="document-footer">
      <div class="copyright">© CV. Nurissah Indomakmur {{ date('Y') }} | Proforma Invoice</div>
    </div>
  </div>
</body>
</html>