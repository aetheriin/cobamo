<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

class DataSupplierController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }

    public function index()
    {
        Paginator::useBootstrapFive();
        $items = Supplier::orderBy('id')->paginate(10);
        return view('beranda.supplier', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'no_skk'           => ['required','string','max:255'],
            'tanggal_skk'      => ['nullable','date'],
            'nama_supplier'    => ['required','string','max:255'],
            'alamat_supplier'  => ['nullable','string','max:255'],
            'telepon_supplier' => ['nullable','string','max:255'],
            'produk_kerja'     => ['nullable','string','max:255'],
            'modal_source'     => ['nullable','string'],
        ]);

        Supplier::create($data);
        return back()->with('success','Data supplier berhasil ditambahkan.');
    }

    public function update(Request $request, Supplier $supplier)
    {
        $data = $request->validate([
            'no_skk'           => ['required','string','max:255'],
            'tanggal_skk'      => ['nullable','date'],
            'nama_supplier'    => ['required','string','max:255'],
            'alamat_supplier'  => ['nullable','string','max:255'],
            'telepon_supplier' => ['nullable','string','max:255'],
            'produk_kerja'     => ['nullable','string','max:255'],
            'modal_source'     => ['nullable','string'],
        ]);

        $supplier->update($data);
        return back()->with('success','Data supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return back()->with('success','Data supplier berhasil dihapus.');
    }
}
