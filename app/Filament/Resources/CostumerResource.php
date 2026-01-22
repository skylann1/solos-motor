<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CostumerResource\Pages;
use App\Models\Costumer;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;

class CostumerResource extends Resource
{
    protected static ?string $model = Costumer::class;

    // protected static ?string $navigationLabel = 'Costumers';
    // protected static ?string $navigationGroup = 'Data';
    // protected static ?string $navigationIcon = 'heroicon-o-collection';

    protected static ?string $navigationLabel = 'Data Costumer';
    protected static ?string $navigationGroup = 'Manajemen Data';

    protected static string $resource = CostumerResource::class;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                TextInput::make('nama')->required(),
                TextInput::make('nip')->required(),
                TextInput::make('alamat')->required(),
                TextInput::make('telepon')->required(),
                TextInput::make('email')->required()->email(),
            ]);
    }


    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('nama')->sortable()->searchable(),
                TextColumn::make('nip')->sortable()->searchable()->label('nomor STNK'),
                TextColumn::make('alamat')->limit(50),
                TextColumn::make('telepon'),
                TextColumn::make('email'),
                TextColumn::make('created_at')->dateTime(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCostumers::route('/'),
            'create' => Pages\CreateCostumer::route('/create'),
            'edit' => Pages\EditCostumer::route('/{record}/edit'),
        ];
    }
}
