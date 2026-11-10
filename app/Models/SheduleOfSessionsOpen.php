<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SheduleOfSessionsOpen extends Model
{
    use HasFactory;

    protected $fillable = [
        'label',
        'token',
        'start_date',
        'end_date',
        'created_at',
        'updated_at'
    ];
}
