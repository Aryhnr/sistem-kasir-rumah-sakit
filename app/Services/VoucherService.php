<?php

namespace App\Services;

use App\Models\Voucher;

class VoucherService
{
    public function getAllVouchers(int $perPage = 10)
    {
        return Voucher::with('insurance')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    public function getVoucherById(int $id)
    {
        return Voucher::with('insurance')->findOrFail($id);
    }

    public function createVoucher(array $data)
    {
        return Voucher::create($data);
    }

    public function updateVoucher(int $id, array $data)
    {
        $voucher = Voucher::findOrFail($id);
        $voucher->update($data);
        return $voucher;
    }

    public function deleteVoucher(int $id)
    {
        $voucher = Voucher::findOrFail($id);
        $voucher->delete();
        return true;
    }

    public function getActiveVoucherByInsurance(string $insuranceId, string $date)
    {
        return Voucher::where('insurance_id', $insuranceId)
            ->where('valid_from', '<=', $date)
            ->where('valid_until', '>=', $date)
            ->first();
    }

    public function calculateDiscount(Voucher $voucher, float $amount): float
    {
        $discountValue = (float) $voucher->discount_value;

        $discount = match ($voucher->discount_type) {
            'percentage_capped'    => $this->applyPercentageCapped(
                                        $amount,
                                        $discountValue,
                                        $voucher->max_discount_amount !== null
                                            ? (float) $voucher->max_discount_amount
                                            : null
                                      ),
            'percentage_unlimited' => $amount * ($discountValue / 100),
            'flat_amount'          => min($discountValue, $amount),
            default                => 0.0,
        };

        return max(round($discount, 2), 0.0);
    }

    private function applyPercentageCapped(float $amount, float $percentage, ?float $maxCap): float
    {
        $discount = $amount * ($percentage / 100);

        if ($maxCap !== null && $maxCap > 0) {
            $discount = min($discount, $maxCap);
        }

        return $discount;
    }
}