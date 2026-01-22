<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MotorResource\Pages;
use App\Models\Motor;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Illuminate\Database\Eloquent\Model;

class MotorResource extends Resource
{
  protected static ?string $model = Motor::class;

  protected static ?string $navigationLabel = 'Data Motor';
  protected static ?string $navigationGroup = 'Manajemen Data';

  // Menonaktifkan tombol "Create"
  public static function canCreate(): bool
  {
    return false;
  }

  // Menonaktifkan tombol "Edit"
  public static function canEdit(Model $record): bool
  {
    return false;
  }

  // Menonaktifkan tombol "Delete"
  public static function canDelete(Model $record): bool
  {
    return false;
  }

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
      Tables\Columns\TextColumn::make('nip')->label('Nomor STNK'),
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
    ];
  }
}
