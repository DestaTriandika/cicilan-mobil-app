<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    use HasFactory;

    protected $table = 'mobil';
    protected $primaryKey = 'Kode_mobil';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['Kode_mobil', 'Merk', 'Type', 'Warna', 'Harga_mobil', 'Gambar' ,'status'];

    public function kredit()
    {
        return $this->hasMany(Kredit::class, 'Kode_mobil', 'Kode_mobil');
    }

    public function beliCash()
    {
        return $this->hasMany(BeliCash::class, 'Kode_mobil', 'Kode_mobil');
    }
}
