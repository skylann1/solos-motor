<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MotorResource\Pages;
use App\Models\Motor;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;

class MotorResource extends Resource
{
    protected static ?string $model = Motor::class;

    // protected static ?string $navigationIcon = 'heroicon-o-collection';
    protected static ?string $navigationLabel = 'Data Motor';
    protected static ?string $navigationGroup = 'Manajemen Data';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('plat_nomor')->required(),
            Forms\Components\TextInput::make('nip')->required(),
            Forms\Components\TextInput::make('tipe_motor')->required(),
            Forms\Components\TextInput::make('merek_motor')->required(),
            Forms\Components\Textarea::make('keluhan')->required(),
            Forms\Components\TextInput::make('tahun_motor')->required()->numeric(),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('plat_nomor')->label('Plat Nomor'),
            Tables\Columns\TextColumn::make('nip'),
            Tables\Columns\TextColumn::make('tipe_motor'),
            Tables\Columns\TextColumn::make('merek_motor'),
            Tables\Columns\TextColumn::make('keluhan'),
            Tables\Columns\TextColumn::make('tahun_motor'),
            Tables\Columns\TextColumn::make('created_at')->label('Dibuat pada')->dateTime(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMotors::route('/'),
            'create' => Pages\CreateMotor::route('/create'),
            'edit' => Pages\EditMotor::route('/{record}/edit'),
        ];
    }
}
