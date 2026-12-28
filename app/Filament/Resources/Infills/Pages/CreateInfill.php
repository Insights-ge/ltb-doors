<?php

namespace App\Filament\Resources\Infills\Pages;

use App\Filament\Resources\Infills\InfillResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Contracts\Support\Htmlable;

class CreateInfill extends CreateRecord
{
    protected static string $resource = InfillResource::class;

    public function getTitle(): string|Htmlable
    {
        return __('infills.layout.create_infill');
    }
}
