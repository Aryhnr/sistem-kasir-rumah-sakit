<div class="w-full bg-white border border-gray-200 rounded-md overflow-hidden">
    {{-- Optional Header (Pencarian/Filter) --}}
    @if(isset($header))
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50 flex flex-col sm:flex-row justify-between items-center gap-4">
            {{ $header }}
        </div>
    @endif

    {{-- Table Area --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-600">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 border-b border-gray-200">
                <tr>
                    {{ $thead }}
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    {{-- Optional Footer (Pagination) --}}
    @if(isset($footer))
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            {{ $footer }}
        </div>
    @endif
</div>