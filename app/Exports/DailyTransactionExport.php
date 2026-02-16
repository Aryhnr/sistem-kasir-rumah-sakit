<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class DailyTransactionExport implements FromView
{
    public function __construct(
        protected $transactions
    ) {}

    public function view(): View
    {
        return view('exports.daily-transactions', [
            'transactions' => $this->transactions,
        ]);
    }
}
