<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Procedure extends Model
{
    use HasUuids;

    protected $fillable = ['id', 'name'];

    public $incrementing = false;
    protected $keyType = 'string';

    public function prices(): HasMany
    {
        return $this->hasMany(ProcedurePrice::class);
    }

    /**
     * Get harga yang berlaku untuk tanggal tertentu
     */
    // app/Models/Procedure.php

    public function activePrices()
    {
        $now = now();
        return $this->hasMany(ProcedurePrice::class)
            ->where(function ($q) use ($now) {
                $q->whereNull('start_date')
                ->orWhereDate('start_date', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('end_date')
                ->orWhereDate('end_date', '>=', $now);
            })
            ->orderByDesc('start_date');
    }
}