<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class KonfigurasiController extends Controller
{
    /**
     * Menampilkan halaman formulir pengaturan situs.
     */
    public function index()
    {
        $setting = Setting::firstOrCreate([]);
        return view('admin-pengaturan', compact('setting')); 
    }

    /**
     * Memperbarui (Update) data pengaturan situs, termasuk upload QRIS.
     */
    public function update(Request $request)
    {
        $setting = Setting::first();
        if(!$setting) {
            $setting = new Setting();
        }

        $data = $request->validate([
            'gofood_link' => 'nullable|url',
            'grabfood_link' => 'nullable|url',
            'shopeefood_link' => 'nullable|url',
            'whatsapp_number' => 'nullable|numeric',
            'about_text' => 'nullable|string',
            'qris_image' => 'nullable|image|max:2048',
            'banner_image' => 'nullable|image|max:10240',
        ]);

        if ($request->hasFile('qris_image')) {
            if ($setting->qris_image) {
                Storage::disk('public')->delete($setting->qris_image);
            }
            $data['qris_image'] = $request->file('qris_image')->store('settings', 'public');
        }

        if ($request->hasFile('banner_image')) {
            if ($setting->banner_image) {
                Storage::disk('public')->delete($setting->banner_image);
            }
            $data['banner_image'] = $request->file('banner_image')->store('settings', 'public');
        }

        $setting->fill($data);
        $setting->save();

        return back()->with('success', 'Pengaturan website berhasil diperbarui!');
    }
}