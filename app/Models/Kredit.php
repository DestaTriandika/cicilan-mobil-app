<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kredit extends Model
{
    use HasFactory;

    protected $table = 'kredit';
    protected $primaryKey = 'Kode_kredit';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['Kode_kredit', 'KTP', 'Kode_paket', 'Tgl_kredit', 'Fotokopi_KTP', 'Fotokopi_KK', 'Fotokopi_slip_gaji', 'ID_petugas'];

    public function pembeli()
    {
        return $this->belongsTo(Pembeli::class, 'KTP', 'KTP');
    }

    public function paket()
    {
        return $this->belongsTo(PaketKredit::class, 'Kode_paket', 'Kode_paket');
    }

    public function petugas()
    {
        return $this->belongsTo(Petugas::class, 'ID_petugas', 'id');
    }

    public function bayarCicilans()
    {
        return $this->hasMany(BayarCicilan::class, 'Kode_kredit', 'Kode_kredit');
    }
}
