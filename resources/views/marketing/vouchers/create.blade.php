@extends('layouts.app')

@section('content')
<div class="px-6 py-4">
    {{-- Header Sederhana --}}
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('marketing.vouchers.index') }}" 
           class="flex items-center justify-center w-9 h-9 bg-white border border-slate-200 rounded-lg text-slate-500 hover:bg-slate-50 hover:text-blue-600 transition shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </a>
        <div>
            <h1 class="text-lg font-bold text-slate-900 leading-tight">Buat Voucher Baru</h1>
            <p class="text-xs text-slate-500">Tambah data konfigurasi diskon asuransi baru</p>
        </div>
    </div>
    
    @if ($errors->any())
        <div class="mb-5 p-4 bg-red-50 border border-red-100 text-red-700 rounded-lg shadow-sm">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('marketing.vouchers.store') }}" method="POST">
        @csrf
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
            <div class="p-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-12 gap-y-6">
                    
                    {{-- Sisi Kiri: Konfigurasi Diskon --}}
                    <div class="space-y-5">
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Asuransi Partner</label>
                            <select name="insurance_id" required class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition text-sm">
                                <option value="">-- Pilih Asuransi --</option>
                                @foreach($insurances as $insurance)
                                    <option value="{{ $insurance->id }}" {{ old('insurance_id') == $insurance->id ? 'selected' : '' }}>
                                        {{ $insurance->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Tipe Diskon</label>
                            <select name="discount_type" id="discount_type" required class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition text-sm">
                                <option value="">-- Pilih Tipe Diskon --</option>
                                <option value="percentage_capped" {{ old('discount_type') == 'percentage_capped' ? 'selected' : '' }}>Persentase dengan Maksimal</option>
                                <option value="percentage_unlimited" {{ old('discount_type') == 'percentage_unlimited' ? 'selected' : '' }}>Persentase Tanpa Limit</option>
                                <option value="flat_amount" {{ old('discount_type') == 'flat_amount' ? 'selected' : '' }}>Nominal Flat per Tindakan</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                                    Nilai Diskon <span id="discount_unit" class="text-blue-500"></span>
                                </label>
                                <input type="number" step="0.01" name="discount_value" value="{{ old('discount_value') }}" required 
                                       class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg outline-none focus:border-blue-500 transition text-sm font-semibold">
                            </div>

                            <div class="space-y-1.5" id="max_discount_field" style="display: none;">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Maksimal (Rp)</label>
                                <input type="number" step="0.01" name="max_discount_amount" value="{{ old('max_discount_amount') }}" 
                                       class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg outline-none focus:border-blue-500 transition text-sm">
                            </div>
                        </div>
                        <p class="text-[10px] text-slate-400 leading-relaxed italic" id="discount_hint">
                            * Pilih tipe diskon untuk melihat petunjuk pengisian.
                        </p>
                    </div>

                    {{-- Sisi Kanan: Periode & Panduan --}}
                    <div class="space-y-5 lg:border-l lg:pl-12 border-slate-100">
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Masa Berlaku</label>
                            <div class="grid grid-cols-2 gap-3">
                                <input type="date" name="valid_from" value="{{ old('valid_from') }}" required 
                                       class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:border-blue-500 outline-none">
                                <input type="date" name="valid_until" value="{{ old('valid_until') }}" required 
                                       class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:border-blue-500 outline-none">
                            </div>
                        </div>

                        {{-- Box Panduan Singkat --}}
                        <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-3">
                            <h4 class="text-[11px] font-bold text-slate-700 uppercase flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg>
                                Referensi Pengisian
                            </h4>
                            <div class="space-y-2 text-[11px] text-slate-600 leading-snug">
                                <p><strong>Reliance:</strong> Tipe Persentase Maksimal. Nilai: <code class="bg-white px-1 border rounded">5</code>, Max: <code class="bg-white px-1 border rounded">35000</code></p>
                                <p><strong>Allianz:</strong> Tipe Persentase Tanpa Limit. Nilai: <code class="bg-white px-1 border rounded">1</code></p>
                                <p><strong>Prudential:</strong> Tipe Nominal Flat. Nilai: <code class="bg-white px-1 border rounded">15000</code></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Footer --}}
            <div class="bg-slate-50 px-6 py-4 border-t border-slate-200 flex justify-end items-center gap-4">
                <a href="{{ route('marketing.vouchers.index') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-700">Batal</a>
                <x-buttons.btn 
                    type="submit" 
                    label="Simpan" 
                />
            </div>
        </div>
    </form>
</div>

<script>
document.getElementById('discount_type').addEventListener('change', function() {
    const maxDiscountField = document.getElementById('max_discount_field');
    const maxDiscountInput = document.querySelector('input[name="max_discount_amount"]');
    const discountUnit = document.getElementById('discount_unit');
    const discountHint = document.getElementById('discount_hint');
    
    if (this.value === 'percentage_capped') {
        maxDiscountField.style.display = 'block';
        maxDiscountInput.required = true;
        discountUnit.textContent = '(%)';
        discountHint.innerHTML = '<strong>* Persentase Maksimal:</strong> Isi diskon dalam % dan tentukan batas maksimal Rp.';
    } else if (this.value === 'percentage_unlimited') {
        maxDiscountField.style.display = 'none';
        maxDiscountInput.required = false;
        maxDiscountInput.value = '';
        discountUnit.textContent = '(%)';
        discountHint.innerHTML = '<strong>* Persentase Tanpa Limit:</strong> Diskon % akan dihitung dari total tanpa batas maksimal.';
    } else if (this.value === 'flat_amount') {
        maxDiscountField.style.display = 'none';
        maxDiscountInput.required = false;
        maxDiscountInput.value = '';
        discountUnit.textContent = '(Rp)';
        discountHint.innerHTML = '<strong>* Nominal Flat:</strong> Diskon tetap (Rupiah) per tindakan pasien.';
    } else {
        maxDiscountField.style.display = 'none';
        maxDiscountInput.required = false;
        discountUnit.textContent = '';
        discountHint.textContent = '* Pilih tipe diskon untuk melihat petunjuk pengisian.';
    }
});

if (document.getElementById('discount_type').value) {
    document.getElementById('discount_type').dispatchEvent(new Event('change'));
}
</script>
@endsection