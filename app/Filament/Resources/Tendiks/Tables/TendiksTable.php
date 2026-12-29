<?php

namespace App\Filament\Resources\Tendiks\Tables;

use App\Models\Tendik;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TendiksTable
{
    /** Pilihan filter diambil dari data yang ada, karena nilainya mengikuti Dapodik. */
    private static function opsi(string $kolom): \Closure
    {
        return fn () => Tendik::query()
            ->whereNotNull($kolom)
            ->where($kolom, '!=', '')
            ->distinct()
            ->orderBy($kolom)
            ->pluck($kolom, $kolom)
            ->all();
    }

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tahun')->label('Tahun')->sortable(),
                TextColumn::make('nama')->searchable()->sortable()->wrap(),
                TextColumn::make('nip')->label('NIP')->searchable()->toggleable(),
                TextColumn::make('nuptk')->label('NUPTK')->searchable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('jenis_ptk')->label('Jenis PTK')->badge()->sortable()->toggleable(),
                TextColumn::make('jabatan_ptk')->label('Jabatan')->wrap()->toggleable(),
                TextColumn::make('nama_sekolah')->label('Sekolah')->searchable()->sortable()->wrap(),
                TextColumn::make('jenjang')->sortable()->toggleable(),
                TextColumn::make('nama_kab')->label('Kabupaten / Kota')->searchable()->sortable()->toggleable(),
                TextColumn::make('status_kepegawaian')->label('Status Kepegawaian')->badge()->color('info')->sortable()->toggleable(),
                TextColumn::make('masa_kerja_tahun')->label('Masa Kerja')->suffix(' th')->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('tahun')
                    ->label('Tahun')
                    ->options(fn () => Tendik::tahunOptions())
                    ->default(Tendik::query()->max('tahun')),

                SelectFilter::make('nama_kab')->label('Kabupaten / Kota')->options(self::opsi('nama_kab'))->searchable(),
                SelectFilter::make('jenis_ptk')->label('Jenis PTK')->options(self::opsi('jenis_ptk')),
                SelectFilter::make('status_kepegawaian')->label('Status Kepegawaian')->options(self::opsi('status_kepegawaian')),
                SelectFilter::make('jenjang')->label('Jenjang')->options(self::opsi('jenjang')),
            ])
            ->defaultSort('nama')
            ->defaultPaginationPageOption(25)
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}