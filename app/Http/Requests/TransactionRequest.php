<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_name' => ['required', 'string', 'max:255'],

            'insurance_id' => ['required', 'string', 'exists:insurances,id'],

            'voucher_id' => ['nullable', 'integer', 'exists:vouchers,id'],

            'details' => ['required', 'array', 'min:1'],

            'details.*.procedure_id' => [
                'required',
                'string',
                'exists:procedures,id'
            ],

            'details.*.quantity' => [
                'required',
                'integer',
                'min:1',
                'max:100'
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'patient_name.required' => 'Nama pasien wajib diisi',

            'insurance_id.required' => 'Asuransi wajib dipilih',
            'insurance_id.exists'   => 'Asuransi tidak valid',

            'voucher_id.exists' => 'Voucher tidak valid',

            'details.required' => 'Minimal satu tindakan harus ditambahkan',
            'details.array'    => 'Format tindakan tidak valid',

            'details.*.procedure_id.required' =>
                'Tindakan medis wajib dipilih',
            'details.*.procedure_id.exists' =>
                'Tindakan medis tidak ditemukan',

            'details.*.quantity.required' =>
                'Jumlah tindakan wajib diisi',
            'details.*.quantity.min' =>
                'Jumlah tindakan minimal 1',
        ];
    }

    /**
     * Data bersih yang siap dikirim ke service
     */
    public function validatedData(): array
    {
        return [
            'patient_name' => $this->patient_name,
            'insurance_id' => $this->insurance_id,
            'voucher_id'   => $this->voucher_id,
            'details'      => $this->details,
        ];
    }
}
