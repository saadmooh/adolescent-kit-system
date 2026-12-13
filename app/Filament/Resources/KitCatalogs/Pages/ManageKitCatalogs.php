<?php

namespace App\Filament\Resources\KitCatalogs\Pages;

use App\Filament\Resources\KitCatalogs\KitCatalogResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageKitCatalogs extends ManageRecords
{
    protected static string $resource = KitCatalogResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
