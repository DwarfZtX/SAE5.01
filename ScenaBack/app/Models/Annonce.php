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

        /*,"adresse"

        ,"prix"

        ,"date_dispo_start"
        ,"date_dispo_end"*/
    ];
}
