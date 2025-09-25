<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AreaSetting extends Model
{
    protected $table = 'area_settings';

    protected $fillable = [
        'area_name',
        'show_sms',
    ];

    protected $casts = [
        'show_sms' => 'boolean',
    ];
}
