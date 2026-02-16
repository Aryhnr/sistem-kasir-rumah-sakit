<div class="p-4 mb-4 text-sm text-rose-700 bg-rose-50 border border-rose-200 rounded-md" role="alert">
    <div class="flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <span class="font-medium">Terjadi Kesalahan!</span>
    </div>
    <div class="mt-1 ml-7">
        {{ $slot }}
    </div>
</div>