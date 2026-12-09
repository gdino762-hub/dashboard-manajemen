<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sop extends Model
{
    protected $table = 'sops';

    protected $fillable = ['judul', 'kategori', 'isi', 'is_penting'];

    protected $casts = [
        'is_penting' => 'boolean',
    ];
}
