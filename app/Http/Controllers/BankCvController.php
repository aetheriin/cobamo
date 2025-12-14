<?php

namespace App\Http\Controllers;

use App\Models\BankCv;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;


class BankCvController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }

    public function index()
    {
        Paginator::useBootstrapFive();
        $items = BankCv::orderBy('id')->paginate(10);
        return view('beranda.bankcv', compact('items'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'bank_name'    => ['required','string','max:255'],
            'account_no'   => ['required','string','max:100'],
            'account_name' => ['required','string','max:255'],
            'swift_code'   => ['nullable','string','max:50'],
            'bank_address' => ['nullable','string'],
            'modal_source' => ['nullable','string'],
        ]);

        BankCv::create($data);
        return back()->with('success','Data bank berhasil ditambahkan.');
    }

    public function update(Request $request, BankCv $bankcv)
    {
        $data = $request->validate([
            'bank_name'    => ['required','string','max:255'],
            'account_no'   => ['required','string','max:100'],
            'account_name' => ['required','string','max:255'],
            'swift_code'   => ['nullable','string','max:50'],
            'bank_address' => ['nullable','string'],
            'modal_source' => ['nullable','string'],
        ]);

        $bankcv->update($data);
        return back()->with('success','Data bank berhasil diperbarui.');
    }

    public function destroy(BankCv $bankcv)
    {
        $bankcv->delete();
        return back()->with('success','Data bank berhasil dihapus.');
    }
}
