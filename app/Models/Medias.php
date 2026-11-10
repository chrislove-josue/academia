<?php

namespace App\Models;

use App\Models\SessionOuverte;
use App\Models\BibliothequeImg;
use App\Models\CampagneMailingAdd;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Medias extends Model
{
    use HasFactory;

    protected $fillable = [
        'filename',
        'mimetype',
        'created_at',
        'updated_at',
    ];

    public function session_ouvertes()
    {
        return $this->hasMany(SessionOuverte::class);
    }
    
    public function CampagneMailingAdds()
    {
        return $this->hasMany(CampagneMailingAdd::class);
    }
}
