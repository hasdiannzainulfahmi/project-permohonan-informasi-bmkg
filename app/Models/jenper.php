<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jenper extends Model
{
    protected $table = 'jenpers';
    protected $primaryKey = 'id_jenper';

    protected $fillable = [
        'nama_jenper',
    ];


    public function kategoris()
{
    return $this->hasMany(Kategori::class, 'id_jenper', 'id_jenper');
}

   public function informasis()
    {
        return $this->hasMany(Informasi::class, 'id_jenper', 'id_jenper');
    }
    public function permohonans()
{
    return $this->hasMany(Permohonan::class, 'id_jenper', 'id_jenper');
}

}
