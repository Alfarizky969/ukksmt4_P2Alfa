<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Owner extends Model
{
    protected $fillable = ['nama', 'email', 'lihat_laporan', 'lihat_pendapatan'];
}
