<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnnonceHote extends Model
{
    use HasFactory;
    protected $fillable = [
        "annonce_id"
        ,"capacites"
        ,"equipements"
        ,"adresse"
    ];

    public function annonce(){
        return $this -> belongsTo( Annonce::class );
    }
}
