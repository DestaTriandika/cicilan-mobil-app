<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BayarCicilan extends Model
{
    use HasFactory;

    protected $table = 'bayar_cicilan';
    protected $primaryKey = 'Kode_cicilan';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['Kode_cicilan', 'Kode_kredit', 'Tgl_cicilan', 'Jumlah_cicilan', 'Cicilan_ke', 'Cicilan_sisa_ke', 'Cicilan_sisa_harga', 'ID_petugas'];

    public function kredit()
    {
        return $this->belongsTo(Kredit::class, 'Kode_kredit', 'Kode_kredit');
    }

    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'ID_petugas', 'id');
    }
}
