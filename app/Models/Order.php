<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'nama_customer',
        'no_hp',
        'panjang',
        'lebar',
        'harga',
        'status',
        'file_desain' // 🔥 INI YANG PENTING
    ];
}