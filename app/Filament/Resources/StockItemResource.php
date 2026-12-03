<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StockItemResource\Pages;
use App\Filament\Resources\StockItemResource\RelationManagers\MovementsRelationManager;
use App\Models\BusinessSetup;
use App\Models\StockItem;
use App\Services\StockService;
use App\Support\Plan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

/**
 * Stock management: parts and materials (Business plan only).
 */
class StockItemResource extends Resource
{
    protected static ?string $model = StockItem::class;
    protected static ?string $navigationIcon  = 'heroicon-o-archive-box';
    protected static ?string $navigationGroup = 'Operations';
    protected static ?string $navigationLabel = 'Stock';
    protected static ?string $modelLabel      = 'stock item';
    protected static ?int    $navigationSort  = 4;
    protected static ?string $recordTitleAttribute = 'name';

    public const UNITS = [
        'each' => 'Each', 'box' => 'Box', 'pack' => 'Pack', 'roll' => 'Roll',
        'metre' => 'Metre', 'litre' => 'Litre', 'kg' => 'Kilogram', 'set' => 'Set',
    ];

    public static function canAccess(): bool
    {
        return Plan::hasStock() && parent::canAccess();
    }

    public static function getNavigationBadge(): ?string
    {
        $low = StockItem::where('is_active', true)->low()->count();
        return $low ? (string) $low : null;
    }
    public static function getNavigationBadgeColor(): ?string { return 'danger'; }
    public static function getNavigationBadgeTooltip(): ?string { return 'Items at or below their reorder level'; }

