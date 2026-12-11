<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AnnonceVente extends Model
{
    use HasFactory;
    protected $fillable = [
        "prix"
        ,"quantite"
        ,"etat"
    ];

    public function annonce(){
        return $this -> belongsTo( Annonce::class );
    }
}
