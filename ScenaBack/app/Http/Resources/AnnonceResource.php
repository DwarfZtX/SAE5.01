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
        return [
            "id" => $this->id,
            "user_id" => $this->user_id,
            "titre" => $this->title,
            "contenu" => $this->content,

            "statut" => $this->statut,
            "type" => $this->type,

            /*"adresse" => $this->adresse,

            "prix" => $this->prix,

            "date_dispo_start" => $this->date_dispo_start,
            "date_dispo_end" => $this->date_dispo_end,*/

        ];
        //return parent::toArray($request);
    }
}
