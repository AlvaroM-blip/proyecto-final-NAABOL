<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CodigoPrioritario extends Model
{
    protected $table = 'codigos_prioritarios';

    protected $fillable = [
        'area',
        'code',
        'code_key',          // <- nuevo
        'recurrence_value',
        'recurrence_unit',
        'position',
        'is_original',
        'is_sms'             // <- nuevo
    ];

    public $timestamps = true;

    // Generar code_key automáticamente si no viene
    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->code_key) && !empty($model->code)) {
                $key = strtoupper(trim($model->code));
                $key = preg_replace('/[^A-Z0-9]+/', '_', $key);
                $key = preg_replace('/_+/', '_', $key);
                $model->code_key = trim($key, '_');
            }
        });

        static::updating(function ($model) {
            if (empty($model->code_key) && !empty($model->code)) {
                $key = strtoupper(trim($model->code));
                $key = preg_replace('/[^A-Z0-9]+/', '_', $key);
                $key = preg_replace('/_+/', '_', $key);
                $model->code_key = trim($key, '_');
            }
        });
    }
}
