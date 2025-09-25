<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AlumnosCurso extends Model
{
    protected $table = 'AlumnosCurso';

    // Usar id como primaryKey (por defecto), si añadiste id no necesitas estas 2 líneas,
    // pero si quieres dejarlas explícitas:
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'CI',
        'NOMBRE_ALUMNO',
        'NOMBRE_CURSO',
        'CODIGO_CURSO',
        'SIGLA',
        'FECHA',
        'REGIONAL',
        'AREA_ORGANIZACIONAL',
        'CARGO',
        'FECHA_NACIMIENTO',
        'CELULAR',
    ];
}
