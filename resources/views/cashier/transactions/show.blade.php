@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-6">

    {{-- Header Page --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Detail Transaksi</h1>
            <p class="text-sm text-gray-500 mt-1">
                ID Transaksi: <span class="font-mono font-bold text-indigo-600">{{ $transaction->transaction_code }}</span>
            </p>
        </div>

        <x-buttons.btn 
            type="show" 
            url="{{ route('cashier.transactions.index') }}" 
            label="Kembali ke Daftar" 
        />
    </div>

    {{-- Section: Informasi Utama (Grid) --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        {{-- Box Pasien --}}
        <div class="border border-gray-200 rounded-md p-5 bg-white">
            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4">Informasi Pasien</h3>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-500 text-sm">Nama Pasien</span>
                    <span class="font-semibold text-gray-900 text-sm">{{ $transaction->patient_name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500 text-sm">Asuransi</span>
                    <span class="px-2 py-0.5 bg-gray-100 text-gray-700 rounded text-xs font-medium">
                        {{ $transaction->insurance?->name ?? 'Tanpa Asuransi' }}
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500 text-sm">Voucher</span>
                    <span class="text-gray-900 text-sm font-mono italic">
                        {{ $transaction->voucher ? strtoupper($transaction->voucher->discount_type) : '-' }}
                    </span>
                </div>
            </div>
        </div>

        {{-- Box Transaksi --}}
        <div class="border border-gray-200 rounded-md p-5 bg-white">
            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4">Informasi Transaksi</h3>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-500 text-sm">Petugas Kasir</span>
                    <span class="font-semibold text-gray-900 text-sm">{{ $transaction->cashier?->name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500 text-sm">Waktu Pembayaran</span>
                    <span class="text-gray-900 text-sm">
                        {{ $transaction->payment_date?->format('d M Y, H:i') }}
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-500 text-sm">Status</span>
                    <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-100 rounded text-xs font-bold">LUNAS</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Section: Tabel Detail Tindakan --}}
    <div class="mb-8">
        <h3 class="text-sm font-bold text-gray-800 mb-4 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
            </svg>
            Rincian Tindakan / Prosedur
        </h3>
        
        <x-tables.index>
            <x-slot name="thead">
                <th class="px-6 py-3">Tindakan</th>
                <th class="px-6 py-3 text-right">Harga Satuan</th>
                <th class="px-6 py-3 text-center">Qty</th>
                <th class="px-6 py-3 text-right">Subtotal</th>
                <th class="px-6 py-3 text-right text-rose-600">Diskon Item</th>
                <th class="px-6 py-3 text-right">Total Akhir</th>
            </x-slot>

            @foreach ($transaction->details as $detail)
                <tr class="hover:bg-gray-50 transition-colors">
                    <td class="px-6 py-4 font-medium text-gray-900">
                        {{ $detail->procedure?->name }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        Rp{{ number_format($detail->unit_price, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 text-center font-semibold">
                        {{ $detail->quantity }}
                    </td>
                    <td class="px-6 py-4 text-right">
                        Rp{{ number_format($detail->unit_price * $detail->quantity, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 text-right text-rose-500 text-xs">
                        -Rp{{ number_format($detail->discount_amount, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 text-right font-bold text-gray-900">
                        Rp{{ number_format($detail->total_price, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </x-tables.index>
    </div>

    {{-- Section: Ringkasan Biaya & Action --}}
    <div class="flex flex-col md:flex-row justify-between items-start gap-6">
        {{-- Cetak Button --}}
        <div class="flex justify-end">
            <a href="{{ route('cashier.transactions.pdf', $transaction->id) }}"
            target="_blank"
            class="inline-flex items-center gap-2 px-4 py-2 
                    bg-gray-800 text-white text-sm font-medium 
                    rounded-lg shadow 
                    hover:bg-black hover:shadow-md 
                    focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 
                    transition">
                
                {{-- Icon Print --}}
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M6 9V2h12v7M6 18h12v4H6v-4zm-2-6h16a2 2 0 012 2v4H2v-4a2 2 0 012-2z"/>
                </svg>

                Cetak Faktur (PDF)
            </a>
        </div>


        {{-- Grand Total Box --}}
        <div class="w-full md:w-80 border border-gray-200 rounded-md bg-gray-50 p-5 space-y-3">
            <div class="flex justify-between text-sm text-gray-600">
                <span>Subtotal Keseluruhan</span>
                <span>Rp{{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between text-sm text-rose-600">
                <span>Total Diskon</span>
                <span>-Rp{{ number_format($transaction->discount_amount, 0, ',', '.') }}</span>
            </div>
            <div class="border-t border-gray-200 pt-3 flex justify-between items-center">
                <span class="font-bold text-gray-900">Total Bayar</span>
                <span class="text-xl font-black text-indigo-600">
                    Rp{{ number_format($transaction->total_amount, 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>

</div>
@endsection