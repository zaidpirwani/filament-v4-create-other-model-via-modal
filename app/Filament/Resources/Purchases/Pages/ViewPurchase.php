<?php

namespace App\Filament\Resources\Purchases\Pages;

use App\Filament\Resources\Purchases\PurchaseResource;
use App\Filament\Resources\Quotes\Schemas\QuoteForm;
use App\Models\Quote;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewPurchase extends ViewRecord
{
    protected static string $resource = PurchaseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
            Action::make('add_quote_action')
                ->modal()
                ->model(Quote::class)
                ->schema(QuoteForm::formComponents())
                ->action(function ($data, $record) {
                    $record->quotes()->create($data);
                }),
            CreateAction::make('add_quote_create_action')
                ->modal()
                ->model(Quote::class)
                ->schema(QuoteForm::formComponents())
                ->action(function ($data, $record) {
                    $record->quotes()->create($data);
                })
        ];
    }
}
