<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'gofood_link',
        'grabfood_link',
        'shopeefood_link',
        'whatsapp_number',
        'about_text',
        'qris_image',
        'banner_image',
    ];
}