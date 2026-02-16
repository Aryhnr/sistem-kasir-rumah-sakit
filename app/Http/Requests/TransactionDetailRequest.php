<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransactionDetailRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'quantity' => 'required|integer|min:1',
        ];
    }

    public function messages(): array
    {
        return [
            'quantity.required' => 'Jumlah tindakan wajib diisi',
            'quantity.integer' => 'Jumlah tindakan harus berupa angka',
            'quantity.min' => 'Jumlah tindakan minimal 1',
        ];
    }
}