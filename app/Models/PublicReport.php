<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PublicReport extends Model
{
    use HasUuids;

    protected $table = 'public_reports';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'merchant_id',
        'store_name',
        'store_address',
        'store_phone',
        'timezone',
        'sync_type',
        'snapshot_at',
        'today_revenue',
        'today_count',
        'month_revenue',
        'month_profit',
        'month_purchase',
        'payload',
    ];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'snapshot_at' => 'datetime',
            'today_revenue' => 'float',
            'today_count' => 'integer',
            'month_revenue' => 'float',
            'month_profit' => 'float',
            'month_purchase' => 'float',
        ];
    }

    public function merchant(): BelongsTo
    {
        return $this->belongsTo(Merchant::class);
    }
}
