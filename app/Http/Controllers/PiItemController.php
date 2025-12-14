<?php

namespace App\Http\Controllers;

use App\Models\Pi;
use App\Models\PiItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;

class PiItemController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // List + form
    public function index(Pi $pi)
    {
        Paginator::useBootstrapFive();

        // Load relasi yang diperlukan
        $pi->load(['customer', 'bankcv', 'items.product']);

        // Untuk dropdown lebih baik ambil semua (atau batasi kolom)
        $products = Product::orderBy('article_number')
            ->get(['id', 'article_number', 'product_description']);


        return view('ProformaInvoice.products', compact('pi', 'products'));
    }

    public function store(Request $request, Pi $pi)
    {
        // Normalisasi desimal: "0,30" -> "0.30"
        if ($request->filled('total_cbm')) {
            $request->merge([
                'total_cbm' => str_replace(',', '.', $request->input('total_cbm')),
            ]);
        }

        $data = $request->validate([
            'product_id'        => ['required', 'exists:products,id'],
            'number_of_product' => ['nullable', 'integer', 'min:0'],
            'parcel'            => ['nullable', 'integer', 'min:0'],
            'modal_source'      => ['nullable', 'string'],
            // Gunakan decimal agar tidak menerima "1e3" dan batasi 3 digit desimal
            'total_cbm'         => ['nullable', 'decimal:0,3', 'gte:0'],
        ]);

        // Cast ringan (hindari string kosong)
        if (array_key_exists('total_cbm', $data) && $data['total_cbm'] !== null && $data['total_cbm'] !== '') {
            $data['total_cbm'] = (float) $data['total_cbm'];
        } else {
            $data['total_cbm'] = null;
        }

        $data['pi_id'] = $pi->id;
        PiItem::create($data);

        // Amanin pemanggilan kalkulasi
        try {
            $pi->recalcDeposit();
        } catch (\Throwable $e) {
            // log saja; jangan ganggu flow pengguna
            \Log::error('recalcDeposit gagal: '.$e->getMessage(), ['pi_id' => $pi->id]);
        }

        return back()->with('success', 'Item Order List berhasil ditambahkan & total deposit diperbarui.');
    }

    public function update(Request $request, Pi $pi, PiItem $item)
    {
        abort_unless($item->pi_id === $pi->id, 404);

        if ($request->filled('total_cbm')) {
            $request->merge([
                'total_cbm' => str_replace(',', '.', $request->input('total_cbm')),
            ]);
        }

        $data = $request->validate([
            // Jadikan opsional saat update (kadang hanya ubah cbm)
            'product_id'        => ['sometimes', 'required', 'exists:products,id'],
            'number_of_product' => ['nullable', 'integer', 'min:0'],
            'parcel'            => ['nullable', 'integer', 'min:0'],
            'modal_source'      => ['nullable', 'string'],
            'total_cbm'         => ['nullable', 'decimal:0,3', 'gte:0'],
        ]);

        if (array_key_exists('total_cbm', $data)) {
            $data['total_cbm'] = ($data['total_cbm'] === null || $data['total_cbm'] === '')
                ? null
                : (float) $data['total_cbm'];
        }

        $item->update($data);

        try {
            $pi->recalcDeposit();
        } catch (\Throwable $e) {
            \Log::error('recalcDeposit gagal: '.$e->getMessage(), ['pi_id' => $pi->id]);
        }

        return back()->with('success', 'Item Order List berhasil diperbarui & total deposit diperbarui.');
    }

    public function destroy(Pi $pi, PiItem $item)
    {
        abort_unless($item->pi_id === $pi->id, 404);

        $item->delete();

        try {
            $pi->recalcDeposit();
        } catch (\Throwable $e) {
            \Log::error('recalcDeposit gagal: '.$e->getMessage(), ['pi_id' => $pi->id]);
        }

        return back()->with('success', 'Item Order List berhasil dihapus & total deposit diperbarui.');
    }
}
