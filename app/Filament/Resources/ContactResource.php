<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactResource\Pages;
use App\Models\Contact;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Actions\Action;

class ContactResource extends Resource
{
  protected static ?string $model = Contact::class;

  protected static ?string $navigationLabel = 'Pesan Masuk';
  protected static ?string $navigationGroup = 'Manajemen Kontak';
  protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';

  public static function canCreate(): bool
  {
    return false;
  }

  public static function canEdit($record): bool
  {
    return false;
  }

  public static function canDelete($record): bool
  {
    return false;
  }

  public static function form(Forms\Form $form): Forms\Form
  {
    return $form->schema([]);
  }

  public static function table(Tables\Table $table): Tables\Table
  {
    return $table
      ->columns([
        TextColumn::make('first_name')->label('Nama Depan')->sortable()->searchable(),
        TextColumn::make('last_name')->label('Nama Belakang')->sortable()->searchable(),
        TextColumn::make('no_telepon')->label('Telepon')->sortable(),
        TextColumn::make('email')->label('Email')->sortable(),
        TextColumn::make('message')->label('Pesan')->limit(50)->wrap(),
        TextColumn::make('created_at')->label('Dikirim Pada')->dateTime(),
      ])
      ->actions([
        Action::make('balasWhatsapp')
          ->label('Balas via WhatsApp')
          ->icon('heroicon-o-chat-bubble-left-right')
          ->color('success')
          ->url(fn ($record) => static::generateWaUrl($record))
          ->openUrlInNewTab(),
      ])
      ->defaultSort('created_at', 'desc');
  }

  public static function getPages(): array
  {
    return [
      'index' => Pages\ListContacts::route('/'),
    ];
  }

  protected static function generateWaUrl($record): string
  {
    $nama = $record->first_name;
    $pesan = $record->message;
    $no_wa = preg_replace('/[^0-9]/', '', $record->no_telepon);

    if (str_starts_with($no_wa, '0')) {
      $no_wa = '62' . substr($no_wa, 1);
    }

    $text = "Halo *$nama*, berdasarkan pesan yang Anda kirim:\n\"$pesan\"\nKami menanggapi hal tersebut dengan, ";
    $text = urlencode($text);

    return "https://wa.me/{$no_wa}?text={$text}";
  }
}
