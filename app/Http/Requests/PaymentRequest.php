<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'lease_id' => 'required|exists:leases,id',
            'amount' => 'required|numeric|min:0',
            'method' => 'nullable|string|max:100',
            'external_reference' => 'nullable|string|max:255',
            'paid_at' => 'nullable|date',
        ];
    }
}
