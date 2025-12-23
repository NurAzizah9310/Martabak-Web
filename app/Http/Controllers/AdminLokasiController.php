<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lokasi;

class AdminLokasiController extends Controller
{
    public function index()
    {
        // [PERBAIKAN] Mengubah path view dari 'admin.lokasi.index' menjadi 'admin-lokasi'
        $lokasis = Lokasi::latest()->get();
        return view('admin-lokasi', ['lokasis' => $lokasis]);
    }

    public function store(Request $request)
    {
        $messages = [
            'nama_cabang.unique' => 'Nama Cabang ini sudah ada. Harap masukkan nama yang berbeda.',
            'jam_buka.regex' => 'Format Jam Salah! Harus "JJ.MM - JJ.MM" (Contoh: 16.00 - 23.00)',
        ];

        $request->validate([
            'nama_cabang' => 'required|min:3|unique:lokasi,nama_cabang', 
            'alamat' => 'required',
            'jam_buka' => ['required', 'regex:/^\d{2}\.\d{2}\s-\s\d{2}\.\d{2}$/'], 
            'link_gmaps' => 'nullable|url',
        ], $messages);

        Lokasi::create($request->all());

        return redirect()->route('admin.lokasi')->with('success', 'Lokasi berhasil ditambahkan!');
    }

    public function edit($id)
    {
        // [PERBAIKAN] Mengubah path view dari 'admin.lokasi.edit' menjadi 'admin-lokasi-edit'
        $lokasi = Lokasi::findOrFail($id);
        return view('admin-lokasi-edit', ['lokasi' => $lokasi]);
    }

    public function update(Request $request, $id)
    {
        $lokasi = Lokasi::findOrFail($id);

        $messages = [
            'nama_cabang.unique' => 'Nama Cabang ini sudah ada. Harap masukkan nama yang berbeda.',
            'jam_buka.regex' => 'Format Jam Salah! Harus "JJ.MM - JJ.MM" (Contoh: 16.00 - 23.00)',
        ];

        $request->validate([
            'nama_cabang' => 'required|min:3|unique:lokasi,nama_cabang,' . $lokasi->id,
            'alamat' => 'required',
            'jam_buka' => ['required', 'regex:/^\d{2}\.\d{2}\s-\s\d{2}\.\d{2}$/'],
            'link_gmaps' => 'nullable|url',
        ], $messages);

        $lokasi->update($request->all());

        return redirect()->route('admin.lokasi')->with('success', 'Lokasi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $lokasi = Lokasi::findOrFail($id);
        $lokasi->delete();

        return redirect()->route('admin.lokasi')->with('success', 'Lokasi berhasil dihapus!');
    }
}