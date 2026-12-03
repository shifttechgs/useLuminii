<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One change to a stock level. Written by App\Services\StockService only.
 */
class StockMovement extends Model
{
    use \App\Models\Concerns\BelongsToBusiness;

    public const TYPES = [
        'received'   => 'Received',
        'used'       => 'Used / written off',
        'job'        => 'Used on job',
        'job_return' => 'Returned from job',
        'correction' => 'Count correction',
    ];

    protected $fillable = [
        'business_id', 'stock_item_id', 'type', 'quantity', 'balance_after', 'job_id', 'user_id', 'note',
    ];

    protected $casts = [
        'quantity'      => 'decimal:2',
        'balance_after' => 'decimal:2',
    ];

    public function stockItem(): BelongsTo
    {
        return $this->belongsTo(StockItem::class)->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
