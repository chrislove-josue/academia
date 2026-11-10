<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BDMailingTdsCloud extends Model
{
    use HasFactory;
    public $fillable = ['email', 'statut', 'created_at', 'updated_at'];
}
