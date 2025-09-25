<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UsuariosAlumno extends Model
{
    protected $table = 'UsuariosAlumno';
    protected $primaryKey = 'CI';
    public $timestamps = false;

    protected $fillable = [
        'CI',
        'NOMBRE',
        'EMAIL',
        'REGIONAL',
    ];

    // Relación con AlumnosCurso
    public function cursos()
    {
        return $this->hasMany(AlumnosCurso::class, 'CI', 'CI');
    }
}