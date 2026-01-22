<?php

namespace App\Filament\Resources\TransactionResource\Pages;

use App\Models\Transaksi as Transaction; 
use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Notifications\Notification;
use App\Filament\Resources\TransactionResource;

class ListTransactions extends ListRecords
{
  protected static string $resource = TransactionResource::class;

  protected function getHeaderActions(): array
  {
    return [];
  }

  protected function getTableRecordActions(): array
  {
    return [
      Action::make('accPengajuan')
        ->label('ACC Pengajuan')
        ->color('success')
        ->icon('heroicon-o-check-circle')
        ->requiresConfirmation()
        ->visible(fn(Transaction $record) => $record->status_acc === 'menunggu')
        ->action(function (Transaction $record) {
          $record->update(['status_acc' => 'diterima']);

          Notification::make()
            ->title('ACC berhasil!')
            ->success()
            ->send();
        })
        ->url(fn(Transaction $record) => $this->buildWhatsAppUrl($record))
        ->openUrlInNewTab(),
    ];
  }

  protected function buildWhatsAppUrl(Transaction $record): string
  {
    $phone = preg_replace('/[^0-9]/', '', $record->no_hp); // sanitize nomor HP
    $message = rawurlencode("Halo {$record->nama}, pengajuan Anda telah *disetujui*. Silakan lanjut ke tahap selanjutnya. Terima kasih!");
    return "https://wa.me/{$phone}?text={$message}";
  }
}
