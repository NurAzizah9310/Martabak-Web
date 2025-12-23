<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Promo;

class AdminPromoController extends Controller
{
    public function index()
    {
        $promos = Promo::latest()->get();
        return view('admin-promo', ['promos' => $promos]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'keterangan' => 'required',
            'foto' => 'required|image|max:2048',
            'tipe_diskon' => 'required|in:persen,nominal',
            'nilai_diskon' => 'required|numeric|min:0',
            'minimal_belanja' => 'nullable|numeric|min:0',
        ]);

        $path = $request->file('foto')->store('promo-images', 'public');

        \App\Models\Promo::create([
            'judul' => $request->judul,
            'keterangan' => $request->keterangan,
            'foto' => $path,
            'status' => true,
            'tipe_diskon' => $request->tipe_diskon,
            'nilai_diskon' => $request->nilai_diskon,
            'minimal_belanja' => $request->minimal_belanja ?? 0,
        ]);

        return redirect()->route('admin.promo')->with('success', 'Promo berhasil dibuat!');
    }

    public function edit($id)
    {
        $promo = Promo::findOrFail($id);
        return view('admin-promo-edit', ['promo' => $promo]);
    }

    public function update(Request $request, $id)
    {
        $promo = \App\Models\Promo::findOrFail($id);

        $request->validate([
            'judul' => 'required',
            'keterangan' => 'required',
            'foto' => 'nullable|image|max:2048',
            'tipe_diskon' => 'required|in:persen,nominal',
            'nilai_diskon' => 'required|numeric|min:0',
            'minimal_belanja' => 'nullable|numeric|min:0',
        ]);

        if ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('promo-images', 'public');
            $promo->foto = $path;
        }

        $promo->judul = $request->judul;
        $promo->keterangan = $request->keterangan;
        $promo->status = $request->has('status');
        $promo->tipe_diskon = $request->tipe_diskon;
        $promo->nilai_diskon = $request->nilai_diskon;
        $promo->minimal_belanja = $request->minimal_belanja ?? 0;
        
        $promo->save();

        return redirect()->route('admin.promo')->with('success', 'Promo berhasil diupdate!');
    }

    public function destroy($id)
    {
        $promo = Promo::findOrFail($id);
        $promo->delete();

        return redirect()->route('admin.promo')->with('success', 'Promo berhasil dihapus!');
    }
}