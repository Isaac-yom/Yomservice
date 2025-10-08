<?php

namespace App\Http\Requests\Backoffice;

use Illuminate\Foundation\Http\FormRequest;

class BienFormRequest extends FormRequest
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
            'status' => ['string', 'required'],
            'description' => ['string', 'required'],
            'price' => ['integer', 'required'],
            'area' => ['integer', 'required'],
            'rooms' => ['integer', 'required'],
            'localisation' => ['string', 'required'],
            'category_id' => ['required', 'exists:categories,id'],
            'images' => ['nullable'],
            'images.*' => ['nullable', 'mimes:jpg,png,jpeg,webp', 'max:2048'],
        ];

        /* Condition pour la validation de formulaire */
        if($this->ismethod('post')) {
            $rules['image'] = ['required', 'image', 'mimes:jpg, png, jpeg, webp', 'max:2048'];
        } else {
            $rules['image'] = ['nullable', 'image', 'mimes:jpg, png, jpeg, webp', 'max:2048'];
        }

        return $rules; 
      
    }
}
