<?php

namespace App\Http\Controllers;

use App\Models\Skk;
use App\Models\SkkItem;
use App\Models\SupplierProduct;
use Illuminate\Http\Request;

class SkkItemController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /** Halaman "Data List Produk Supplier" (tanpa filter supplier) */
    public function index(Skk $skk)
    {
        $skk->load(['supplier','items.product']);
        $products = SupplierProduct::orderBy('article_number')->get();
        return view('skk.items', compact('skk','products'));
    }

    /** Tambah/overwrite item pada SKK */
    public function store(Request $request, Skk $skk)
    {
        $data = $request->validate([
            'supplier_product_id' => ['required','exists:supplier_products,id'],
            'order_qty'           => ['required','integer','min:0'],
        ]);

        SkkItem::updateOrCreate(
            ['skk_id' => $skk->id, 'supplier_product_id' => $data['supplier_product_id']],
            ['order_qty' => $data['order_qty']]
        );

        return back()->with('success', 'Item berhasil ditambahkan/diupdate.');
    }

    /** Update item spesifik via /skk/{skk}/items/{item} */
    public function update(Request $request, $skk_id, $item_id)
    {
        $item = \App\Models\SkkItem::findOrFail($item_id);
        if ((int)$item->skk_id !== (int)$skk_id) abort(404);

        $data = $request->validate([
            'order_qty'           => ['required','integer','min:0'],
            'supplier_product_id' => ['required','exists:supplier_products,id'],
        ]);

        $item->update($data);

        return back()->with('success', 'Item berhasil diperbarui.');
    }


    /**
     * Fallback UPDATE bila form mengirim ke /skk/{skk}/items (tanpa {item})
     * Cari item berdasarkan (skk_id, supplier_product_id).
     */
    public function updateByProduct(Request $request, Skk $skk)
    {
        $data = $request->validate([
            'supplier_product_id' => ['required','exists:supplier_products,id'],
            'order_qty'           => ['required','integer','min:0'],
        ]);

        $item = SkkItem::where('skk_id', $skk->id)
                       ->where('supplier_product_id', $data['supplier_product_id'])
                       ->first();

        if (!$item) {
            // Jika item belum ada, kamu bisa pilih: abort(404) atau buat baru.
            // Di sini kita buat baru supaya UX mulus.
            $item = SkkItem::create([
                'skk_id'              => $skk->id,
                'supplier_product_id' => (int)$data['supplier_product_id'],
                'order_qty'           => (int)$data['order_qty'],
            ]);
        } else {
            $item->update([
                'order_qty'           => (int)$data['order_qty'],
                'supplier_product_id' => (int)$data['supplier_product_id'],
            ]);
        }

        return back()->with('success', 'Item berhasil diperbarui (fallback).');
    }

    /** Hapus item */
    public function destroy(Skk $skk, SkkItem $item)
    {
        abort_unless($item->skk_id === $skk->id, 404);
        $item->delete();

        return back()->with('success', 'Item berhasil dihapus.');
    }
}
