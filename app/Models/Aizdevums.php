<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aizdevums extends Model
{
    // Šī rinda ir svarīga, jo tava tabula migrācijā ir 'aizdevums'
    protected $table = 'aizdevums';

    protected $fillable = [
        'prieksmets', 
        'draugs', 
        'drauga_epasts', 
        'aizdosanas_datums',
        'atgriezsanas_datums', 
        'ir_atgriezts',
        'veids'
    ];

    protected $casts = [
        'aizdosanas_datums' => 'date',
        'atgriezsanas_datums' => 'date',
        'ir_atgriezts' => 'boolean',
    ];
}