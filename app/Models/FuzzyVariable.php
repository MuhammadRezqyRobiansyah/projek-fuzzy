<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FuzzyVariable extends Model
{
    protected $fillable = ['nama_variabel', 'himpunan', 'batas_bawah', 'batas_atas'];
}
