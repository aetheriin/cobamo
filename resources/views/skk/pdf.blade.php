{{-- resources/views/skk/pdf.blade.php --}}
@php
    use Carbon\Carbon;

    // ===== Helper Tanggal =====
    $tgl = function ($val, $fallback = '-') {
        if (empty($val)) return $fallback;
        try {
            return Carbon::parse($val)->locale('id')->isoFormat('dddd, D MMMM Y');
        } catch (\Throwable $e) {
            return (string) $val;
        }
    };

    // ===== Helper Rupiah =====
    $rupiah = function ($n) {
        return 'Rp' . number_format((float)$n, 2, ',', '.');
    };

    // ===== LOGIC GAMBAR LOGO (BASE64) =====
    // Path sesuai request Anda
    $pathLogo = 'D:\web\cobamo\CV_Nurissah_Indomakmur\cobamo\storage\logo\NurissahLogo.png';
    
    // Alternatif: Jika ingin path dinamis sesuai folder project (rekomendasi)
    // $pathLogo = base_path('storage/logo/NurissahLogo.png');

    $logoSrc = '';
    if (file_exists($pathLogo)) {
        $type = pathinfo($pathLogo, PATHINFO_EXTENSION);
        $data = file_get_contents($pathLogo);
        $base64 = base64_encode($data);
        $logoSrc = 'data:image/' . $type . ';base64,' . $base64;
    }

    // ===== Data Calculation =====
    $supplier   = $skk->supplier;
    $items      = $skk->items ?? collect();
    $models     = $items->count();
    $totalQty   = (int) $items->sum('order_qty');
    
    $grandTotal = 0;
    $sumHargaSatuan = 0; 

    foreach ($items as $it) {
        $qty    = (int)($it->order_qty ?? 0);
        $harga  = (float)($it->product->harga ?? 0);
        
        $grandTotal += ($qty * $harga);
        $sumHargaSatuan += $harga; 
    }