    public static function form(Form $form): Form
    {
        $symbol = BusinessSetup::currencySymbol();

        return $form->schema([
            Forms\Components\Section::make('Item')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('name')->required()->maxLength(255)->columnSpanFull(),
                    Forms\Components\TextInput::make('sku')->label('SKU / code')->maxLength(40),
                    Forms\Components\Select::make('unit')->options(self::UNITS)->default('each')->required(),
                    Forms\Components\TextInput::make('supplier')->maxLength(255),
                    Forms\Components\Toggle::make('is_active')->label('Active')->default(true)->inline(false),
                ]),

            Forms\Components\Section::make('Stock level')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('opening_quantity')
                        ->label('Opening quantity')
                        ->numeric()->minValue(0)->default(0)
                        ->helperText('How many you have now. Logged as stock received.')
                        ->dehydrated(false)
                        ->visibleOn('create'),
                    Forms\Components\Placeholder::make('on_hand')
                        ->label('On hand')
                        ->content(fn (?StockItem $record) => $record ? rtrim(rtrim(number_format((float) $record->quantity_on_hand, 2, '.', ''), '0'), '.') . ' ' . $record->unit : '—')
                        ->helperText('Change it with Adjust stock, so every change is logged.')
                        ->visibleOn('edit'),
                    Forms\Components\TextInput::make('reorder_level')
                        ->label('Reorder level')
                        ->numeric()->minValue(0)
                        ->helperText('You get a notification when stock drops to this level. Leave empty for no alert.'),
                ]),

            Forms\Components\Section::make('Pricing')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('unit_cost')->label('Cost per unit')->numeric()->minValue(0)->default(0)->prefix($symbol)->required(),
                    Forms\Components\TextInput::make('sell_price')->label('Sell price per unit')->numeric()->minValue(0)->prefix($symbol)
                        ->helperText('Fills the price when you add this item to a job.'),
                    Forms\Components\Textarea::make('notes')->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        $symbol = BusinessSetup::currencySymbol();
        $qty = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.');

        return $table
            ->modifyQueryUsing(fn ($query) => $query
                ->orderByRaw("CASE WHEN is_active = false THEN 4 WHEN quantity_on_hand <= 0 THEN 1 WHEN reorder_level IS NOT NULL AND quantity_on_hand <= reorder_level THEN 2 ELSE 3 END")
                ->orderBy('name'))
            ->columns([
                Tables\Columns\TextColumn::make('sku')
                    ->label('SKU')
                    ->fontFamily('mono')
                    ->size(Tables\Columns\TextColumn\TextColumnSize::ExtraSmall)
                    ->color('gray')->placeholder('—')->copyable()->searchable(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Item')
                    ->weight(\Filament\Support\Enums\FontWeight::SemiBold)
                    ->description(fn (StockItem $record) => $record->supplier)
                    ->searchable()->sortable(),

                Tables\Columns\TextColumn::make('quantity_on_hand')
                    ->label('On hand')
                    ->formatStateUsing(fn ($state, StockItem $record) => $qty($state) . ' ' . $record->unit)
                    ->description(fn (StockItem $record) => $record->reorder_level !== null ? 'Reorder at ' . $qty($record->reorder_level) : null)
                    ->color(fn (StockItem $record) => $record->isLow() || (float) $record->quantity_on_hand <= 0 ? 'danger' : null)
                    ->sortable(),

                Tables\Columns\TextColumn::make('unit_cost')
                    ->label('Cost')
                    ->formatStateUsing(fn ($state) => $symbol . number_format((float) $state, 2))
                    ->color('gray'),

                Tables\Columns\TextColumn::make('stock_value')
                    ->label('Value')
                    ->getStateUsing(fn (StockItem $record) => $symbol . number_format(max(0, (float) $record->quantity_on_hand) * (float) $record->unit_cost, 2)),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated')
                    ->since()->color('gray')
                    ->size(Tables\Columns\TextColumn\TextColumnSize::ExtraSmall),

                Tables\Columns\TextColumn::make('next_action')
                    ->label('Next Action')
                    ->getStateUsing(fn (StockItem $record) => match (true) {
                        ! $record->is_active                     => '— Inactive',
                        (float) $record->quantity_on_hand <= 0   => '🔴 Out of stock',
                        $record->isLow()                         => '⏰ Reorder now',
                        $record->reorder_level === null          => '✔ Set a reorder level',
                        default                                  => '✅ In stock',
                    })
                    ->badge()
                    ->color(fn ($state) => match (true) {
                        str_contains($state, '🔴') || str_contains($state, '⏰') => 'danger',
                        str_contains($state, '✔')                                => 'primary',
                        str_contains($state, '✅')                                => 'success',
                        default                                                   => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\Filter::make('low')->label('Low or out of stock')
                    ->query(fn ($query) => $query->where(fn ($q) => $q->where('quantity_on_hand', '<=', 0)
                        ->orWhere(fn ($q) => $q->whereNotNull('reorder_level')->whereColumn('quantity_on_hand', '<=', 'reorder_level')))),
                Tables\Filters\TernaryFilter::make('is_active')->label('Active')->default(true),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                self::adjustAction()->iconButton()->tooltip('Adjust stock'),
                Tables\Actions\EditAction::make()->iconButton()->tooltip('Edit'),
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\DeleteAction::make(),
                    Tables\Actions\RestoreAction::make(),
                ])->icon('heroicon-m-ellipsis-vertical')->tooltip('More'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('No stock items yet')
            ->emptyStateDescription('Add the parts and materials you keep, then pick them on a job. They come off stock when the job is completed.')
            ->striped();
    }

    /** Receive stock, write stock off, or set the level after a count. Every change is logged. */
    public static function adjustAction(): Tables\Actions\Action
    {
        return Tables\Actions\Action::make('adjust')
            ->label('Adjust stock')
            ->icon('heroicon-o-arrows-up-down')
            ->color('gray')
            ->modalHeading(fn (StockItem $record) => 'Adjust stock: ' . $record->name)
            ->modalDescription(fn (StockItem $record) => 'On hand now: ' . rtrim(rtrim(number_format((float) $record->quantity_on_hand, 2, '.', ''), '0'), '.') . ' ' . $record->unit)
            ->form([
                Forms\Components\Radio::make('type')
                    ->options([
                        'received'   => 'Received stock (add)',
                        'used'       => 'Used or written off (take off)',
                        'correction' => 'Counted: set the level',
                    ])
                    ->default('received')->required()->live(),
                Forms\Components\TextInput::make('quantity')
                    ->label(fn (Forms\Get $get) => $get('type') === 'correction' ? 'Counted quantity' : 'Quantity')
                    ->numeric()->required()
                    ->minValue(fn (Forms\Get $get) => $get('type') === 'correction' ? 0 : 0.01),
                Forms\Components\TextInput::make('note')->maxLength(255)->placeholder('Supplier invoice, reason, etc.'),
            ])
            ->action(function (StockItem $record, array $data) {
                $movement = StockService::adjust($record, $data['type'], (float) $data['quantity'], $data['note'] ?? null);
                Notification::make()
                    ->title($movement ? 'Stock updated' : 'No change')
                    ->body($movement ? "{$record->name}: " . rtrim(rtrim(number_format((float) $movement->balance_after, 2, '.', ''), '0'), '.') . " {$record->unit} on hand" : null)
                    ->success()->send();
            });
    }

    public static function getRelations(): array
    {
        return [MovementsRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListStockItems::route('/'),
            'create' => Pages\CreateStockItem::route('/create'),
            'edit'   => Pages\EditStockItem::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([\Illuminate\Database\Eloquent\SoftDeletingScope::class]);
    }
}
