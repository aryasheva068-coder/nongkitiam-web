<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Pastikan 'keterangan' ada di sini
    protected $fillable = [
        'nama_makanan', 
        'jumlah', 
        'keterangan'
    ];
}