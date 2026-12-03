<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * A part or material the business keeps in stock (Business plan).
 * Change quantity_on_hand only through App\Services\StockService, so every change is logged.
 */
class StockItem extends Model
{
    use \App\Models\Concerns\BelongsToBusiness;
    use SoftDeletes;

    protected $fillable = [
        'business_id', 'sku', 'name', 'unit', 'reorder_level',
        'unit_cost', 'sell_price', 'supplier', 'notes', 'is_active',
    ];

    protected $casts = [
        'quantity_on_hand' => 'decimal:2',
        'reorder_level'    => 'decimal:2',
        'unit_cost'        => 'decimal:2',
        'sell_price'       => 'decimal:2',
        'is_active'        => 'boolean',
    ];

    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class)->latest('id');
    }

    public function isLow(): bool
    {
        return $this->reorder_level !== null && (float) $this->quantity_on_hand <= (float) $this->reorder_level;
    }

    public function scopeLow($query)
    {
        return $query->whereNotNull('reorder_level')->whereColumn('quantity_on_hand', '<=', 'reorder_level');
    }

    /** "Copper pipe 15mm (SKU CP15)" for dropdowns. */
    public function label(): string
    {
        return $this->name . ($this->sku ? " ({$this->sku})" : '');
    }
}
