<?php

namespace App\Filament\Resources\Transactions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use App\Models\services;

class TransactionsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('barbers_id')
                    ->label('Barber')
                    ->relationship('barbers', 'name')
                    ->required(),

                Select::make('services_id')
                    ->label('Service')
                    ->relationship('services', 'name')
                    ->required()
                    ->reactive()
                    ->afterStateUpdatedJs(function($state, callable $set) {
                        $service = services::find($state);
                        $set('totalPrice', $service->price);
                    }),

                    TextInput::make('totalPrice')
                    ->label('Harga')
                    ->prefix('IDR')
                    ->numeric()
                    ->readOnly(),

                    TextInput::make('customer_name')
                    ->label('Nama Customer')
                    ->required(),

                    DatePicker::make('bookingDate')
                    ->label('Tanggal Booking')
                    ->required(),

                    Select::make('bookingTime')
                    ->label('Jam Booking')
                    ->options([
                        '09:00:00' => '09:00',
                        '10:00:00' => '10:00',
                        '11:00:00' => '11:00',
                        '12:00:00' => '12:00',
                        '13:00:00' => '13:00',
                        '14:00:00' => '14:00',
                        '15:00:00' => '15:00',
                        '16:00:00' => '16:00',
                        '17:00:00' => '17:00',
                        '18:00:00' => '18:00',
                        '19:00:00' => '19:00',
                        '20:00:00' => '20:00',
                    ])
                    ->required()
                    ->native(false),         

                    Select::make('status')
                    ->label('Status')
                    ->options([
                        'Pending' => 'Pending',
                        'In Progress' => 'In Progress',
                        'Done' => 'Done',
                        'Canceled' => 'Canceled',
                    ])
                    ->required()
                    ->default('Pending'),
            ]);
    }
}
