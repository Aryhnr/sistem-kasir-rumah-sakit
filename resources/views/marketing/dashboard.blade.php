@extends('layouts.app')

@section('content')
<div class="space-y-8">

    {{-- HEADER --}}
    <div class="flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Dashboard Marketing</h1>
            <p class="text-sm font-medium text-slate-500 mt-1">Statistik transaksi & performa asuransi</p>
        </div>

        {{-- FILTER PERIODE - Model Compact Grid --}}
        <form method="GET" class="w-full lg:w-auto">
            <div class="grid grid-cols-2 sm:flex sm:items-center gap-2 bg-white p-1.5 rounded-lg border border-gray-200 shadow-sm">
                
                {{-- Input Start Date --}}
                <div class="flex flex-col px-2 py-1 border-r border-gray-100 sm:border-r">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-tight">Mulai</span>
                    <input type="date" name="start_date" value="{{ $start->toDateString() }}"
                        class="border-none p-0 focus:ring-0 text-sm bg-transparent font-semibold text-slate-700 leading-tight">
                </div>

                {{-- Input End Date --}}
                <div class="flex flex-col px-2 py-1">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-tight">Selesai</span>
                    <input type="date" name="end_date" value="{{ $end->toDateString() }}"
                        class="border-none p-0 focus:ring-0 text-sm bg-transparent font-semibold text-slate-700 leading-tight">
                </div>
                
                {{-- Tombol Filter (Full width di mobile, Auto di desktop) --}}
                <div class="col-span-2 sm:col-auto">
                    <x-buttons.btn type="submit" label="Filter" class="w-full sm:h-full py-2 px-6 rounded-md text-xs uppercase tracking-widest" />
                </div>
            </div>
        </form>
    </div>

    {{-- KPI CARDS --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-md border border-gray-200">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Transaksi</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $totalTransactions }}</p>
        </div>

        <div class="bg-white p-6 rounded-md border border-gray-200">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Diskon</p>
            <p class="mt-2 text-3xl font-bold text-rose-600">Rp{{ number_format($totalDiscount, 0, ',', '.') }}</p>
        </div>

        <div class="bg-white p-6 rounded-md border border-gray-200 border-b-4 border-b-emerald-500">
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest text-emerald-600">Total Revenue</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- CHARTS --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-md border border-gray-200 p-6">
            <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6">Kunjungan per Asuransi</h3>
            <div class="h-[300px]">
                <canvas id="visitChart"></canvas>
            </div>
        </div>

        <div class="bg-white rounded-md border border-gray-200 p-6">
            <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-6">Pembayaran per Asuransi</h3>
            <div class="h-[300px]">
                <canvas id="paymentChart"></canvas>
            </div>
        </div>
    </div>

    {{-- TABLE TOP ASURANSI --}}
    <div>
        <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4 ml-1">Top Asuransi (Periode Dipilih)</h3>
        <x-tables.index>
            <x-slot name="thead">
                <th class="px-6 py-3 text-[10px] font-black uppercase">Asuransi</th>
                <th class="px-6 py-3 text-[10px] font-black uppercase">Kunjungan</th>
                <th class="px-6 py-3 text-right text-[10px] font-black uppercase">Total Pembayaran</th>
            </x-slot>

            @forelse ($visits as $row)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 font-bold text-slate-800">{{ $row->insurance->name ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $row->total }} Kunjungan</td>
                    <td class="px-6 py-4 font-bold text-right text-indigo-600">
                        Rp{{ number_format($payments->firstWhere('insurance_id', $row->insurance_id)?->total ?? 0, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="px-6 py-10 text-center text-slate-400 italic font-medium">Data tidak ditemukan untuk periode ini.</td>
                </tr>
            @endforelse
        </x-tables.index>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
    // Data diambil langsung dari variabel yang sudah diolah di Controller
    const visitLabels = @json($visits->pluck('insurance.name'));
    const visitData   = @json($visits->pluck('total'));

    const paymentLabels = @json($payments->pluck('insurance.name'));
    const paymentData   = @json($chartPaymentData); // Langsung panggil hasil olahan Controller

    // Chart Kunjungan
    new Chart(document.getElementById('visitChart'), {
        type: 'bar',
        data: {
            labels: visitLabels,
            datasets: [{
                data: visitData,
                backgroundColor: '#6366f1',
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });

    // Chart Pembayaran
    new Chart(document.getElementById('paymentChart'), {
        type: 'line',
        data: {
            labels: paymentLabels,
            datasets: [{
                data: paymentData,
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99,102,241,.05)',
                fill: true,
                tension: .4,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    ticks: {
                        // Gunakan anon function standar
                        callback: function(value) {
                            return 'Rp ' + value + 'M';
                        }
                    }
                }
            }
        }
    });
</script>
@endpush