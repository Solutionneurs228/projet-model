<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
            'privacy' => ['required', 'accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Veuillez indiquer votre nom.',
            'email.required' => 'Veuillez indiquer votre adresse email.',
            'email.email' => 'Veuillez fournir une adresse email valide.',
            'subject.required' => 'Veuillez indiquer l'objet de votre message.',
            'message.required' => 'Veuillez rédiger votre message.',
            'privacy.required' => 'Vous devez accepter la politique de confidentialité.',
            'privacy.accepted' => 'Vous devez accepter la politique de confidentialité.',
        ];
    }
}
