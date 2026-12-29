<?php

namespace App\Filament\Resources\Tendiks;

use App\Filament\Resources\Tendiks\Pages\CreateTendik;
use App\Filament\Resources\Tendiks\Pages\EditTendik;
use App\Filament\Resources\Tendiks\Pages\ListTendiks;
use App\Filament\Resources\Tendiks\Schemas\TendikForm;
use App\Filament\Resources\Tendiks\Tables\TendiksTable;
use App\Filament\Resources\Tendiks\Widgets\TendikJenisChart;
use App\Filament\Resources\Tendiks\Widgets\TendikKabupatenChart;
use App\Filament\Resources\Tendiks\Widgets\TendikPerTahunChart;
use App\Filament\Resources\Tendiks\Widgets\TendikStatusChart;
use App\Models\Tendik;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class TendikResource extends Resource
{
    protected static ?string $model = Tendik::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAcademicCap;

    protected static string|\UnitEnum|null $navigationGroup = 'MENU UTAMA';

    protected static ?string $navigationLabel = 'Data Tendik';

    protected static ?string $modelLabel = 'Tendik';

    protected static ?string $pluralModelLabel = 'Data Tendik';

    protected static ?int $navigationSort = 7;

    protected static ?string $recordTitleAttribute = 'nama';

    public static function form(Schema $schema): Schema
    {
        return TendikForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TendiksTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getWidgets(): array
    {
        return [
            TendikPerTahunChart::class,
            TendikJenisChart::class,
            TendikStatusChart::class,
            TendikKabupatenChart::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTendiks::route('/'),
            'create' => CreateTendik::route('/create'),
            'edit' => EditTendik::route('/{record}/edit'),
        ];
    }
}