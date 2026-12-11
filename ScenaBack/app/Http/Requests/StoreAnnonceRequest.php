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
        return [
            'titre' => 'required|string|max:255',
            'contenu' => 'required|string',
            'type' => 'required|in:groupe,vente,hote,null',
            //'statut' => 'required|enum:active,desactive,archive',
            /*"adresse" => 'nullable|string',

            "prix" => 'nullable|float',

            "date_dispo_start" => 'nullable|string',
            "date_dispo_end" => 'nullable|string',*/
        ];
    }
}
