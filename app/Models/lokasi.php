<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon; 

class Lokasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_cabang',
        'alamat',
        'jam_buka',
        'link_gmaps',
    ];

    public function getStatusTokoAttribute()
    {
        $jamSekarang = Carbon::now()->format('H:i');

        $dataJam = $this->jam_buka;

        if (strpos($dataJam, '-') !== false) {
            $pecah = explode('-', $dataJam);
            $jamBuka = str_replace('.', ':', trim($pecah[0])); 
            $jamTutup = str_replace('.', ':', trim($pecah[1])); 

            if ($jamTutup < $jamBuka) {
                if ($jamSekarang >= $jamBuka || $jamSekarang <= $jamTutup) {
                    return 'BUKA';
                }
            } 
            else {
                if ($jamSekarang >= $jamBuka && $jamSekarang <= $jamTutup) {
                    return 'BUKA';
                }
            }
        }

        return 'TUTUP';
    }
}