@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">
    
    {{-- Header --}}
    <div class="mb-8 border-b border-gray-200 pb-6">
        <h1 class="text-2xl font-bold text-gray-800 tracking-tight">Transaksi Pembayaran</h1>
        <p class="text-gray-500 text-sm">Input data pasien dan rincian tindakan medis secara akurat.</p>
    </div>

    <form method="POST" action="{{ route('cashier.transactions.store') }}" id="transactionForm">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            {{-- KOLOM KIRI: INFO PASIEN & TABEL TINDAKAN --}}
            <div class="lg:col-span-2 space-y-6">
                
                {{-- Card Informasi Dasar --}}
                <div class="bg-white border border-gray-200 rounded-md p-6">
                    <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Informasi Dasar</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-black text-gray-500 mb-1 uppercase tracking-wider">Nama Pasien</label>
                            <input type="text" name="patient_name"
                                class="w-full rounded border border-gray-300 focus:border-indigo-500 focus:ring-0 transition px-3 py-2 text-sm placeholder-gray-400"
                                placeholder="Contoh: Ahmad Subarjo" required>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-gray-500 mb-1 uppercase tracking-wider">Asuransi</label>
                            <select name="insurance_id" id="insurance_select"
                                class="w-full rounded border border-gray-300 focus:border-indigo-500 focus:ring-0 transition px-3 py-2 text-sm"
                                required>
                                <option value="">-- Pilih Asuransi --</option>
                                @foreach ($insurances as $insurance)
                                    <option value="{{ $insurance->id }}">{{ $insurance->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Tabel Tindakan Menggunakan Komponen --}}
                <x-tables.index>
                    <x-slot name="header">
                        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-widest">Rincian Tindakan</h3>
                        <x-buttons.btn
                            type="action"
                            label="Tambah Baris"
                            onclick="addRow()"
                        />


                    </x-slot>

                    <x-slot name="thead">
                        <th class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase">Tindakan</th>
                        <th class="px-4 py-3 text-left text-[10px] font-black text-gray-400 uppercase w-48">Harga Satuan</th>
                        <th class="px-4 py-3 text-center text-[10px] font-black text-gray-400 uppercase w-20">Qty</th>
                        <th class="px-4 py-3 text-right text-[10px] font-black text-gray-400 uppercase w-32">Subtotal</th>
                        <th class="px-4 py-3 w-10"></th>
                    </x-slot>

                    <tbody id="items" class="divide-y divide-gray-100 bg-white">
                        {{-- JS Injected Rows --}}
                    </tbody>
                </x-tables.index>
            </div>

            {{-- KOLOM KANAN: VOUCHER & TOTAL --}}
            <div class="space-y-6">
                {{-- Voucher Card --}}
                <div class="bg-white border border-gray-200 rounded-md p-6">
                    <label class="block text-[10px] font-black text-gray-500 mb-3 uppercase tracking-widest">Voucher Diskon</label>
                    <select name="voucher_id" id="voucher"
                        class="w-full rounded border border-gray-300 focus:border-indigo-500 focus:ring-0 transition px-3 py-2 text-sm">
                        <option value="">-- Tanpa Voucher --</option>
                        @foreach ($vouchers as $voucher)
                            <option value="{{ $voucher->id }}"
                                data-insurance="{{ $voucher->insurance_id }}"
                                data-type="{{ $voucher->discount_type }}"
                                data-value="{{ $voucher->discount_value }}"
                                data-max="{{ $voucher->max_discount_amount }}"
                            >
                                {{ $voucher->insurance?->name }} — 
                                @if ($voucher->discount_type === 'flat_amount')
                                    Rp{{ number_format($voucher->discount_value, 0, ',', '.') }}
                                @else
                                    {{ rtrim($voucher->discount_value, '.00') }}%
                                @endif
                            </option>
                        @endforeach
                    </select>
                    <p class="text-[10px] text-gray-400 mt-3 italic leading-relaxed font-medium">
                        *Voucher akan otomatis di-nonaktifkan jika asuransi tidak sesuai.
                    </p>
                </div>

                {{-- Total Card & Action --}}
                <div class="bg-gray-900 rounded-md p-6 text-white border border-gray-900 overflow-hidden relative">
                    {{-- Decorative Accent --}}
                    <div class="absolute top-0 right-0 w-24 h-24 bg-white/5 -mr-10 -mt-10 rounded-full"></div>

                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] relative z-10">Total Pembayaran</span>
                    <div class="text-3xl font-light mt-2 mb-8 relative z-10 tracking-tight">
                        <span class="text-lg opacity-50">Rp</span> <span id="grandTotal" class="font-bold">0</span>
                    </div>
                    
                    {{-- Tombol Submit Menggunakan Komponen --}}
                    <x-buttons.btn type="submit" label="Proses Transaksi" class="bg-indigo-600 hover:bg-indigo-500 w-full" />
                </div>
            </div>

        </div>
    </form>
