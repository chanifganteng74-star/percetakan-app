<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    // Ini agar kita bisa mengisi data lewat form
    protected $fillable = ['question', 'answer'];
}
