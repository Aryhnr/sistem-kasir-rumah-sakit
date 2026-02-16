<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class ProcedurePrice extends Model
{
    use HasUuids;

    protected $fillable = [
        'id',
        'procedure_id',
        'unit_price',
        'start_date',
        'end_date',
    ];

    public $incrementing = false;
    protected $keyType = 'string';

    protected $casts = [
        'unit_price' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function procedure(): BelongsTo
    {
        return $this->belongsTo(Procedure::class);
    }

    /**
     * Check apakah harga aktif pada tanggal tertentu
     */
    public function isActive(?Carbon $date = null): bool
    {
        $date = $date ?? now();

        return
            (!$this->start_date || $this->start_date->lte($date)) &&
            (!$this->end_date || $this->end_date->gte($date));
    }

    /**
     * Ambil SATU harga aktif (paling baru)
     */
    public static function getCurrentPrice(
        string $procedureId,
        ?Carbon $date = null
    ): ?self {
        $date = $date ?? now();

        return self::where('procedure_id', $procedureId)
            ->where(function ($q) use ($date) {
                $q->whereNull('start_date')
                  ->orWhereDate('start_date', '<=', $date);
            })
            ->where(function ($q) use ($date) {
                $q->whereNull('end_date')
                  ->orWhereDate('end_date', '>=', $date);
            })
            ->orderByDesc('start_date') // paling baru
            ->first();
    }

    /**
     * Ambil SEMUA harga aktif (untuk dropdown / audit)
     */
    public static function getActivePrices(
        string $procedureId,
        ?Carbon $date = null
    ) {
        $date = $date ?? now();

        return self::where('procedure_id', $procedureId)
            ->where(function ($q) use ($date) {
                $q->whereNull('start_date')
                  ->orWhereDate('start_date', '<=', $date);
            })
            ->where(function ($q) use ($date) {
                $q->whereNull('end_date')
                  ->orWhereDate('end_date', '>=', $date);
            })
            ->orderByDesc('start_date')
            ->get();
    }
}
