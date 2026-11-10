<?php

namespace App\Models;

use App\Models\Medias;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CampagneMailingAdd extends Model
{
    use HasFactory;
    public $fillable = ['object', 'slogan', 'description', 'image_id',  'list_of_recepteur', 'created_at', 'updated_at'];

    // public function medias()
    // {
    //     return $this->belongsToMany(Medias::class, 'campagne_mailing_add_medias', 'campagne_mailing_add_id', 'image_id')
    //         ->withPivot('type');
    // }

    public function medias()
    {
        return $this->belongsTo(Medias::class);
    }
}
