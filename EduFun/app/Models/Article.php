<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    protected $guarded = [];

    // TAMBAHKAN INI AGAR FORMAT TANGGAL BISA DIPAKAI
    protected $casts = [
        'publish_date' => 'datetime',
    ];

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function writer() {
        return $this->belongsTo(Writer::class);
    }
}