<?php

namespace App\Filament\Resources\AuditLogs;

use App\Filament\Resources\AuditLogs\Pages\ListAuditLogs;
use App\Models\AuditLog;
use App\Models\Property;
use App\Support\Access;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class AuditLogResource extends Resource
{
    protected static ?string $model = AuditLog::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-shield-check';

    protected static ?string $navigationLabel = 'Jejak Audit';

    protected static ?string $modelLabel = 'Jejak Audit';

    protected static ?string $pluralModelLabel = 'Jejak Audit';

    protected static UnitEnum|string|null $navigationGroup = 'Keamanan';

    protected static ?int $navigationSort = 1;

    public static function canViewAny(): bool
    {
        return auth()->user()?->isOwner() || auth()->user()?->isAdmin();
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        $user = auth()->user();
        $query = parent::getEloquentQuery()->with(['property', 'actor']);

        if ($user?->isAdmin()) {
            return $query->whereIn('module', ['user', 'auth']);
        }

        return $query->where(function (Builder $query) use ($user): void {
            $query->whereIn('property_id', Access::propertyIds())
                ->orWhere('actor_id', $user?->id);
        });
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Waktu')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('actor_name')
                    ->label('Aktor')
                    ->placeholder('Sistem')
                    ->searchable(),
                TextColumn::make('module')
                    ->label('Modul')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'contract' => 'Kontrak',
                        'payment' => 'Pembayaran',
                        'user' => 'Akun',
                        'auth' => 'Autentikasi',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'contract' => 'info',
                        'payment' => 'warning',
                        'user' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('action')
                    ->label('Aksi')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'created' => 'Dibuat',
                        'updated' => 'Diubah',
                        'deleted' => 'Dihapus',
                        'login' => 'Login',
                        'logout' => 'Logout',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'created', 'login' => 'success',
                        'updated' => 'warning',
                        'deleted' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('description')
                    ->label('Keterangan')
                    ->limit(55)
                    ->wrap()
                    ->searchable(),
                TextColumn::make('property.nama')
                    ->label('Properti')
                    ->placeholder('—'),
                TextColumn::make('hash_self')
                    ->label('Hash')
                    ->limit(12)
                    ->tooltip(fn (AuditLog $record): string => $record->hash_self),
            ])
            ->filters([
                SelectFilter::make('module')
                    ->label('Modul')
                    ->options([
                        'contract' => 'Kontrak',
                        'payment' => 'Pembayaran',
                        'user' => 'Akun',
                        'auth' => 'Autentikasi',
                    ]),
                SelectFilter::make('action')
                    ->label('Aksi')
                    ->options([
                        'created' => 'Dibuat',
                        'updated' => 'Diubah',
                        'deleted' => 'Dihapus',
                        'login' => 'Login',
                        'logout' => 'Logout',
                    ]),
                SelectFilter::make('property_id')
                    ->label('Properti')
                    ->options(fn (): array => Property::query()
                        ->whereIn('id', Access::propertyIds())
                        ->pluck('nama', 'id')
                        ->all()),
                Filter::make('tanggal')
                    ->label('Rentang tanggal')
                    ->form([
                        DatePicker::make('dari')->label('Dari'),
                        DatePicker::make('sampai')->label('Sampai'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['dari'] ?? null, fn (Builder $query, $date) => $query->whereDate('created_at', '>=', $date))
                        ->when($data['sampai'] ?? null, fn (Builder $query, $date) => $query->whereDate('created_at', '<=', $date))),
            ])
            ->recordActions([
                Action::make('detail')
                    ->label('Detail')
                    ->icon('heroicon-o-eye')
                    ->modalHeading('Detail jejak audit')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->modalContent(fn (AuditLog $record) => view('filament.audit-detail', ['log' => $record])),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAuditLogs::route('/'),
        ];
    }
}
