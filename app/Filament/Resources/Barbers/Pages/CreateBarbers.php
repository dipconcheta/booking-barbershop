<?php

namespace App\Filament\Resources\Barbers\Pages;

use App\Filament\Resources\Barbers\BarbersResource;
use Filament\Resources\Pages\CreateRecord;


class CreateBarbers extends CreateRecord
{
    protected static string $resource = BarbersResource::class;

    function getTitle(): string
    {
        return 'Tambahkan Barber';
    }
}
