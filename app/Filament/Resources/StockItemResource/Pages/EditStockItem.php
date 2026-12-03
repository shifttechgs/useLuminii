<?php

namespace App\Filament\Resources\StockItemResource\Pages;

use App\Filament\Resources\StockItemResource;
use App\Models\StockItem;
use App\Services\StockService;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Pages\EditRecord;

class EditStockItem extends EditRecord
{
    protected static string $resource = StockItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('adjust')
                ->label('Adjust stock')
                ->icon('heroicon-o-arrows-up-down')
                ->form([
                    Forms\Components\Radio::make('type')
                        ->options([
                            'received'   => 'Received stock (add)',
                            'used'       => 'Used or written off (take off)',
                            'correction' => 'Counted: set the level',
                        ])
                        ->default('received')->required(),
                    Forms\Components\TextInput::make('quantity')->numeric()->required()->minValue(0),
                    Forms\Components\TextInput::make('note')->maxLength(255),
                ])
                ->action(function (array $data) {
                    /** @var StockItem $item */
                    $item = $this->record;
                    StockService::adjust($item, $data['type'], (float) $data['quantity'], $data['note'] ?? null);
                    \Filament\Notifications\Notification::make()->title('Stock updated')->success()->send();
                    $this->redirect(StockItemResource::getUrl('edit', ['record' => $item]));
                }),
            Actions\DeleteAction::make(),
        ];
    }
}
