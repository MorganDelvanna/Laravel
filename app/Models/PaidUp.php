<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaidUp extends Model
{
    protected $table = 'paidup';

    protected $fillable = [
        'card',
        'year_paid',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'year_paid' => 'integer'
    ];
}
