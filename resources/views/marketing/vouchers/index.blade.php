@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Master Data Voucher Diskon</h1>
        <x-buttons.btn 
            type="add" 
            url="{{ route('marketing.vouchers.create') }}" 
            label="Tambah Voucher" 
        />
    </div>

    <x-tables.index>
        {{-- Slot Header (Jika ada search/filter) --}}
        <x-slot name="header">
            <h2 class="font-semibold text-gray-800">Daftar Voucher Marketing</h2>
            {{-- Anda bisa tambah tombol tambah data di sini --}}
        </x-slot>

        {{-- Slot Table Head --}}
        <x-slot name="thead">
            <th class="px-6 py-3">Asuransi</th>
            <th class="px-6 py-3">Tipe Diskon</th>
            <th class="px-6 py-3">Nilai Diskon</th>
            <th class="px-6 py-3">Periode Berlaku</th>
            <th class="px-6 py-3">Status</th>
            <th class="px-6 py-3 text-right">Aksi</th>
        </x-slot>

        {{-- Isi Body Tabel --}}
        @forelse($vouchers as $voucher)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900">{{ $voucher->insurance->name }}</div>
                </td>
                
                <td class="px-6 py-4 whitespace-nowrap">
                    @if($voucher->discount_type === 'percentage_capped')
                        <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800">Persentase (Max)</span>
                    @elseif($voucher->discount_type === 'percentage_unlimited')
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Persentase (Unlimited)</span>
                    @elseif($voucher->discount_type === 'flat_amount')
                        <span class="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-800">Nominal Flat</span>
                    @else
                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">-</span>
                    @endif
                </td>

                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">
                        @if($voucher->discount_type === 'percentage_capped')
                            <strong>{{ number_format($voucher->discount_value, 0) }}%</strong>
                            <br><span class="text-xs text-gray-500">Max: Rp {{ number_format($voucher->max_discount_amount, 0, ',', '.') }}</span>
                        @elseif($voucher->discount_type === 'percentage_unlimited')
                            <strong>{{ number_format($voucher->discount_value, 0) }}%</strong>
                            <br><span class="text-xs text-green-600">Tanpa Batas</span>
                        @elseif($voucher->discount_type === 'flat_amount')
                            <strong>Rp {{ number_format($voucher->discount_value, 0, ',', '.') }}</strong>
                            <br><span class="text-xs text-gray-500">Per Tindakan</span>
                        @endif
                    </div>
                </td>

                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{ $voucher->valid_from->format('d M Y') }}
                    <br>
                    <span class="text-xs text-gray-500">s/d {{ $voucher->valid_until->format('d M Y') }}</span>
                </td>

                <td class="px-6 py-4 whitespace-nowrap">
                    @if(now()->between($voucher->valid_from, $voucher->valid_until))
                        <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Aktif</span>
                    @elseif(now()->lt($voucher->valid_from))
                        <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Belum Aktif</span>
                    @else
                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">Kadaluarsa</span>
                    @endif
                </td>

                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                    {{-- Tombol Edit --}}
                    <x-buttons.btn 
                        type="edit" 
                        :url="route('marketing.vouchers.edit', $voucher->id)" 
                    />

                    {{-- Tombol Hapus --}}
                    <x-buttons.btn
                        type="delete" 
                        :url="route('marketing.vouchers.destroy', $voucher->id)" 
                    />
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-6 py-4 text-center text-gray-500">Belum ada data voucher</td>
            </tr>
        @endforelse

        {{-- Slot Footer --}}
        @if(method_exists($vouchers, 'links') && $vouchers->hasPages())
            <x-slot name="footer">
                {{ $vouchers->links() }}
            </x-slot>
        @endif
    </x-tables.index>

</div>
@endsection