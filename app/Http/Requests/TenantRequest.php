<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TenantRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $tenantId = $this->route('tenant') ? $this->route('tenant')->id : null;
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:tenants,email' . ($tenantId ? ",$tenantId" : ''),
            'phone' => 'nullable|string|max:50',
            'ssn' => 'nullable|string|max:100',
        ];
    }
}
