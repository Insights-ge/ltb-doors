<?php

namespace App\Filament\Resources\Infills\Pages;

use App\Filament\Resources\Infills\InfillResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Contracts\Support\Htmlable;

class EditInfill extends EditRecord
{
    protected static string $resource = InfillResource::class;

    public function getTitle(): string|Htmlable
    {
        return __('infills.layout.edit_infill');
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
