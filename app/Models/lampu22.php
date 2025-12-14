<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lampu22 extends Model
{
    protected $table = 'lampu22s';   // wajib! karena nama tabel tidak jamak
    protected $fillable = ['status'];
    public $timestamps = false;     // jika tabel kamu tidak punya created_at / updated_at
}
