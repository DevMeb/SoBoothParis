<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class NewsletterRequest extends FormRequest
{
    /**
     * Détermine si l'utilisateur est autorisé à effectuer cette requête.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Règles de validation.
     */
    public function rules(): array
    {
        return [
            'email' => 'required|email|unique:newsletters,email',
        ];
    }

    /**
     * Messages personnalisés pour les validations.
     */
    public function messages(): array
    {
        return [
            'email.required' => "L'adresse email est obligatoire.",
            'email.email' => "Veuillez fournir une adresse email valide.",
            'email.unique' => "Cette adresse email est déjà inscrite.",
        ];
    }
}
