<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Satwa extends Model
{
    use HasFactory;

    protected $table = 'satwas';
    protected $fillable = ['nama', 'nama_ilmiah', 'deskripsi', 'ikon'];
}