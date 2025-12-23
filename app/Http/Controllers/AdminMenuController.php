<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use App\Models\MenuImage;
use App\Models\MenuVariant;
use Illuminate\Support\Facades\Storage;

class AdminMenuController extends Controller
{
    public function index()
    {
        $menus = Menu::latest()->get();
        
        return view('admin-menu', ['menus' => $menus]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|min:3',
            'harga' => 'required|numeric',
            'kategori' => 'required',
            'deskripsi' => 'required',
            'gambar' => 'required|image|mimes:jpeg,png,jpg|max:10240',
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('menus', 'public');
        }

        $menu = Menu::create([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'gambar' => $gambarPath,
            'is_available' => true,
        ]);

        if($request->hasFile('gallery_images')) {
            foreach($request->file('gallery_images') as $file) {
                $path = $file->store('menus/gallery', 'public');
                MenuImage::create([
                    'menu_id' => $menu->id,
                    'image_path' => $path
                ]);
            }
        }

        if($request->has('variants_nama')) {
            $names = $request->variants_nama;
            $prices = $request->variants_harga;

            for($i = 0; $i < count($names); $i++){
                if(!empty($names[$i])) {
                    MenuVariant::create([
                        'menu_id' => $menu->id,
                        'nama_varian' => $names[$i],
                        'harga' => $prices[$i]
                    ]);
                }
            }
        }
        
        return redirect()->route('admin.menu')->with('success', 'Menu berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $menu = Menu::with(['images', 'variants'])->findOrFail($id);
        return view('admin-menu-edit', compact('menu'));
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);

        $request->validate([
            'nama' => 'required|min:3',
            'harga' => 'required|numeric',
            'kategori' => 'required',
            'deskripsi' => 'required',
            'gambar' => 'nullable|image|max:10240',
        ]);

        if ($request->hasFile('gambar')) {
            if ($menu->gambar && Storage::disk('public')->exists($menu->gambar)) {
                Storage::disk('public')->delete($menu->gambar);
            }
            
            $path = $request->file('gambar')->store('menus', 'public');
            $menu->gambar = $path;
        }

        $menu->update([
            'nama' => $request->nama,
            'harga' => $request->harga,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
        ]);

        if($request->hasFile('gallery_images')) {
            foreach($request->file('gallery_images') as $file) {
                $path = $file->store('menus/gallery', 'public');
                MenuImage::create([
                    'menu_id' => $menu->id,
                    'image_path' => $path
                ]);
            }
        }

        if($request->has('existing_variant_id')) {
            foreach($request->existing_variant_id as $index => $variantId) {
                $variant = MenuVariant::find($variantId);
                if($variant) {
                    $variant->update([
                        'nama_varian' => $request->existing_variant_nama[$index],
                        'harga' => $request->existing_variant_harga[$index],
                    ]);
                }
            }
        }

        if($request->has('new_variant_nama')) {
            foreach($request->new_variant_nama as $index => $nama) {
                if(!empty($nama)) {
                    MenuVariant::create([
                        'menu_id' => $menu->id,
                        'nama_varian' => $nama,
                        'harga' => $request->new_variant_harga[$index]
                    ]);
                }
            }
        }

        return redirect()->route('admin.menu')->with('success', 'Menu berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $menu = \App\Models\Menu::findOrFail($id);
        $menu->delete();

        return redirect()
            ->route('admin.menu')
            ->with('success', 'Menu berhasil dihapus');
    }

    public function destroyImage($id)
    {
        $image = MenuImage::findOrFail($id);
        
        if (Storage::disk('public')->exists($image->image_path)) {
            Storage::disk('public')->delete($image->image_path);
        }
        
        $image->delete();
        
        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }

    public function destroyVariant($id)
    {
        $variant = MenuVariant::findOrFail($id);
        $variant->delete();
        
        return back()->with('success', 'Varian berhasil dihapus.');
    }

}