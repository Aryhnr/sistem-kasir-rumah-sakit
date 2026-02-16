@extends('layouts.app')

@section('content')
<div class="px-6 py-4">
    {{-- Header Sederhana & Navigasi --}}
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('marketing.vouchers.index') }}" 
           class="flex items-center justify-center w-9 h-9 bg-white border border-slate-200 rounded-lg text-slate-500 hover:bg-slate-50 hover:text-blue-600 transition shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </a>
        <div>
            <h1 class="text-lg font-bold text-slate-900 leading-tight">Edit Voucher Diskon</h1>
            <p class="text-xs text-slate-500">Kelola parameter diskon dan masa berlaku asuransi</p>
        </div>
    </div>
    
    @if ($errors->any())
        <div class="mb-5 p-4 bg-red-50 border border-red-100 text-red-700 rounded-lg">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('marketing.vouchers.update', $voucher->id) }}" method="POST">
        @csrf
        @method('PUT')
        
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
                                    <option value="{{ $insurance->id }}" 
                                            {{ old('insurance_id', $voucher->insurance_id) == $insurance->id ? 'selected' : '' }}>
                                        {{ $insurance->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Tipe Skema Diskon</label>
                            <select name="discount_type" id="discount_type" required class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 transition text-sm">
                                <option value="">-- Pilih Tipe Diskon --</option>
                                <option value="percentage_capped" {{ old('discount_type', $voucher->discount_type) == 'percentage_capped' ? 'selected' : '' }}>Persentase dengan Maksimal</option>
                                <option value="percentage_unlimited" {{ old('discount_type', $voucher->discount_type) == 'percentage_unlimited' ? 'selected' : '' }}>Persentase Tanpa Limit</option>
                                <option value="flat_amount" {{ old('discount_type', $voucher->discount_type) == 'flat_amount' ? 'selected' : '' }}>Nominal Flat per Tindakan</option>
                            </select>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                                    Nilai Diskon <span id="discount_unit" class="text-blue-500"></span>
                                </label>
                                <input type="number" step="0.01" name="discount_value" 
                                       value="{{ old('discount_value', $voucher->discount_value) }}" required 
                                       class="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg outline-none focus:border-blue-500 transition text-sm font-semibold">
                            </div>

                            <div class="space-y-1.5" id="max_discount_field">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Maksimal (Rp)</label>
                                <input type="number" step="0.01" name="max_discount_amount" 
                                       value="{{ old('max_discount_amount', $voucher->max_discount_amount) }}" 
                                       class="w-full px-3 py-2 bg-slate-50 border border-slate-300 rounded-lg outline-none focus:border-blue-500 transition text-sm">
                            </div>
                        </div>
                    </div>

                    {{-- Sisi Kanan: Masa Berlaku --}}
                    <div class="space-y-5 lg:border-l lg:pl-12 border-slate-100">
                        <div class="pb-2 border-b border-slate-100">
                            <h3 class="text-sm font-bold text-slate-800 italic">Pengaturan Periode</h3>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Berlaku Dari</label>
                                <input type="date" name="valid_from" 
                                       value="{{ old('valid_from', $voucher->valid_from->format('Y-m-d')) }}" required 
                                       class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:border-blue-500 outline-none">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-wider">Sampai Tanggal</label>
                                <input type="date" name="valid_until" 
                                       value="{{ old('valid_until', $voucher->valid_until->format('Y-m-d')) }}" required 
                                       class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:border-blue-500 outline-none">
                            </div>
                        </div>
                        
                        <div class="mt-6 p-4 bg-blue-50 rounded-lg border border-blue-100">
                            <p class="text-xs text-blue-700 leading-relaxed">
                                <strong>Catatan:</strong> Voucher akan otomatis berstatus <span class="font-bold underline">Aktif</span> jika tanggal hari ini berada di dalam rentang periode yang ditentukan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer Action --}}
            <div class="bg-slate-50 px-6 py-4 border-t border-slate-200 flex items-center justify-between">
                <span class="text-xs text-slate-400 italic">Terakhir diubah: {{ $voucher->updated_at->format('d M Y H:i') }}</span>
                <div class="flex items-center gap-4">
                    {{-- Tombol Batal (Link Biasa) --}}
                    <a href="{{ route('marketing.vouchers.index') }}" 
                    class="text-sm font-semibold text-slate-500 hover:text-slate-700 transition">
                        Batal
                    </a>

                    {{-- Tombol Simpan (Menggunakan Komponen) --}}
                    <x-buttons.btn 
                        type="submit" 
                        label="Simpan" 
                    />
                </div>
            </div>
        </div>
    </form>
</div>

<script>
document.getElementById('discount_type').addEventListener('change', function() {
    const maxDiscountField = document.getElementById('max_discount_field');
    const maxDiscountInput = document.querySelector('input[name="max_discount_amount"]');
    const discountUnit = document.getElementById('discount_unit');
    
    if (this.value === 'percentage_capped') {
        maxDiscountField.style.opacity = '1';
        maxDiscountField.style.pointerEvents = 'auto';
        maxDiscountInput.required = true;
        discountUnit.textContent = '(%)';
    } else if (this.value === 'percentage_unlimited') {
        maxDiscountField.style.opacity = '0.4';
        maxDiscountField.style.pointerEvents = 'none';
        maxDiscountInput.required = false;
        discountUnit.textContent = '(%)';
    } else if (this.value === 'flat_amount') {
        maxDiscountField.style.opacity = '0.4';
        maxDiscountField.style.pointerEvents = 'none';
        maxDiscountInput.required = false;
        discountUnit.textContent = '(Rp)';
    } else {
        maxDiscountField.style.opacity = '0.4';
        discountUnit.textContent = '';
    }
});

if (document.getElementById('discount_type').value) {
    document.getElementById('discount_type').dispatchEvent(new Event('change'));
}
</script>
@endsection