<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VoucherRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'insurance_id' => 'required|exists:insurances,id',
            'discount_type' => 'required|in:percentage_capped,percentage_unlimited,flat_amount',
            'discount_value' => 'required|numeric|min:0',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'valid_from' => 'required|date',
            'valid_until' => 'required|date|after_or_equal:valid_from',
        ];
    }

    public function messages(): array
    {
        return [
            'insurance_id.required' => 'Asuransi harus dipilih',
            'insurance_id.exists' => 'Asuransi tidak ditemukan',
            'discount_type.required' => 'Tipe diskon harus dipilih',
            'discount_type.in' => 'Tipe diskon tidak valid',
            'discount_value.required' => 'Nilai diskon harus diisi',
            'discount_value.numeric' => 'Nilai diskon harus berupa angka',
            'discount_value.min' => 'Nilai diskon minimal 0',
            'max_discount_amount.required_if' => 'Maksimal diskon harus diisi untuk tipe persentase dengan limit',
            'max_discount_amount.numeric' => 'Maksimal diskon harus berupa angka',
            'max_discount_amount.min' => 'Maksimal diskon minimal 0',
            'valid_from.required' => 'Tanggal mulai berlaku harus diisi',
            'valid_from.date' => 'Tanggal mulai berlaku tidak valid',
            'valid_until.required' => 'Tanggal akhir berlaku harus diisi',
            'valid_until.date' => 'Tanggal akhir berlaku tidak valid',
            'valid_until.after_or_equal' => 'Tanggal akhir berlaku harus setelah atau sama dengan tanggal mulai',
        ];
    }
}