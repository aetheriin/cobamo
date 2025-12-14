<?php

namespace App\Http\Controllers;

use App\Models\ProfileCv;
use Illuminate\Http\Request;

class ProfilCvController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Tabel daftar
    public function index()
    {
        $items = ProfileCv::orderBy('id')->get();
        return view('beranda.profilcv', compact('items'));
    }

    // (tidak dipakai lagi, tapi boleh dibiarkan)
    public function create() {}

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => ['required','string','max:255'],
            'address' => ['required','string','max:255'],
            'email'   => ['nullable','email','max:255'],
            'fax'     => ['nullable','string','max:50'],
        ]);

        ProfileCv::create($data);

        return back()->with('success', 'Profil CV berhasil ditambahkan.');
    }

    public function edit(ProfileCv $profilcv) {}

    public function update(Request $request, ProfileCv $profilcv)
    {
        $data = $request->validate([
            'name'    => ['required','string','max:255'],
            'address' => ['required','string','max:255'],
            'email'   => ['nullable','email','max:255'],
            'fax'     => ['nullable','string','max:50'],
        ]);

        $profilcv->update($data);

        return back()->with('success', 'Profil CV berhasil diperbarui.');
    }

    public function destroy(ProfileCv $profilcv)
    {
        $profilcv->delete();

        return back()->with('success', 'Profil CV berhasil dihapus.');
    }
}
