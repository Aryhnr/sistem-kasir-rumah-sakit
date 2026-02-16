<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class DailyTransactionReportMail extends Mailable
{
    public function __construct(
        protected string $filePath,
        protected string $date
    ) {}

    public function build()
    {
        return $this->subject("Laporan Transaksi {$this->date}")
            ->view('emails.daily-report')
            ->with(['date' => $this->date])
            ->attach($this->filePath);
    }
}
