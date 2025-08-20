<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'client_id' => ['required','exists:clients,id'],
            'issue_date' => ['required','date'],
            'sale_date' => ['nullable','date'],
            'payment_date' => ['nullable','date','after_or_equal:issue_date'],
            'payment_method' => ['required','string','max:50'],

            'items' => ['required','array','min:1'],
            'items.*.name' => ['required','string','max:255'],
            'items.*.quantity' => ['required','numeric','gt:0'],
            'items.*.unit' => ['nullable','string','max:20'],
            'items.*.unit_price_netto' => ['required','numeric','gte:0'],
            'items.*.vat_rate' => ['required','numeric','in:23,8,5,0'],
        ];
    }
}
