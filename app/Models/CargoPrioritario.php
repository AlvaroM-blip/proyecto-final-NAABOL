<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CargoPrioritario extends Model
{
    protected $table = 'cargos_prioritarios';
    protected $fillable = [
        'area', 'cargo', 'position', 'is_original'
    ];
    public $timestamps = true;
}
