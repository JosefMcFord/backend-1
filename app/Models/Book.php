<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    // Tambahkan baris ini agar kolom bisa diisi
    protected $fillable = ['title', 'author', 'year'];
}