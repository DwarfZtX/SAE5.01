<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Annonce extends Model
{
    use HasFactory;
    protected $fillable = [
        "user_id"
        ,"titre"
        ,"contenu"

        ,"statut"
        ,"type"

    ];

    public function annoncetype(){
        if ($this->type == "groupe"){
            return $this-> hasOne(AnnonceGroupe::class);
        }else if ($this->type == "hote"){
            return $this-> hasOne(AnnonceHote::class);
        }else{
            return $this-> hasOne(AnnonceVente::class);
        }
        
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}
