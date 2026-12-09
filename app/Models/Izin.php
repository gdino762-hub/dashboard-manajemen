<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Izin extends Model
{
    protected $table = 'izins';

    protected $fillable = [
        'user_id',
        'jenis_izin',
        'tanggal_mulai',
        'tanggal_selesai',
        'keterangan',
        'bukti',
        'status',
        'catatan_admin',
    ];

    /**
     * Relasi ke user pemilik pengajuan izin.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
