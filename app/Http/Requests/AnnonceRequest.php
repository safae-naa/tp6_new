<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AnnonceRequest extends FormRequest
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
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|string|in:Appartement,Maison,Villa,Magasin,Terrain',
            'ville' => 'required|string|max:255',
            'superficie' => 'required|integer|min:1',
            'neuf' => 'required|boolean',
            'prix' => 'required|numeric|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ];

        return $rules;
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Le titre est obligatoire.',
            'title.max' => 'Le titre ne doit pas dépasser 255 caractères.',
            'description.required' => 'La description est obligatoire.',
            'type.required' => 'Le type de bien est obligatoire.',
            'type.in' => 'Le type sélectionné n\'est pas valide.',
            'ville.required' => 'La ville est obligatoire.',
            'superficie.required' => 'La superficie est obligatoire.',
            'superficie.min' => 'La superficie doit être supérieure à 0.',
            'neuf.required' => 'L\'état du bien est obligatoire.',
            'prix.required' => 'Le prix est obligatoire.',
            'prix.min' => 'Le prix doit être supérieur ou égal à 0.',
            'photo.image' => 'Le fichier doit être une image.',
            'photo.mimes' => 'L\'image doit être au format JPEG, PNG ou GIF.',
            'photo.max' => 'L\'image ne doit pas dépasser 2MB.'
        ];
    }
}
