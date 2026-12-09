<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    use HasFactory;

    protected $table = 'pengumumans';

    protected $fillable = [
        'user_id',
        'judul',
        'kategori',
        'isi',
        'is_penting',
    ];
    
    protected $casts = [
        'is_penting' => 'boolean',
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
