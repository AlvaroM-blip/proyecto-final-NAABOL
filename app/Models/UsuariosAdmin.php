<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsuariosAdmin extends Model
{
    protected $table = 'UsuariosAdmin';
    protected $primaryKey = 'CI';
    public $timestamps = false;
    
    protected $fillable = [
        'CI',
        'NOMBRE',
        'CONTRASEÑA',
        'ROL',
        'REGIONAL',
    ];
    
    protected $hidden = [
        'CONTRASEÑA',
    ];
}