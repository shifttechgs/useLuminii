<?php

namespace App\Filament\Resources\StockItemResource\Pages;

use App\Filament\Resources\StockItemResource;
use App\Services\StockService;
use Filament\Resources\Pages\CreateRecord;

class CreateStockItem extends CreateRecord
{
    protected static string $resource = StockItemResource::class;

    protected function afterCreate(): void
    {
        $opening = (float) ($this->data['opening_quantity'] ?? 0);
        if ($opening > 0) {
            StockService::move($this->record, $opening, 'received', null, 'Opening stock');
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