</div>

{{-- JS SCRIPT --}}
<script>
    const procedures = @json($procedures);
    let index = 0;
    const insuranceSelect = document.getElementById('insurance_select');
    const voucherSelect = document.getElementById('voucher');

    window.addEventListener('DOMContentLoaded', () => { addRow(); });

    function addRow() {
        const tbody = document.getElementById('items');
        const inputBase = "w-full rounded border-gray-300 focus:border-indigo-500 focus:ring-0 text-sm py-1.5 px-2 transition";
        
        let rowHtml = `
            <tr class="group">
                <td class="px-4 py-3">
                    <select name="details[${index}][procedure_id]" class="${inputBase}" onchange="updatePrices(this)" required>
                        <option value="">-- Pilih Tindakan --</option>
                        ${procedures.map(p => `<option value="${p.id}">${p.name}</option>`).join('')}
                    </select>
                </td>
                <td class="px-4 py-3">
                    <select name="details[${index}][procedure_price_id]" class="price-select ${inputBase} bg-gray-50" onchange="recalculate()" required disabled>
                        <option value="">-- Harga Satuan --</option>
                    </select>
                </td>
                <td class="px-4 py-3">
                    <input type="number" name="details[${index}][quantity]" value="1" min="1" 
                        class="qty-input ${inputBase} text-center font-bold" oninput="recalculate()" required>
                </td>
                <td class="px-4 py-3 text-right font-bold text-gray-700 text-sm italic">
                    <span class="subtotal">0</span>
                </td>
                <td class="px-4 py-3 text-center">
                    <button type="button" onclick="this.closest('tr').remove(); recalculate();" 
                        class="text-gray-300 hover:text-rose-500 transition-colors p-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </td>
            </tr>
        `;
        tbody.insertAdjacentHTML('beforeend', rowHtml);
        index++;
    }

    function updatePrices(select) {
        let row = select.closest('tr');
        let priceSelect = row.querySelector('.price-select');
        priceSelect.innerHTML = '<option value="">-- Pilih Harga --</option>';
        
        let procedure = procedures.find(p => p.id == select.value);
        if (procedure && procedure.active_prices.length > 0) {
            priceSelect.disabled = false;
            priceSelect.classList.remove('bg-gray-50');
            procedure.active_prices.forEach(price => {
                let opt = document.createElement('option');
                opt.value = price.id;
                opt.dataset.nominal = price.unit_price;
                opt.text = `Rp ${Number(price.unit_price).toLocaleString('id-ID')}`;
                priceSelect.add(opt);
            });
            if(procedure.active_prices.length === 1) {
                priceSelect.selectedIndex = 1;
            }
        } else {
            priceSelect.disabled = true;
            priceSelect.classList.add('bg-gray-50');
        }
        recalculate();
    }

    function recalculate() {
        let total = 0;
        document.querySelectorAll('#items tr').forEach(row => {
            let ps = row.querySelector('.price-select');
            let opt = ps.options[ps.selectedIndex];
            let p = opt ? parseFloat(opt.dataset.nominal || 0) : 0;
            let q = parseFloat(row.querySelector('.qty-input').value || 0);
            let sub = p * q;
            row.querySelector('.subtotal').innerText = sub.toLocaleString('id-ID');
            total += sub;
        });
        document.getElementById('grandTotal').innerText = total.toLocaleString('id-ID');
    }

    insuranceSelect.addEventListener('change', function () {
        const selectedIns = this.value;
        voucherSelect.value = '';

        [...voucherSelect.options].forEach(option => {
            const vIns = option.dataset.insurance;
            if (!option.value) return; 

            if (vIns && vIns !== selectedIns) {
                option.disabled = true;
                option.classList.add('text-gray-300');
            } else {
                option.disabled = false;
                option.classList.remove('text-gray-300');
            }
        });
    });
</script>
@endsection