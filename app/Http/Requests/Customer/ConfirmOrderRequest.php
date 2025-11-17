<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class ConfirmOrderRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check();
    }

    public function rules()
    {
        return [
            'payment_method' => 'required|in:transfer,cash,installment',
            'terms_agreed' => 'required|boolean|accepted',
            'promo_code' => 'nullable|string|max:50',
        ];
    }

    public function messages()
    {
        return [
            'payment_method.required' => 'Metode pembayaran harus dipilih',
            'terms_agreed.accepted' => 'Anda harus menyetujui syarat dan ketentuan',
        ];
    }
}
