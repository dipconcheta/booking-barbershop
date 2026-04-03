<?php

namespace App\Filament\Resources\Transactions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Filters\Filter;


class TransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('barbers.name')->label('Barber') ->searchable(),
                TextColumn::make('services.name')->label('Service'),
                TextColumn::make('customer_name')->label('Nama Customer') ->searchable(),
                TextColumn::make('bookingDate')->label('Tanggal Booking')->date() ->sortable(),
                TextColumn::make('bookingTime')->label('Jam Booking')->time('H:i'),
                TextColumn::make('status')->label('Status') ->badge() ->color(fn ($state) => match ($state) {
                    'Pending' => 'warning',
                    'In Progress' => 'primary',
                    'Done' => 'success',
                    'Canceled' => 'danger',
                }),
            ])
            ->filters([
                SelectFilter::make('barbers_id')
                    ->label('Barber')
                    ->relationship('barbers', 'name'),

                Filter::make('bookingDate')
                ->form([
                DatePicker::make('tanggal'),
           ])
               ->query(function (Builder $query, array $data): Builder {
               return $query
                ->when(
                    $data['tanggal'],
                    fn (Builder $query, $date): Builder => $query->whereDate('bookingDate', $date),
                );
        })
            ])
            ->recordActions([
                EditAction::make(),
                
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
