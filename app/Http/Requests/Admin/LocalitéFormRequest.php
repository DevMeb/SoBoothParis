<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class LocalitéFormRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'title1' => ['required', 'string'],
            'title2' => ['required', 'string'],
            'text1' => ['required', 'string'],
            'text2' => ['required', 'string'],
            'text3' => ['required', 'string'],
            'text4' => ['required', 'string'],
            'title3' => ['required', 'string'],
            'title4' => ['required', 'string'],
            'text5' => ['required', 'string'],
            'image' => ['nullable', 'image'], // Une nouvelle image téléversée est optionnelle
            'imagePath' => ['nullable', 'string'], // Une image existante est optionnelle mais doit être une chaîne valide
        ];
    }

    protected function prepareForValidation()
    {
        // Assure qu'au moins 'image' ou 'imagePath' est présent à la création
        $this->merge([
            'imagePath' => $this->imagePath ?? null,
            'image' => $this->image ?? null,
        ]);
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if (!$this->image && !$this->imagePath) {
                $validator->errors()->add('image', 'Vous devez fournir une image, soit téléversée soit existante.');
            }
        });
    }

    /**
     * Get custom error messages for validation rules.
     */
    public function messages(): array
    {
        return [
            // Nom
            'name.required' => 'Le champ "Nom" est obligatoire.',
            'name.string' => 'Le champ "Nom" doit être une chaîne de caractères.',

            // Titres
            'title1.required' => 'Le champ "Titre 1" est obligatoire.',
            'title1.string' => 'Le champ "Titre 1" doit être une chaîne de caractères.',
            'title2.required' => 'Le champ "Titre 2" est obligatoire.',
            'title2.string' => 'Le champ "Titre 2" doit être une chaîne de caractères.',
            'title3.required' => 'Le champ "Titre 3" est obligatoire.',
            'title3.string' => 'Le champ "Titre 3" doit être une chaîne de caractères.',
            'title4.required' => 'Le champ "Titre 4" est obligatoire.',
            'title4.string' => 'Le champ "Titre 4" doit être une chaîne de caractères.',

            // Textes
            'text1.required' => 'Le champ "Texte 1" est obligatoire.',
            'text1.string' => 'Le champ "Texte 1" doit être une chaîne de caractères.',
            'text2.required' => 'Le champ "Texte 2" est obligatoire.',
            'text2.string' => 'Le champ "Texte 2" doit être une chaîne de caractères.',
            'text3.required' => 'Le champ "Texte 3" est obligatoire.',
            'text3.string' => 'Le champ "Texte 3" doit être une chaîne de caractères.',
            'text4.required' => 'Le champ "Texte 4" est obligatoire.',
            'text4.string' => 'Le champ "Texte 4" doit être une chaîne de caractères.',
            'text5.required' => 'Le champ "Texte 5" est obligatoire.',
            'text5.string' => 'Le champ "Texte 5" doit être une chaîne de caractères.',

            // Image
            'image.image' => 'Le fichier doit être une image valide (jpeg, png, etc.).',
            'imagePath.string' => 'Le chemin de l\'image existante doit être une chaîne valide.',
        ];
    }
}
