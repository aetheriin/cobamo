<?php

namespace App\Http\Controllers;

use App\Models\Pi;
use App\Models\Customer;
use App\Models\BankCv;
use App\Models\ProfileCv;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Illuminate\Pagination\Paginator;


class PiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /** LIST */
    public function index()
    {
        Paginator::useBootstrapFive();
        $pis = Pi::with(['customer','bankcv'])->orderByDesc('id')->paginate(10);
        $customers = Customer::orderBy('applicant')->get();
        $banks     = BankCv::orderBy('bank_name')->get();


        return view('ProformaInvoice.index', compact('pis','customers','banks'));
    }

    /** CREATE (store) */
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => ['required','exists:customers,id'],
            'bankcv_id'   => ['required','exists:bank_cvs,id'],
            'deposit'     => ['nullable','numeric','min:0'],
            'modal_source'=> ['nullable','string'],
        ]);

        // generate kode contoh: NOMIN-2025/PI-001
        $count        = Pi::count() + 1;
        $data['code'] = 'NOMIN-'.date('Y').'/PI-'.str_pad($count, 3, '0', STR_PAD_LEFT);

        Pi::create($data);

        return back()->with('success','Proforma Invoice berhasil ditambahkan.');
    }

    /** SHOW (detail / order list per PI) */
    public function show(Pi $pi)
    {
        $pi->load(['customer','bankcv']);
        return view('ProformaInvoice.show', compact('pi'));
    }

    /** UPDATE */
    public function update(Request $request, Pi $pi)
    {
        $data = $request->validate([
            'customer_id' => ['required','exists:customers,id'],
            'bankcv_id'   => ['required','exists:bank_cvs,id'],
            'deposit'     => ['nullable','numeric','min:0'],
            'modal_source'=> ['nullable','string'],
        ]);

        $pi->update($data);

        return back()->with('success','Proforma Invoice berhasil diperbarui.');
    }

    /** DELETE */
    public function destroy(Pi $pi)
    {
        $pi->delete();

        return back()->with('success','Proforma Invoice berhasil dihapus.');
    }

    /** HALAMAN PRODUK / ORDER LIST */
    public function products(Pi $pi)
    {
        // Jika sudah ada relasi items: $pi->load(['customer','bankcv','items']);
        $pi->load(['customer','bankcv']); // sementara
        return view('ProformaInvoice.products', compact('pi'));
    }

    /** PRINT PDF */
    public function print(Pi $pi)
    {
        // kalau ingin tabel item tampil, load juga relasi items.product
        $pi->load(['customer','bankcv','items.product',]);
        $profile = ProfileCv::first();


        $pdf = Pdf::loadView('ProformaInvoice.pdf', compact('pi', 'profile'))
                ->setPaper('a4', 'portrait');

        // aman dari karakter ilegal
        $rawName  = 'PI-'.($pi->code ?? $pi->id);
        $safeName = Str::slug($rawName, '-');

        return $pdf->download($safeName.'.pdf');
    }
}
