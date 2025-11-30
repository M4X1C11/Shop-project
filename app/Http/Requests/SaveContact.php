<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SaveContact extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => 'required|string|email',
            'subject' => 'required|string',
            'description' => 'required|string|min:5'
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Email je obavezan.',
            'subject.required' => 'Naslov je obavezan.',
            'description.required' => 'Opis je obavezan.',
            'description.min' => 'Opis mora imati najmanje 5 karaktera.'
        ];
    }
}
