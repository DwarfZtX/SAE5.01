<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnnonceGroupe extends Model
{
    use HasFactory;
    protected $fillable = [
        "annonce_id"
        ,"recherche"
        ,"style"
        ,"adresse"
    ];

    public function annonce(){
        return $this -> belongsTo( Annonce::class );
    }
}
