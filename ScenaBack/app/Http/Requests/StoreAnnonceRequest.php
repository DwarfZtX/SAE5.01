<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreAnnonceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

        $rule = [
            'titre' => 'required|string|max:255',
            'contenu' => 'required|string',
            'type' => 'required|in:groupe,vente,hote,null',
            
            /*'style' => 'nullable|string',
            'recherche' => 'nullable|string',
            'adresse' => 'nullable|string',

            'capacites' => 'nullable|string',
            'equipements' => 'nullable|string',

            'prix' => 'nullable|int',
            'quantite' => 'nullable|int',
            'etat' => 'nullable|string',*/
                    
            //'statut' => 'required|enum:active,desactive,archive',

            /*"adresse" => 'nullable|string',

            "prix" => 'nullable|float',

            "date_dispo_start" => 'nullable|string',
            "date_dispo_end" => 'nullable|string',*/
        ];

        if ($this->type == "groupe"){
            $rule = array_merge(
                [
                    'style' => 'required|string',
                    'recherche' => 'required|string',
                    'adresse' => 'required|string',
                ],
                $rule
            );
        }else if ($this->type == "hote"){
            $rule = array_merge(
                [
                    'capacites' => 'required|string',
                    'equipements' => 'required|string',
                    'adresse' => 'required|string',
                ],
                $rule
            );
        }else if ($this->type == "vente"){
            $rule = array_merge(
                [
                    'prix' => 'required|int',
                    'quantite' => 'required|int',
                    'etat' => 'required|string',
                ],
                $rule
            );
        }
        return $rule;
    }
}
