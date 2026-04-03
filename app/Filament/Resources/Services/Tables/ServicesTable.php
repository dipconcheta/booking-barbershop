<?php

namespace App\Filament\Resources\Services\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                    TextColumn::make('name')
                        ->searchable()
                        ->label('Nama Service'),
    
    
                    TextColumn::make('keypoints')
                        ->label('Detail')
                        ->badge()
                        ->color('info')
                        ->listWithLineBreaks()
                        ->formatStateUsing(fn ($state) => implode(', ', $state)),
    
                    TextColumn::make('price')
                        ->money('IDR')
                        ->label('Harga'),
            ])
            ->filters([
                
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),   
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
