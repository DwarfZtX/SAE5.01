<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AnnonceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $annoncet = null;


        if ($this->type == "groupe"){
            //$annoncet = $this->whenLoaded('annoncetype', fn () => ['id' => $this->annoncetype->style]);
            $annoncet = [
                'id'=> $this->annoncetype->id,
                'style'=> $this->annoncetype->style,
                'recherche'=> $this->annoncetype->recherche,
                'adresse'=> $this->annoncetype->adresse,
            ];
        }else if ($this->type == "hote"){
            //$annoncet = $this->whenLoaded('annoncetype', fn () => ['id' => $this->annoncetype->capacites]);
            $annoncet = [
                'id'=> $this->annoncetype->id,
                'capacites'=> $this->annoncetype->capacites,
                'equipements'=> $this->annoncetype->equipements,
                'adresse'=> $this->annoncetype->adresse,
            ];
        }else{
            //$annoncet = $this->whenLoaded('annoncetype', fn () => ['id' => $this->annoncetype->prix]);
            $annoncet = [
                'id'=> $this->annoncetype->id,
                'prix'=> $this->annoncetype->prix,
                'quantite'=> $this->annoncetype->quantite,
                'etat'=> $this->annoncetype->etat,
            ];
        }


        return [
            "id" => $this->id,
            "user_id" => $this->user_id,
            "titre" => $this->titre,
            "contenu" => $this->contenu,

            "statut" => $this->statut,
            "type" => $this->type,

            
            "annonce_type" => $annoncet,
            "created_at" => $this->created_at,


        ];
        //return parent::toArray($request);
    }
}
