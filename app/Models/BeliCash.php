<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BeliCash extends Model
{
    use HasFactory;

    protected $table = 'beli_cash';
    protected $primaryKey = 'Kode_cash';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['Kode_cash', 'KTP', 'Kode_mobil', 'Cash_tgl', 'Cash_bayar', 'ID_petugas'];

    public function pembeli()
    {
        return $this->belongsTo(Pembeli::class, 'KTP', 'KTP');
    }

    public function mobil()
    {
        return $this->belongsTo(Mobil::class, 'Kode_mobil', 'Kode_mobil');
    }

    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'ID_petugas', 'id');
    }
}
