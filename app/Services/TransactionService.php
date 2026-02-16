<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Procedure;
use App\Models\ProcedurePrice;
use App\Models\Voucher;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class TransactionService
{
    public function createTransaction(array $data): Transaction
    {
        return DB::transaction(function () use ($data) {

            $detailsData = $data['details'];
            unset($data['details']);

            $subtotal = 0;
            $totalDiscount = 0;

            // Voucher Validation, jika pake validation
            $voucher = null;
            if (!empty($data['voucher_id'])) {
                $voucher = Voucher::findOrFail($data['voucher_id']);

                // Voucher harus sesuai asuransi
                if ($voucher->insurance_id !== $data['insurance_id']) {
                    throw ValidationException::withMessages([
                        'voucher_id' =>
                            'Voucher tidak berlaku untuk asuransi yang dipilih'
                    ]);
                }

                // Voucher harus aktif (periode)
                $today = now()->toDateString();

                if (
                    ($voucher->valid_from  && $voucher->valid_from->toDateString() > $today) ||
                    ($voucher->valid_until && $voucher->valid_until->toDateString() < $today)
                ) {
                    throw ValidationException::withMessages([
                        'voucher_id' =>
                            'Voucher sudah tidak berlaku'
                    ]);
                }
            }

            // Membuat transaksi
            $transaction = Transaction::create([
                'transaction_code' => $this->generateTransactionCode(),
                'patient_name'     => $data['patient_name'],
                'insurance_id'     => $data['insurance_id'],
                'voucher_id'       => $voucher?->id,
                'subtotal'         => 0,
                'discount_amount'  => 0,
                'total_amount'     => 0,
                'payment_date'     => now(),
                'cashier_id'       => Auth::id(),
            ]);


            // Transaksi detail, untuk setiap tindakan medis
            foreach ($detailsData as $item) {
                $procedure = Procedure::findOrFail($item['procedure_id']);

                // Ambil harga AKTIF hari ini
                $price = ProcedurePrice::getCurrentPrice(
                    $procedure->id,
                    now()
                );

                if (!$price) {
                    throw ValidationException::withMessages([
                        'details' =>
                            "Harga tidak ditemukan untuk tindakan {$procedure->name}"
                    ]);
                }

                $qty = (int) $item['quantity'];
                $unitPrice = (float) $price->unit_price;
                $lineSubtotal = $qty * $unitPrice;

                // Diskon per tindakan
                $lineDiscount = 0;
                if ($voucher) {
                    $lineDiscount = app(VoucherService::class)
                        ->calculateDiscount($voucher, $lineSubtotal);
                }

                $lineTotal = max($lineSubtotal - $lineDiscount, 0);

                TransactionDetail::create([
                    'transaction_id'     => $transaction->id,
                    'procedure_id'       => $procedure->id,
                    'procedure_price_id' => $price->id,
                    'quantity'           => $qty,
                    'unit_price'         => $unitPrice,
                    'discount_amount'    => $lineDiscount,
                    'total_price'        => $lineTotal,
                ]);

                $subtotal += $lineSubtotal;
                $totalDiscount += $lineDiscount;
            }


            // Update Total
            $transaction->update([
                'subtotal'        => $subtotal,
                'discount_amount' => $totalDiscount,
                'total_amount'    => max($subtotal - $totalDiscount, 0),
            ]);

            return $transaction;
        });
    }

    /**
     * Generate kode transaksi
     */
    private function generateTransactionCode(): string
    {
        return 'TRX-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6));
    }
}
