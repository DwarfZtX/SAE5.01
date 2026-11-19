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
            'user_id' => 'required|int',
            'contenu' => 'nullable|string',
            'type' => 'nullable|in:groupe,vente,hote',
            'statut' => 'nullable|in:active,desactive,archive',
            "adresse" => 'nullable|string',

            "prix" => 'nullable|float',

            "date_dispo_start" => 'nullable|string',
            "date_dispo_end" => 'nullable|string',
        ];
    }
}
