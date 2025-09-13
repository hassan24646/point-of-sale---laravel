<?php

namespace App\Filament\Resources\Saleitems\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SaleitemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('sale_id')
                    ->required()
                    ->numeric(),
                TextInput::make('category')
                    ->default(null),
                TextInput::make('product_id')
                    ->required()
                    ->numeric(),
                TextInput::make('product')
                    ->default(null),
                TextInput::make('quantity')
                    ->required()
                    ->numeric(),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                TextInput::make('total')
                    ->required()
                    ->numeric(),
            ]);
    }
}
