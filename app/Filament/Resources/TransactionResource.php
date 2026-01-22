<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionResource\Pages;
use App\Models\Costumer;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class TransactionResource extends Resource
{
  protected static ?string $model = Costumer::class;
  protected static ?string $navigationLabel = 'Transaksi';
  protected static ?string $navigationGroup = 'Pemesanan';

  public static function form(Forms\Form $form): Forms\Form
  {
    return $form->schema([
      TextInput::make('nip')->required()->label('NIP')->disabled(),
      TextInput::make('nama')->required()->label('Nama')->disabled(),
      TextInput::make('motor.plat_nomor')->label('Plat Nomor')->disabled(),
      TextInput::make('motor.jenis_motor')->label('Jenis Motor')->disabled(),

      Select::make('transaksiTerakhir.status_perbaikan')
        ->options([
          'belum selesai' => 'Belum Selesai',
          'selesai' => 'Selesai',
        ])
        ->default('belum selesai')
        ->required()
        ->label('Status Perbaikan')
        ->disabled(fn($get, $record) => $record && $record->status_acc !== 'diterima'),

      TextInput::make('transaksiTerakhir.harga_final')
        ->label('Estimasi Harga Final')
        ->numeric()
        ->nullable()
        ->hidden(fn($get) => $get('transaksiTerakhir.status_perbaikan') === 'belum selesai'),
    ]);
  }

  public static function table(Tables\Table $table): Tables\Table
  {
    return $table
      ->columns([
        TextColumn::make('nip')->label('NIP')->searchable()->sortable(),
        TextColumn::make('nama')->label('Nama')->searchable()->sortable(),
        TextColumn::make('motor.plat_nomor')->label('Plat Nomor')->sortable(),
        TextColumn::make('motor.tipe_motor')->label('Jenis Motor'),
        TextColumn::make('transaksiTerakhir.status_perbaikan')->label('Status Perbaikan'),
        TextColumn::make('transaksiTerakhir.harga_final')->label('Total Harga')->money('IDR')->sortable(),
        TextColumn::make('created_at')->label('Dibuat pada')->dateTime(),
        TextColumn::make('status_acc')->label('Status ACC')->badge()->colors([
          'primary' => 'menunggu',
          'success' => 'diterima',
          'danger' => 'ditolak',
        ]),
      ])
      ->actions([
        Action::make('toggleStatus')
          ->label('Ganti Status')
          ->action(function (Costumer $record) {
            $transaksi = $record->transaksiTerakhir;
            if (!$transaksi) return;

            $newStatus = $transaksi->status_perbaikan === 'selesai' ? 'belum selesai' : 'selesai';
            $transaksi->update(['status_perbaikan' => $newStatus]);

            if ($newStatus === 'selesai' && !$transaksi->harga_final) {
              $transaksi->update(['harga_final' => null]);
            }
          })
          ->requiresConfirmation()
          ->visible(fn(Costumer $record) => $record->status_acc === 'diterima'),

        Action::make('editHargaFinal')
          ->label('Edit Harga Final')
          ->icon('heroicon-o-pencil')
          ->form([
            TextInput::make('kerusakan')->label('Kerusakan')->required(),
            TextInput::make('sparepart')->label('Sparepart')->required(),
            TextInput::make('biaya_perbaikan')->label('Biaya Perbaikan')->numeric()->required(),
            TextInput::make('biaya_sparepart')->label('Biaya Sparepart')->numeric()->required(),
            TextInput::make('diskon')->label('Diskon')->numeric()->default(0),
          ])
          ->action(function (Costumer $record, array $data) {
            $transaksi = $record->transaksiTerakhir;
            if (!$transaksi) return;

            $hargaFinal = ($data['biaya_perbaikan'] ?? 0) + ($data['biaya_sparepart'] ?? 0) - ($data['diskon'] ?? 0);
            $transaksi->update([
              'kerusakan' => $data['kerusakan'],
              'sparepart' => $data['sparepart'],
              'biaya_perbaikan' => $data['biaya_perbaikan'],
              'biaya_sparepart' => $data['biaya_sparepart'],
              'harga_final' => $hargaFinal,
              'status_perbaikan' => 'selesai',
            ]);

            $waUrl = 'https://wa.me/' .
              preg_replace('/[^0-9]/', '', $record->telepon) .
              '?text=' . urlencode("Halo {$record->nama}, motor Anda dengan plat {$record->motor?->plat_nomor} sudah *selesai diperbaiki*.

Kerusakan: {$transaksi->kerusakan}
Sparepart: {$transaksi->sparepart}
Biaya Perbaikan: Rp. {$transaksi->biaya_perbaikan}
Biaya Sparepart: Rp. {$transaksi->biaya_sparepart}
Total: Rp. {$hargaFinal}

Silakan datang ke bengkel untuk mengambil motor Anda.");

            redirect()->away($waUrl);
          })
          ->modalHeading('Edit Detail Perbaikan')
          ->modalButton('Simpan')
          ->requiresConfirmation()
          ->visible(fn(Costumer $record) => $record->transaksiTerakhir?->status_perbaikan === 'selesai'),

        Action::make('accPengajuan')
          ->label('ACC Pengajuan')
          ->icon('heroicon-o-check-circle')
          ->visible(fn(Costumer $record) => $record->status_acc === 'menunggu')
          ->requiresConfirmation()
          ->action(function (Costumer $record) {
            $record->update(['status_acc' => 'diterima']);

            $waUrl = 'https://wa.me/' .
              preg_replace('/[^0-9]/', '', $record->telepon) .
              '?text=' . urlencode("Halo {$record->nama}, motor Anda dengan plat nomor {$record->motor?->plat_nomor} ({$record->motor?->jenis_motor}) status booking sudah *diterima*.");

            redirect()->away($waUrl);
          }),
        Action::make('cetakDanKirimWa')
          ->label('Cetak & Kirim WA')
          ->icon('heroicon-o-document-text')
          ->visible(fn(Costumer $record) => $record->transaksiTerakhir?->status_perbaikan === 'selesai')
          ->action(function (Costumer $record) {
            $transaksi = $record->transaksiTerakhir;
            if (!$transaksi) return;

            $pdf = PDF::loadView('pdf.receipt', [
              'costumer' => $record,
              'transaksi' => $transaksi,
            ]);

            $filename = 'receipt_' . $record->nip . '_' . now()->timestamp . '.pdf';
            $pdfPath = storage_path("app/public/{$filename}");

            file_put_contents($pdfPath, $pdf->output());

            $publicUrl = asset("storage/{$filename}");

            $waUrl = 'https://wa.me/' .
              preg_replace('/[^0-9]/', '', $record->telepon) .
              '?text=' . urlencode("Halo {$record->nama}, berikut bukti perbaikan motor Anda (plat: {$record->motor?->plat_nomor}):\n\nDownload PDF:\n{$publicUrl}");

            redirect()->away($waUrl);
          }),

      ]);
  }

  public static function getPages(): array
  {
    return [
      'index' => Pages\ListTransactions::route('/'),
    ];
  }

  // Tambahkan eager loading agar data transaksiTerakhir & motor langsung ikut
  public static function getEloquentQuery(): Builder
  {
    return parent::getEloquentQuery()->with(['motor', 'transaksiTerakhir']);
  }
}
