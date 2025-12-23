<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'deskripsi',
        'harga',
        'kategori',
        'gambar',
        'is_available',
    ];

    public function images()
    {
        return $this->hasMany(MenuImage::class);
    }

    public function variants()
    {
        return $this->hasMany(MenuVariant::class);
    }
}