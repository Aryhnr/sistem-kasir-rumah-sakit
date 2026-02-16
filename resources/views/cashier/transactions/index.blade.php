@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-6">

    {{-- Header & Button Tambah --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Daftar Transaksi</h1>
        
        <x-buttons.btn 
            type="add" 
            url="{{ route('cashier.transactions.create') }}" 
            label="Transaksi Baru" 
        />
    </div>

    {{-- Alert Success --}}
    @if (session('success'))
        <x-alerts.success>
            {{ session('success') }}
        </x-alerts.success>
    @endif

    {{-- Table Component --}}
    <x-tables.index>
        <x-slot name="thead">
            <th class="px-6 py-3">Kode</th>
            <th class="px-6 py-3">Pasien</th>
            <th class="px-6 py-3">Asuransi</th>
            <th class="px-6 py-3 text-right">Subtotal</th>
            <th class="px-6 py-3 text-right">Diskon</th>
            <th class="px-6 py-3 text-right">Total</th>
            <th class="px-6 py-3 text-center">Tanggal</th>
            <th class="px-6 py-3 text-center">Aksi</th>
        </x-slot>

        @forelse ($transactions as $trx)
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4 font-mono text-xs font-bold text-indigo-600">
                    {{ $trx->transaction_code }}
                </td>
                <td class="px-6 py-4 font-medium text-gray-900">
                    {{ $trx->patient_name }}
                </td>
                <td class="px-6 py-4">
                    {{ $trx->insurance?->name ?? '-' }}
                </td>
                <td class="px-6 py-4 text-right">
                    Rp{{ number_format($trx->subtotal, 0, ',', '.') }}
                </td>
                <td class="px-6 py-4 text-right text-rose-600">
                    -Rp{{ number_format($trx->discount_amount, 0, ',', '.') }}
                </td>
                <td class="px-6 py-4 text-right font-bold text-gray-900">
                    Rp{{ number_format($trx->total_amount, 0, ',', '.') }}
                </td>
                <td class="px-6 py-4 text-center text-xs text-gray-500">
                    {{ $trx->payment_date?->format('d/m/Y H:i') }}
                </td>
                <td class="px-6 py-4 text-center">
                    <x-buttons.btn 
                        type="show" 
                        url="{{ route('cashier.transactions.show', $trx->id) }}" 
                    />
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="px-6 py-10 text-center text-gray-400 italic">
                    Belum ada data transaksi yang tercatat.
                </td>
            </tr>
        @endforelse

        {{-- Pagination di Footer Table --}}
        @if($transactions->hasPages())
            <x-slot name="footer">
                {{ $transactions->links() }}
            </x-slot>
        @endif
    </x-tables.index>

</div>
@endsection