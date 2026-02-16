<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Transaction;
use App\Exports\DailyTransactionExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Mail;
use App\Mail\DailyTransactionReportMail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class DailyTransactionReport extends Command
{
    protected $signature = 'report:daily';
    protected $description = 'Kirim laporan transaksi harian';

    public function handle()
    {
        $date = Carbon::yesterday()->format('Y-m-d');

        $transactions = Transaction::whereDate('payment_date', $date)->get();

        if ($transactions->isEmpty()) {
            $this->info("Tidak ada transaksi tanggal {$date}");
            return Command::SUCCESS;
        }

        $fileName = "laporan-transaksi-{$date}.xlsx";

        Excel::store(
            new DailyTransactionExport($transactions),
            $fileName,
            'local'
        );

        $filePath = Storage::disk('local')->path($fileName);

        Mail::to('ytminecraft93@gmail.com')
            ->send(new DailyTransactionReportMail($filePath, $date));

        $this->info("Laporan {$date} berhasil dikirim");
        return Command::SUCCESS;
    }
}
