<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveProduct extends FormRequest
{
  
    public function authorize(): bool
    {

        return true;
    }

   
    public function rules(): array
    {
        $productId = $this->route('product'); 

        return [
            'name' => 'required|string|max:255|unique:products,name,' . $productId,
            'description' => 'nullable|string',
            'amount' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ];
    }

    /**
     * Opcionalno: prilagođene poruke za greške
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Naziv proizvoda je obavezan.',
            'name.unique' => 'Proizvod sa ovim nazivom već postoji.',
            'amount.required' => 'Količina je obavezna.',
            'price.required' => 'Cena je obavezna.',
            'image.image' => 'Fajl mora biti slika.',
        ];
    }
}
