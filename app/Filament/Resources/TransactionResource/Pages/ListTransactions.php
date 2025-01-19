<?php

// app/Filament/Resources/TransactionResource/Pages/ListTransactions.php

namespace App\Filament\Resources\TransactionResource\Pages;

use App\Filament\Resources\TransactionResource;
use Filament\Pages\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTransactions extends ListRecords
{
    protected static string $resource = TransactionResource::class;

    // You can customize the page further by overriding methods if needed.
}
