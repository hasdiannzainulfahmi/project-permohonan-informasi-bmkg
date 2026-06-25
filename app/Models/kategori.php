<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategoris';
    protected $primaryKey = 'id_kategori';

    protected $fillable = [
        'id_jenper',
        'nama_kategori'
    ];

    // Kategori milik 1 Jenper
    public function jenper()
    {
        return $this->belongsTo(Jenper::class, 'id_jenper', 'id_jenper');
    }
}
