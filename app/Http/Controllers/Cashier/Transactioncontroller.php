<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Http\Requests\TransactionRequest;
use App\Models\Transaction;
use App\Models\Procedure;
use App\Models\Insurance;
use App\Models\Voucher;
use App\Services\TransactionService;
use Illuminate\Http\Request;
use App\Services\PdfService;

class TransactionController extends Controller
{
    public function __construct(
        protected TransactionService $transactionService
    ) {}

    /**
     * List transaksi
     */
    public function index()
    {
        $transactions = Transaction::with([
                'insurance',
                'voucher',
                'cashier',
            ])
            ->orderByDesc('payment_date')
            ->paginate(10);

        return view('cashier.transactions.index', compact('transactions'));
    }

    /**
     * Form create transaksi
     */
    public function create()
    {
        $procedures = Procedure::with('activePrices')->get();

        $procedures->each(function ($procedure) {
            $procedure->activePrices->each(function ($price) {
                $price->start_date = optional($price->start_date)->format('Y-m-d');
                $price->end_date   = optional($price->end_date)->format('Y-m-d');
            });
        });

        return view('cashier.transactions.create', [
            'procedures' => $procedures,
            'insurances' => Insurance::orderBy('name')->get(),
            'vouchers'   => Voucher::whereDate('valid_from', '<=', now())
                ->whereDate('valid_until', '>=', now())
                ->get(),
        ]);
    }


    /**
     * Simpan transaksi
     */
    public function store(TransactionRequest $request)
    {
        $transaction = $this->transactionService
            ->createTransaction($request->validatedData());

        return redirect()
            ->route('cashier.transactions.show', $transaction->id)
            ->with('success', 'Transaksi berhasil disimpan');
    }

    /**
     * Detail transaksi
     */
    public function show(Transaction $transaction)
    {
        $transaction->load([
            'insurance',
            'voucher',
            'cashier',
            'details.procedure',
            'details.procedurePrice',
        ]);

        return view('cashier.transactions.show', compact('transaction'));
    }

    public function pdf(Transaction $transaction, PdfService $pdfService)
    {
        $transaction->load([
            'insurance',
            'voucher',
            'cashier',
            'details.procedure',
        ]);

        return $pdfService->transactionReceipt($transaction);
    }

}
