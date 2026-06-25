<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Informasi extends Model
{
    protected $table = 'informasis';
    protected $primaryKey = 'id_informasi';

    protected $fillable = [
        'id_jenper',
        'nama_informasi',
        'satuan',
        'tarif'
    ];

    public function jenper()
    {
        return $this->belongsTo(Jenper::class, 'id_jenper', 'id_jenper');
    }

    public function permohonans()
{
    return $this->belongsToMany(
        Permohonan::class,
        'permohonan_informasi',
        'id_informasi',
        'id_permohonan'
    );
}

}
