<?php

namespace App\Filament\Resources\Tendiks\Pages;

use App\Filament\Resources\Tendiks\TendikResource;
use App\Filament\Resources\Tendiks\Widgets\TendikJenisChart;
use App\Filament\Resources\Tendiks\Widgets\TendikKabupatenChart;
use App\Filament\Resources\Tendiks\Widgets\TendikPerTahunChart;
use App\Filament\Resources\Tendiks\Widgets\TendikStatusChart;
use App\Imports\TendikImport;
use App\Models\Tendik;
use App\Support\ImportTemplate;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ListTendiks extends ListRecords
{
    protected static string $resource = TendikResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            TendikPerTahunChart::class,
            TendikJenisChart::class,
            TendikStatusChart::class,
            TendikKabupatenChart::class,
        ];
    }

    public function getHeaderWidgetsColumns(): int
    {
        return 2;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('template')
                ->label('Download Format')
                ->icon('heroicon-o-document-arrow-down')
                ->color('gray')
                ->action(fn () => ImportTemplate::for('tendik')),

            Action::make('import')
                ->label('Import Data')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('gray')
                ->schema([
                    Select::make('tahun')
                        ->label('Tahun Data')
                        ->options(fn () => Tendik::tahunOptions())
                        ->default(now()->year)
                        ->searchable()
                        ->required()
                        ->helperText('Seluruh baris pada file akan disimpan sebagai data tahun ini.'),

                    FileUpload::make('file')
                        ->label('File Excel / CSV')
                        ->acceptedFileTypes([
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-excel',
                            'text/csv',
                            'text/plain',
                        ])
                        ->disk('local')
                        ->directory('imports')
                        ->required()
                        ->maxSize(51200)
                        ->helperText('Baris pertama harus berisi nama kolom (ptk_id, nuptk, nip, nama, ...).'),

                    Toggle::make('timpa')
                        ->label('Hapus dulu seluruh data tahun ini sebelum import')
                        ->helperText('Aktifkan bila ingin mengganti total data tahun tersebut. Jika dimatikan, baris dengan ptk_id yang sama hanya diperbarui.')
                        ->default(false),
                ])
                ->modalHeading('Import Data Tendik')
                ->modalDescription('Pilih tahun data terlebih dahulu, lalu unggah file.')
                ->modalSubmitActionLabel('Import Data')
                ->action(function (array $data): void {
                    // WAJIB: file Excel besar butuh waktu & memory lebih
                    set_time_limit(600);          // 10 menit
                    ini_set('memory_limit', '1G');

                    try {
                        $tahun = (int) $data['tahun'];
                        $path = Storage::disk('local')->path($data['file']);

                        if (! file_exists($path)) {
                            Notification::make()
                                ->title('File tidak ditemukan')
                                ->danger()
                                ->send();

                            return;
                        }

                        // Kalau mode timpa: hapus dulu data tahun tersebut
                        if (! empty($data['timpa'])) {
                            Tendik::where('tahun', $tahun)->delete();
                        }

                        // Baca & simpan — TANPA DB::transaction membungkus
                        // Karena TendikImport sudah pakai upsert (batch insert)
                        $import = new TendikImport($tahun);
                        Excel::import($import, $path);

                        Storage::disk('local')->delete($data['file']);

                        Notification::make()
                            ->title("Import tahun {$tahun} berhasil")
                            ->body("{$import->dibuat} data baru, {$import->diperbarui} diperbarui, {$import->dilewati} baris dilewati (nama kosong).")
                            ->success()
                            ->send();
                    } catch (\Throwable $e) {
                        Notification::make()
                            ->title('Import gagal')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),

            CreateAction::make(),
        ];
    }
}