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
            'image' => ['image'],
            'imagePath' => ['string']
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Le nom est obligatoire.',
            'name.string' => 'Le nom doit être une chaîne de caractère.',
            'image.image' => 'L\'image doit être une image.'
        ];
    }
}
