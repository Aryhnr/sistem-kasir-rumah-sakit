<?php

namespace App\Services;

use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfService
{
    public function transactionReceipt(Transaction $transaction)
    {
        $pdf = Pdf::loadView(
            'pdf.receipt',
            compact('transaction')
        );

        return $pdf->stream(
            'receipt-' . $transaction->transaction_code . '.pdf'
        );
    }
}
