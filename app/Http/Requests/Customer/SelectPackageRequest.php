<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class SelectPackageRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'package_id' => 'required|exists:packages,id',
            'addons' => 'nullable|array',
            'addons.*' => 'exists:addons,id',
        ];
    }

    public function messages()
    {
        return [
            'package_id.required' => 'Silakan pilih paket layanan',
            'package_id.exists' => 'Paket tidak valid',
            'addons.array' => 'Format addon tidak valid',
        ];
    }
}
