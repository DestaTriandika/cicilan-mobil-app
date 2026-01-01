<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaketKredit extends Model
{
    use HasFactory;
    protected $table = 'paket_kredit';
    protected $primaryKey = 'Kode_paket';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['Kode_paket', 'Kode_mobil', 'Uang_muka', 'Paket_jumlah_cicilan', 'Bunga', 'Nilai_cicilan'];

    public function kredit()
    {
        return $this->hasOne(Kredit::class, 'Kode_paket', 'Kode_paket');
    }

    public function mobil()
    {
        return $this->belongsTo(Mobil::class, 'Kode_mobil', 'Kode_mobil');
    }
}
