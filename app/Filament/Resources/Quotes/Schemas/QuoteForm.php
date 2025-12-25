<?php

namespace App\Filament\Resources\Quotes\Schemas;

use App\Filament\Resources\Purchases\Pages\ViewPurchase;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class QuoteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components(self::formComponents());
    }

    public static function formComponents(): array
    {
        return [
            TextInput::make('name')
                ->required(),
//            Select::make('purchase_id') //gives error, no purchase relation on purchase model
//                ->relationship('purchase', 'name')
//                ->hiddenOn(ViewPurchase::class)
//                ->required(),
            Select::make('vendor_id')
                ->label('Vendor') // filament automatically picks up quotes as label - another bug?
                ->relationship('quotes.vendor', 'name')
                ->required(),
        ];
    }
}
