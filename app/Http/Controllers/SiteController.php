<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\Lokasi;
use App\Models\Setting;
use App\Models\Promo;

class SiteController extends Controller
{
    public function beranda()
    {
        $setting = Setting::first();
        $menuUnggulan = Menu::latest()->take(4)->get();
        $promos = \App\Models\Promo::where('status', true)->latest()->get();

        return view('beranda', [
            'setting'      => $setting,
            'menuUnggulan' => $menuUnggulan,
            'promos'       => $promos
        ]);
    }

    public function menu()
    {
        $menuManis = Menu::with(['images', 'variants'])->where('kategori', 'manis')->get();
        $menuTelor = Menu::with(['images', 'variants'])->where('kategori', 'telor')->get();
        $menuMinuman = Menu::where('kategori', 'minuman')->get();
        $setting = Setting::first(); 
        $cabangList = Lokasi::all();
        $promos = \App\Models\Promo::where('status', true)->get();

        return view('menu', [
            'menuManis'   => $menuManis,
            'menuTelor'   => $menuTelor,
            'menuMinuman' => $menuMinuman,
            'setting'     => $setting,
            'cabangList'  => $cabangList,
            'promos'      => $promos 
        ]);
    }

    public function show($id)
    {
        $menu = Menu::with(['images', 'variants'])->findOrFail($id);
        $setting = Setting::first();
        $promos = \App\Models\Promo::where('status', true)->get();

        return view('menu-detail', [
            'menu'    => $menu,
            'setting' => $setting,
            'promos'  => $promos
        ]);
    }

    public function lokasi()
    {
        // [PERBAIKAN] Ambil data Setting di sini
        $semuaLokasi = Lokasi::all(); 
        $setting = Setting::first(); 
        
        return view('lokasi', [
            'semuaLokasi' => $semuaLokasi,
            'setting' => $setting // <-- KIRIM $setting ke view
        ]);
    }

    public function caraPesan()
    {
        $setting = Setting::first();
        return view('cara-pesan', ['setting' => $setting]);
    }

    public function tentangKami()
    {
        $setting = Setting::first();
        return view('about', ['setting' => $setting]);
    }
}