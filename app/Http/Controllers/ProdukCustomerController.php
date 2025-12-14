<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;

class ProdukCustomerController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }

    public function index()
    {
        Paginator::useBootstrapFive();
        // Ambil data produk terbaru duluan, paginasi 10 item per halaman
        $items = Product::orderBy('id', 'desc')->paginate(10);

        // Kirim ke view
        return view('beranda.product', compact('items'));
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'article_number'       => ['required','string','max:255','unique:products,article_number'],
            'product_description'  => ['nullable','string'],
            'product_detail'       => ['nullable','string'],
            'price'                => ['nullable','numeric'],
            'cbm'                  => ['nullable','string','max:100'],
            'image'                => ['nullable','image','max:2048'], // up to 2MB
            'modal_source'         => ['nullable','string'],
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('products','public');
        }

        Product::create($data);
        return back()->with('success','Produk berhasil ditambahkan.');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'article_number'       => ['required','string','max:255','unique:products,article_number,'.$product->id],
            'product_description'  => ['nullable','string'],
            'product_detail'       => ['nullable','string'],
            'price'                => ['nullable','numeric'],
            'cbm'                  => ['nullable','string','max:100'],
            'image'                => ['nullable','image','max:2048'],
            'modal_source'         => ['nullable','string'],
        ]);

        if ($request->hasFile('image')) {
            if ($product->image_path) Storage::disk('public')->delete($product->image_path);
            $data['image_path'] = $request->file('image')->store('products','public');
        }

        $product->update($data);
        return back()->with('success','Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->piItems()->exists()) {
            return back()->withErrors('Produk tidak bisa dihapus karena sudah dipakai di PI Items.');
        }

        DB::beginTransaction();
        try {
            $imagePath = $product->image_path;
            $product->delete();                 // hapus di DB dulu
            if ($imagePath) Storage::disk('public')->delete($imagePath); // baru hapus file
            DB::commit();
            return back()->with('success','Produk berhasil dihapus.');
        } catch (QueryException $e) {
            DB::rollBack();
            return back()->withErrors('Gagal menghapus produk: '.$e->getMessage());
        }
    }
}
