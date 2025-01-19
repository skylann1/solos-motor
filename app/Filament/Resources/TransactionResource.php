<?php

// app/Filament/Resources/TransactionResource.php

// app/Filament/Resources/TransactionResource.php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionResource\Pages;
use App\Models\Costumer;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Tables\Actions\Action;


class TransactionResource extends Resource
{
    protected static ?string $model = Costumer::class;

    protected static ?string $navigationLabel = 'Transaksi';
    protected static ?string $navigationGroup = 'Pemesanan';
    // protected static ?string $navigationIcon = 'heroicon-o-collection';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nip')
                ->required()
                ->label('NIP'),

            Forms\Components\TextInput::make('nama')
                ->required()
                ->label('Nama'),

            Forms\Components\TextInput::make('plat_nomor')
                ->required()
                ->label('Plat Nomor'),

            Forms\Components\Select::make('status_perbaikan')
                ->options([
                    'belum selesai' => 'Belum Selesai',
                    'selesai' => 'Selesai',
                ])
                ->default('belum selesai')
                ->required()
                ->label('Status Perbaikan'),

            // Input untuk estimasi harga final, hanya ditampilkan jika status perbaikan 'selesai'
            Forms\Components\TextInput::make('harga_final')
                ->label('Estimasi Harga Final')
                ->numeric()
                ->nullable()
                ->hidden(fn($get) => $get('status_perbaikan') === 'belum selesai'),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('nip')
                    ->sortable()
                    ->searchable()
                    ->label('NIP'),

                TextColumn::make('nama')
                    ->sortable()
                    ->searchable()
                    ->label('Nama'),

                TextColumn::make('motor.plat_nomor')
                    ->label('Plat Nomor'),

                TextColumn::make('status_perbaikan')
                    ->label('Status Perbaikan'),

                TextColumn::make('harga_final')
                    ->label('Estimasi Harga Final')
                    ->money('IDR')
                    ->sortable(),
                
                TextColumn::make('created_at')
                    ->label('Dibuat pada')
                    ->dateTime(),
            ])
            ->actions([
                // Aksi untuk mengganti status perbaikan
                Action::make('toggleStatus')
                    ->label('Ganti Status')
                    // ->icon('heroicon-o-refresh')
                    ->action(function (Costumer $record) {
                        // Toggle status perbaikan
                        $newStatus = $record->status_perbaikan === 'selesai' ? 'belum selesai' : 'selesai';
                        $record->update(['status_perbaikan' => $newStatus]);

                        // Jika status berubah menjadi selesai, kosongkan harga_final jika belum diisi
                        if ($newStatus === 'selesai' && !$record->harga_final) {
                            $record->update(['harga_final' => null]); // Atur sesuai kebutuhan Anda
                        }
                    })
                    ->requiresConfirmation(),

                // Aksi untuk mengedit harga_final
                Action::make('editHargaFinal')
                    ->label('Edit Harga Final')
                    ->icon('heroicon-o-pencil')
                    ->form([
                        Forms\Components\TextInput::make('harga_final')
                            ->label('Harga Final')
                            ->numeric()
                            ->required(),
                    ])
                    ->action(function (Costumer $record, array $data) {
                        // Update harga_final berdasarkan input form
                        $record->update(['harga_final' => $data['harga_final']]);
                    })
                    ->modalHeading('Edit Harga Final') // Gunakan modalHeading
                    ->modalButton('Simpan')
                    ->requiresConfirmation()
                    ->visible(fn (Costumer $record) => $record->status_perbaikan === 'selesai'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTransactions::route('/'),
        ];
    }
}
