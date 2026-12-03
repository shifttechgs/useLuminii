<?php

namespace App\Filament\Resources\StockItemResource\RelationManagers;

use App\Models\StockMovement;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

/** Read-only history of every change to this item's stock level. */
class MovementsRelationManager extends RelationManager
{
    protected static string $relationship = 'movements';
    protected static ?string $title = 'Stock history';

    public function isReadOnly(): bool
    {
        return true;
    }

    public function table(Table $table): Table
    {
        $qty = fn ($v) => rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.');

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')->label('When')->dateTime('d M Y, H:i')->color('gray')
                    ->size(Tables\Columns\TextColumn\TextColumnSize::ExtraSmall),
                Tables\Columns\TextColumn::make('type')->badge()
                    ->formatStateUsing(fn ($state) => StockMovement::TYPES[$state] ?? $state)
                    ->color(fn ($state) => match ($state) {
                        'received', 'job_return' => 'success',
                        'job', 'used'            => 'warning',
                        default                  => 'gray',
                    }),
                Tables\Columns\TextColumn::make('quantity')->label('Change')
                    ->formatStateUsing(fn ($state) => ((float) $state > 0 ? '+' : '') . $qty($state))
                    ->color(fn ($state) => (float) $state < 0 ? 'danger' : 'success'),
                Tables\Columns\TextColumn::make('balance_after')->label('On hand after')->formatStateUsing($qty),
                Tables\Columns\TextColumn::make('job_id')->label('Job')->fontFamily('mono')->placeholder('—')
                    ->url(fn (StockMovement $record) => $record->job_id ? \App\Filament\Resources\JobResource::getUrl('view', ['record' => $record->job_id]) : null),
                Tables\Columns\TextColumn::make('note')->placeholder('—')->limit(50)->color('gray'),
                Tables\Columns\TextColumn::make('user.name')->label('By')->placeholder('System')->color('gray'),
            ])
            ->defaultSort('id', 'desc')
            ->striped();
    }
}
