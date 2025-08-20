<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            // ⬇⬇ Twoje nowe pola profilu
            'company_name'         => ['nullable', 'string', 'max:255'],
            'company_address'      => ['nullable', 'string', 'max:255'],
            'company_nip'          => ['nullable', 'regex:/^\d{10}$/'], // prosty PL NIP: 10 cyfr
            'company_regon'        => ['nullable', 'string', 'max:20'],
            'company_bank_account' => ['nullable', 'string', 'max:64'],
        ];
    }
}
