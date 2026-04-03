<?php

namespace App\Filament\Resources\Barbers\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Filament\Schemas\Components\Utilities\Set;


class BarbersForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Barber')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),

                TextInput::make('slug')
                ->readOnly(),

                
                ToggleButtons::make('isActive')
                    ->label('Status Aktif')
                    ->options([
                        true => 'Aktif',
                        false => 'Tidak Aktif',
                    ])
                    ->default(true)
                    ->required()
                    ->inline(),

                FileUpload::make('photo')
                ->image()
                ->required()
                ->columnSpanFull(),


                

            ]);
    }
}
