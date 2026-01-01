<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembeli extends Model
{
    use HasFactory;

    protected $table = 'pembeli';
    protected $primaryKey = 'KTP';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['KTP', 'Nama_pembeli', 'Alamat_pembeli', 'Telp_pembeli'];

    public function kredit()
    {
        return $this->hasMany(Kredit::class, 'KTP', 'KTP');
    }

    public function beliCash()
    {
        return $this->hasMany(BeliCash::class, 'KTP', 'KTP');
    }
}
