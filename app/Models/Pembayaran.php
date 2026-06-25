<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayarans';
    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'metode_pembayaran',
        'no_pembayaran'
    ];

    public function permohonans()
{
    return $this->hasMany(Permohonan::class, 'id_jenper', 'id_jenper');
}

}
