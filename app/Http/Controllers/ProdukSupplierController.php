<?php

namespace App\Http\Controllers;

use App\Models\SupplierProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Pagination\Paginator;


class ProdukSupplierController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /** LIST */
    public function index()
    {
        Paginator::useBootstrapFive();
        $items = SupplierProduct::orderBy('id')->paginate(10);
        return view('beranda.produk_supplier', compact('items'));
    }

    /** CREATE */
    public function store(Request $request)
    {
        $data = $request->validate([
            'article_number' => ['required','string','max:255'],
            'nama_produk'    => ['required','string','max:255'],
            'unit'           => ['nullable','string','max:255'],
            'harga'          => ['nullable','numeric'],
            'modal_source'   => ['nullable','string'],
        ]);

        SupplierProduct::create($data);

        return back()->with('success', 'Berhasil menambahkan produk supplier.');
    }

    /**
     * UPDATE
     * Penting: parameter harus bernama $produk_supplier agar match dengan {produk_supplier}
     * dari Route::resource('produk-supplier', ...).
     */
    public function update(Request $request, SupplierProduct $produk_supplier)
    {
        $data = $request->validate([
            'article_number' => ['required','string','max:255'],
            'nama_produk'    => ['required','string','max:255'],
            'unit'           => ['nullable','string','max:255'],
            'harga'          => ['nullable','numeric'],
            'modal_source'   => ['nullable','string'],
        ]);

        try {
            $produk_supplier->update($data);
            return back()->with('success', 'Berhasil memperbarui produk supplier.');
        } catch (\Throwable $e) {
            Log::error('Gagal update produk supplier', ['err' => $e->getMessage()]);
            return back()->with('error', 'Gagal memperbarui produk supplier.');
        }
    }

    /**
     * DELETE
     * Parameter juga harus $produk_supplier untuk binding yang benar.
     */
    public function destroy(SupplierProduct $produk_supplier)
    {
        try {
            $produk_supplier->delete();
            return back()->with('success', 'Berhasil menghapus produk supplier.');
        } catch (\Throwable $e) {
            Log::error('Gagal hapus produk supplier', ['err' => $e->getMessage()]);
            return back()->with('error', 'Gagal menghapus produk supplier.');
        }
    }
}
