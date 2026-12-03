<?php

namespace App\Models;

use App\Services\StockService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobItem extends Model
{
    protected $fillable = [
        'job_id', 'stock_item_id', 'description', 'quantity', 'unit_price',
        'tax_rate', 'line_total', 'sort_order',
    ];

    protected $casts = [
        'unit_price'     => 'decimal:2',
        'line_total'     => 'decimal:2',
        'tax_rate'       => 'decimal:2',
        'stock_deducted' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $model) {
            $model->line_total = $model->quantity * $model->unit_price;
        });

        // a line linked to a stock item uses stock while its job is Completed (see StockService)
        static::saved(fn (self $model) => StockService::syncItem($model));
        static::deleted(fn (self $model) => StockService::releaseItem($model));
    }

    public function stockItem(): BelongsTo
    {
        return $this->belongsTo(StockItem::class)->withTrashed();
    }
}
