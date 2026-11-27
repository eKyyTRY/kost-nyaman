<?php

namespace App\Filament\Resources\Penghunis;

use App\Filament\Resources\Penghunis\Pages\CreatePenghuni;
use App\Filament\Resources\Penghunis\Pages\EditPenghuni;
use App\Filament\Resources\Penghunis\Pages\ListPenghunis;
use App\Filament\Resources\Penghunis\Schemas\PenghuniForm;
use App\Filament\Resources\Penghunis\Tables\PenghunisTable;
use App\Models\Penghuni;
use App\Support\Access;
use BackedEnum;
use UnitEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PenghuniResource extends Resource
{
    protected static ?string $model = Penghuni::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?string $recordTitleAttribute = 'nama';

    protected static ?string $modelLabel = 'Penghuni';

    protected static ?string $pluralModelLabel = 'Penghuni';
    protected static ?string $navigationLabel = 'Penghuni';
    protected static UnitEnum|string|null $navigationGroup = 'Operasional';
    protected static ?int $navigationSort = 3;

    public static function canViewAny(): bool
    {
        return auth()->user()?->isOwner() ?? false;
    }

    public static function getEloquentQuery(): Builder
    {
        $propertyIds = Access::propertyIds();

        return parent::getEloquentQuery()
            ->where(fn (Builder $query) => $query
                ->whereDoesntHave('contracts')
                ->orWhereHas('contracts', fn (Builder $query) => $query->whereIn('property_id', $propertyIds)));
    }

    public static function form(Schema $schema): Schema
    {
        return PenghuniForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PenghunisTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPenghunis::route('/'),
            'create' => CreatePenghuni::route('/create'),
            'edit' => EditPenghuni::route('/{record}/edit'),
        ];
    }
}
