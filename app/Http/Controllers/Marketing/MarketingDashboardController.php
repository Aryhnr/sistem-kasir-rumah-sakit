<?php

namespace App\Http\Controllers\Marketing;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Insurance;
use Illuminate\Http\Request;
use DB;

class MarketingDashboardController extends Controller
{

    public function index(Request $request)
    {
        // Ambil input atau default ke awal/akhir bulan
        $startRaw = $request->start_date ?? now()->startOfMonth()->toDateString();
        $endRaw   = $request->end_date ?? now()->endOfMonth()->toDateString();

        $start = \Carbon\Carbon::parse($startRaw)->startOfDay();
        $end   = \Carbon\Carbon::parse($endRaw)->endOfDay();


        $totalTransactions = Transaction::whereBetween('payment_date', [$start, $end])->count();

        $totalDiscount = Transaction::whereBetween('payment_date', [$start, $end])
            ->sum('discount_amount');

        $totalRevenue = Transaction::whereBetween('payment_date', [$start, $end])
            ->sum('total_amount');

        /** Asuransi dengan kunjungan terbanyak */
        $visits = Transaction::select('insurance_id', DB::raw('COUNT(*) as total'))
            ->whereBetween('payment_date', [$start, $end])
            ->groupBy('insurance_id')
            ->with('insurance')
            ->orderByDesc('total')
            ->get();

        /** Pembayaran per asuransi */
        $payments = Transaction::select('insurance_id', DB::raw('SUM(total_amount) as total'))
            ->whereBetween('payment_date', [$start, $end])
            ->groupBy('insurance_id')
            ->with('insurance')
            ->get();

        $chartPaymentData = $payments->map(fn($item) => round($item->total / 1000000, 2));

        $startView = $start->toDateString();
        $endView   = $end->toDateString();

        return view('marketing.dashboard', [
            'totalTransactions' => $totalTransactions,
            'totalDiscount' => $totalDiscount,
            'totalRevenue' => $totalRevenue,
            'visits' => $visits,
            'payments' => $payments,
            'chartPaymentData' => $chartPaymentData,
            'start' => $start,
            'end' => $end
        ]);
    }
}
