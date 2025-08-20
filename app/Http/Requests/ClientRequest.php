<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ClientRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'    => ['required','string','max:255'],
            'address' => ['nullable','string','max:255'],
            'nip'     => ['nullable','regex:/^\d{10}$/'],
            'email'   => ['nullable','email','max:255'],
            'phone'   => ['nullable','string','max:30'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'phone' => $this->phone ? preg_replace('/\s+/', '', $this->phone) : null,
            'nip'   => $this->nip ? preg_replace('/\D+/', '', $this->nip) : null,
        ]);
    }
}
