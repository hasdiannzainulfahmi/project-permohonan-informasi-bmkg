<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permohonan extends Model
{
    protected $primaryKey = 'id_permohonan';

    protected $fillable = [
        'id_user',
        'nama',
        'id_jenper',
        'id_pembayaran',
        'no_hp',
        'instansi',
        'no_kk',
        'poto_ktp',
        'alamat',
        'status',
        'surat_permohonan',
        'keterangan',
        'bukti_pembayaran',
        'priode_mulai',
        'priode_sampai',

        // 🔥 TAMBAHAN WAKTU
        'waktu_diajukan',
        'waktu_diproses',
        'waktu_selesai',
    ];

    // 🔥 CASTING BIAR JADI DATETIME OTOMATIS
    protected $casts = [
        'waktu_diajukan' => 'datetime',
        'waktu_diproses' => 'datetime',
        'waktu_selesai' => 'datetime',
        'priode_mulai' => 'date',
        'priode_sampai' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function jenper()
    {
        return $this->belongsTo(Jenper::class, 'id_jenper', 'id_jenper');
    }

    public function pembayaran()
    {
        return $this->belongsTo(Pembayaran::class, 'id_pembayaran', 'id_pembayaran');
    }

    public function informasis()
    {
        return $this->belongsToMany(
            Informasi::class,
            'permohonan_informasi',
            'id_permohonan',
            'id_informasi'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | OPTIONAL (AUTO WAKTU TANPA CONTROLLER)
    |--------------------------------------------------------------------------
    */

    protected static function booted()
    {
        // Saat pertama dibuat
        static::creating(function ($model) {
            if (!$model->waktu_diajukan) {
                $model->waktu_diajukan = now();
            }
        });

        // Saat update status
        static::updating(function ($model) {
            if ($model->isDirty('status')) {

                if ($model->status == 'proses' && !$model->waktu_diproses) {
                    $model->waktu_diproses = now();
                }

                if ($model->status == 'selesai' && !$model->waktu_selesai) {
                    $model->waktu_selesai = now();
                }
            }
        });
    }
}