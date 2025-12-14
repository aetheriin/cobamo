<?php

namespace App\Http\Controllers;

use App\Models\Skk;
use App\Models\Supplier;
use App\Models\Pi; 
use App\Models\ProfileCv;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Illuminate\Pagination\Paginator;

class SkkController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // List SKK
    public function index()
    {
        Paginator::useBootstrapFive();
        $items     = Skk::with('supplier')->orderByDesc('id')->paginate(10);
        $suppliers = Supplier::orderBy('nama_supplier')->get();
        $pi       = Pi::orderBy('id')->get();
        return view('skk.index', compact('items','suppliers','pi'));
    }

    // Simpan header SKK
    public function store(Request $request)
    {
        $data = $request->validate([
            'supplier_id'          => ['required','exists:suppliers,id'],
            'tanggal_skk'          => ['nullable','date'],
            'batas_waktu_produksi' => ['nullable','date'],
            'pi_id'                => ['nullable','exists:pi,id'],
        ]);

        // generate kode jika perlu
        $data['code'] = 'SKK-'.date('Y').'-'.str_pad((Skk::max('id') ?? 0) + 1, 3, '0', STR_PAD_LEFT);

        Skk::create($data);
        return back()->with('success','SKK berhasil ditambahkan.');
    }

    // Update header SKK
    public function update(Request $request, Skk $skk)
    {
        $data = $request->validate([
            'supplier_id'          => ['required','exists:suppliers,id'],
            'tanggal_skk'          => ['nullable','date'],
            'batas_waktu_produksi' => ['nullable','date'],
            'pi_id'                => ['nullable','exists:pi,id'],
        ]);

        $skk->update($data);
        return back()->with('success','SKK berhasil diperbarui.');
    }

    // Hapus SKK
    public function destroy(Skk $skk)
    {
        $skk->delete();
        return back()->with('success','SKK berhasil dihapus.');
    }

    // (opsional) Jika kamu pakai show untuk redirect ke halaman items
    public function show(Skk $skk)
    {
        return redirect()->route('skk.items.index', $skk);
    }

public function print(Skk $skk)
{
    $skk->load(['supplier', 'items.product', 'pi.customer']); // <— tambahkan .customer

    $profile = ProfileCv::first();

    $pdf = Pdf::loadView('skk.pdf', compact('skk', 'profile'))
              ->setPaper('a4', 'portrait');

    $raw  = 'SKK-'.($skk->code ?? ('ID-'.$skk->id));
    $safe = Str::slug($raw, '-');

    return $pdf->download($safe.'.pdf');
}


}
