<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Promo;
use App\Models\Menu;

class BerandaController extends Controller
{
    public function index()
    {
        $setting = Setting::first();

        $promos = Promo::where('status', 1)->latest()->get();

        $menuUnggulan = Menu::inRandomOrder()->take(3)->get();

        return view('beranda', compact('setting', 'promos', 'menuUnggulan'));
    }
}