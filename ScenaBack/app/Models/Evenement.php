<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evenement extends Model
{
    use HasFactory;
    protected $fillable = [
        "user_id"
        ,"titre"
        ,"contenu"
        ,"date_debut_event"
        ,"date_fin_event"
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
