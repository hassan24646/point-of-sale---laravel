<?php

namespace App\Filament\Resources\Saleitems\Pages;

use App\Filament\Resources\Saleitems\SaleitemResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSaleitem extends ViewRecord
{
    protected static string $resource = SaleitemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
