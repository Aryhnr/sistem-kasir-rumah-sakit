@props([
    'type' => 'submit', // Pilihan: add, edit, show, delete, submit
    'url' => '#',       // Wajib diisi jika type add, edit, show, delete
    'label' => null,    // Opsional, teks tombol (jika kosong pake default)
])

@php
    // 1. Base Class (Semua tombol punya ini)
    $baseClass = "inline-flex items-center justify-center gap-2 font-medium transition-colors rounded-md focus:outline-none focus:ring-2 focus:ring-offset-1 disabled:opacity-50 disabled:cursor-not-allowed";

    // 2. Konfigurasi Style per Tipe (Warna, Border, Padding, Ukuran Font)
    $configs = [
        'add' => [
            'class' => 'bg-indigo-600 text-white border border-transparent hover:bg-indigo-700 focus:ring-indigo-500 px-4 py-2 text-sm',
            'icon'  => 'M12 4v16m8-8H4',
            'default_label' => 'Tambah Data'
        ],
        'edit' => [
            'class' => 'bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100 focus:ring-amber-500 px-3 py-1.5 text-xs',
            'icon'  => 'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z',
            'default_label' => 'Edit'
        ],
        'show' => [
            'class' => 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50 focus:ring-gray-500 px-3 py-1.5 text-xs',
            'icon'  => 'M15 12a3 3 0 11-6 0 3 3 0 016 0z M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z',
            'default_label' => 'Detail'
        ],
        'delete' => [
            'class' => 'bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 focus:ring-rose-500 px-3 py-1.5 text-xs',
            'icon'  => 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16',
            'default_label' => 'Hapus'
        ],
        'submit' => [
            'class' => 'bg-gray-900 text-white border border-transparent hover:bg-black focus:ring-gray-900 w-full sm:w-auto px-6 py-2.5 text-sm',
            'icon'  => 'M5 13l4 4L19 7',
            'default_label' => 'Simpan'
        ],
        'action' => [
            'class' => 'bg-indigo-50 text-indigo-600 hover:text-indigo-800 px-3 py-2 text-[10px] font-black uppercase tracking-widest',
            'icon'  => 'M12 4v16m8-8H4',
            'default_label' => 'Tambah Baris'
        ],

    ];

    // Ambil config sesuai tipe, kalau tidak ada, fallback ke submit
    $currentConfig = $configs[$type] ?? $configs['submit'];
    $finalClass = $baseClass . ' ' . $currentConfig['class'];
    $displayText = $label ?? ($slot->isEmpty() ? $currentConfig['default_label'] : $slot);
@endphp

{{-- LOGIC RENDERING --}}

@if($type === 'delete')
    {{-- Khusus tombol DELETE (Form) --}}
    <form action="{{ $url }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
        @csrf
        @method('DELETE')
        <button type="submit" {{ $attributes->merge(['class' => $finalClass]) }}>
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $currentConfig['icon'] }}" />
            </svg>
            <span>{{ $displayText }}</span>
        </button>
    </form>

@elseif(in_array($type, ['add', 'edit', 'show']))
    {{-- Tombol Link (A href) --}}
    <a href="{{ $url }}" {{ $attributes->merge(['class' => $finalClass]) }}>
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $currentConfig['icon'] }}" />
        </svg>
        <span>{{ $displayText }}</span>
    </a>

@else
    {{-- Tombol Biasa / Submit --}}
    <button type="submit" {{ $attributes->merge(['class' => $finalClass]) }}>
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $currentConfig['icon'] }}" />
        </svg>
        <span>{{ $displayText }}</span>
    </button>
@endif