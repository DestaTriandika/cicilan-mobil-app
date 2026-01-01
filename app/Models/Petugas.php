<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Petugas extends Authenticatable
{
    use HasFactory;
    public function getAuthPassword()
    {
        return $this->password;
    }


    protected $table = 'petugas';

    protected $fillable = ['nama_petugas', 'username', 'password', 'hak'];


    public function kredit()
    {
        return $this->hasMany(Kredit::class, 'ID_petugas', 'id');
    }

    public function bayarCicilan()
    {
        return $this->hasMany(BayarCicilan::class, 'ID_petugas', 'id');
    }

    public function beliCash()
    {
        return $this->hasMany(BeliCash::class, 'ID_petugas', 'id');
    }
}