@endphp

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Kontrak Kerja</title>
    <style>
        @page { margin: 20px 25px; }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #000;
            line-height: 1.2;
        }

        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 3px 5px; vertical-align: middle; }
        
        .bold { font-weight: bold; }
        .center { text-align: center; }
        .right { text-align: right; }
        
        /* Header Atas */
        .header-table td { border: none; padding-bottom: 5px; }
        .company-info { font-size: 10px; line-height: 1.3; text-align: right; }
        
        /* Judul SKK */
        .main-title {
            background-color: #000;
            color: #fff;
            font-weight: bold;
            text-align: center;
            padding: 5px;
            font-size: 14px;
            text-transform: uppercase;
            border: 1px solid #000;
            margin-bottom: 8px;
        }

        /* Tabel Data */
        .data-table { 
            border: 2px solid #000; 
            margin-bottom: 10px;
            page-break-inside: avoid;
        }
        .data-table td { border: 1px solid #000; }
        .bg-gray { background-color: #d9d9d9; font-weight: bold; }

        .contract-value {
            font-size: 18px;
            font-weight: bold;
            text-align: center;
        }

        .terms-list { margin: 0 0 0 18px; padding: 0; }
        .terms-list li { margin-bottom: 2px; text-align: justify; line-height: 1.3; }

        .signature-table { margin-top: 15px; page-break-inside: avoid; }
        .signature-table td { border: none; text-align: center; }
        .signature-line { border-bottom: 2px solid #000; width: 80%; margin: 0 auto; margin-top: 50px; }

        /* CSS Lampiran */
        .lampiran-header { margin-top: 40px; margin-bottom: 5px; border: none; }
        .lampiran-header td { border: none; padding: 2px 0; }

        .items-table { width: 100%; border-collapse: collapse; font-size: 10px; }
        .items-table thead th {
            background-color: #021a30; 
            color: #ffffff;
            font-weight: bold;
            text-align: left;
            padding: 6px 4px;
            border: none;
        }
        .items-table thead th.right { text-align: right; }
        .items-table thead th.center { text-align: center; }
        .items-table tbody td {
            padding: 6px 4px;
            border-bottom: 1px solid #8e9aaf;
            color: #000;
        }
        .grand-total-row td {
            border-top: 3px double #000;
            border-bottom: 1px solid #000;
            font-weight: bold;
            padding: 8px 4px;
            color: #000;
        }
    </style>
</head>
<body>

    {{-- ====== HEADER: LOGO & ALAMAT ====== --}}
    <table class="header-table">
        <tr>
            <td style="width: 50%;">
                @if(!empty($logoSrc))
                    {{-- Logo ditampilkan di sini --}}
                    <img src="{{ $logoSrc }}" style="max-height: 150px; width: auto;" alt="Logo Nurissah">
                @else
                    {{-- Fallback jika gambar tidak ditemukan --}}
                    <h1 style="color: #bf8f00; font-size: 28px; margin: 0;">nurissah</h1>
                @endif
            </td>
            <td style="width: 50%;">
            <div class="company-info">
                @if($profile)
                @if($profile->address)
                    <div class="bold">Office : {{ $profile->address }}</div>
                @endif

                {{-- Tel belum ada kolomnya, hapus/beri fallback --}}
                {{-- <div>Tel : {{ $profile->tel }}</div> --}}
                <div>Tel : -</div>

                @if($profile->fax)
                    <div>Fax : {{ $profile->fax }}</div>
                @endif

                @if($profile->email)
                    <div>Email : {{ $profile->email }}</div>
                @endif
                @else
                <div><em>Company profile not found</em></div>
                @endif
            </div>
            </td>



        </tr>
    </table>

    <div class="main-title">SURAT KONTRAK KERJA</div>

    {{-- ====== INFO SKK ====== --}}
    <table class="data-table">
        <tr>
        <td class="bold" style="width: 20%;">No. SKK</td>
        <td class="bold">{{ $skk->supplier->no_skk ?? '-' }}</td>
        </tr>

        <tr>
            <td class="bold">Tanggal SKK</td>
            <td class="bold">{{ $tgl($skk->tanggal_skk) }}</td>
        </tr>
        <tr>
        <td class="bold">PI-Number // Buyer RN.</td>
        <td class="bold">
            {{ $skk->pi->code ?? 'PI-061/NIM-PI/2025' }} -
            {{ data_get($skk, 'pi.customer.applicant', 'Data tidak ditemukan') }}
        </td>
        </tr>



    </table>

    {{-- ====== INFO SUPPLIER ====== --}}
    <table class="data-table">
        <tr class="bg-gray">
            <td colspan="4">CV. Nurissah Indomakmur menugaskan kepada:</td>
        </tr>
        <tr>
            <td class="bold" style="width: 15%;">Nama Supplier</td>
            <td style="width: 35%;">{{ $supplier->nama_supplier ?? '-' }}</td>
            <td class="bold" style="width: 15%;">No. Kontak</td>
            <td style="width: 35%;">{{ $supplier->telepon_supplier ?? '-' }}</td>
        </tr>
        <tr>
            <td class="bold">Alamat</td>
            <td>{{ $supplier->alamat_supplier ?? '-' }}</td>
            <td class="bold">Produk Kerja</td>
            <td class="bold">{{ $supplier->produk_kerja ?? 'Rangka Rotan' }}</td>
        </tr>
    </table>

    {{-- ====== RINCIAN & NILAI ====== --}}
    <table class="data-table">
        <tr class="bg-gray">
            <td colspan="4">Untuk mengerjakan produk dengan rincian sebagai berikut:</td>
        </tr>
        <tr>
            <td style="width: 20%;">Jumlah Item</td>
            <td class="bold" style="width: 30%;">{{ $models }} Model</td>
            
            <td colspan="2" rowspan="3" style="vertical-align: top; padding: 0; width: 50%;">
                <div style="padding: 5px 10px; text-align: right; font-weight: bold; font-size: 11px;">
                    Nilai Kontrak
                </div>
                <div class="contract-value" style="padding: 12px 0;">
                    {{ $rupiah($grandTotal) }}
                </div>
            </td>
        </tr>
        <tr>
            <td>Total Order</td>
            <td class="bold">{{ number_format($totalQty, 0, ',', '.') }} Pcs</td>
        </tr>
        <tr>
            <td>Batas Waktu Produksi</td>
            <td class="bold">{{ $tgl($skk->batas_waktu_produksi) }}</td>
        </tr>
    </table>

    {{-- ====== KETENTUAN ====== --}}
    <div style="margin-bottom: 10px;">
        <div class="bold" style="margin-bottom: 5px;">Ketentuan surat kontrak kerja ini adalah sebagai berikut:</div>
        <ol class="terms-list">
            <li>Semua produk yang di maksud dalam SKK ini harus telah selesai pada waktu yang ditentukan</li>
            <li>Bila produk yang dimaksud belum selesai dalam jangka waktu yang telah ditentukan, maka <span class="bold">CV. Nurissah</span> berhak memberikan sanksi/claim/pembatalan terhadap isi kontrak ini</li>
            <li>Bentuk dan ukuran produk harus sesuai dengan contoh yang telah disetujui <span class="bold">CV. Nurissah</span>, atau sesuai dengan spesifikasi yang telah disepakati bersama</li>
            <li><span class="bold">CV. Nurissah</span> berhak menolak produk yang tidak sesuai dengan spesifikasi yang telah ditentukan</li>
            <li>Produk yang mendapat penolakan, diizinkan untuk diperbaiki jika memungkinkan. Segala bentuk beban perbaikan menjadi tanggung jawab <span class="bold">Supplier</span></li>
        </ol>
        <div style="margin-top: 5px;">Demikian Surat Kontrak Kerja (SKK) ini dibuat atas kesepakatan bersama</div>
    </div>

    {{-- ====== TANDA TANGAN ====== --}}
    <table class="signature-table">
        <tr>
            <td style="width: 50%;">
                <div class="bold">Subkontraktor</div>
                <div style="height: 60px;"></div>
                <div class="signature-line">{{ $supplier->nama_supplier ?? '' }}</div>
            </td>
            <td style="width: 50%;">
                <div>Cirebon, {{ $tgl($skk->tanggal_skk ?? now()) }}</div>
                <div class="bold">CV. Nurissah Indomakmur</div>
                <div style="height: 60px;"></div>
                <div class="signature-line">SAM SUDIN</div>
            </td>
        </tr>
    </table>

    {{-- ====== LAMPIRAN ====== --}}
    <table class="lampiran-header">
        <tr>
            <td class="bold" style="width: 60%;">
                Lampiran Detail Produk:
                {{ $skk->supplier->no_skk ?? '-' }}
                
            </td>

            <td class="bold right" style="width: 40%;">
                {{ $tgl($skk->tanggal_skk) }}
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 80px;">Order Sequel</th>
                <th style="width: 100px;">Art. Number</th>
                <th>Nama Produk</th>
                <th class="center" style="width: 40px;">Unit</th>
                <th class="right" style="width: 50px;">Order<br>Qty</th>
                <th class="right" style="width: 100px;">Harga</th>
                <th class="right" style="width: 120px;">Subtotal Harga</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $i => $it)
                @php
                    $h = (float)($it->product->harga ?? 0);
                    $q = (int)($it->order_qty ?? 0);
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $it->product->article_number ?? '006-45935' }}</td>
                    <td>{{ $it->product->nama_produk ?? 'Cabecero Ratan Bahan' }}</td>
                    <td class="center">{{ $it->product->unit ?? 'Pcs' }}</td>
                    <td class="right">{{ $q }}</td>
                    <td class="right">{{ $rupiah($h) }}</td>
                    <td class="right">{{ $rupiah($q * $h) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="grand-total-row">
                <td colspan="4" style="border-left: none; border-right: none;">Grand Total</td>
                <td class="right">{{ number_format($totalQty) }}</td>
                <td class="right">{{ $rupiah($sumHargaSatuan) }}</td>
                <td class="right">{{ $rupiah($grandTotal) }}</td>
            </tr>
        </tfoot>
    </table>

</body>
</html>