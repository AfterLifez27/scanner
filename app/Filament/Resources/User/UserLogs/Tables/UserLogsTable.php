<?php

namespace App\Filament\Resources\User\UserLogs\Tables;

use App\Enums\UserLogStatus;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UserLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Користувач')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->color(function (UserLogStatus|string|null $state): string {
                        $value = $state instanceof UserLogStatus ? $state->value : $state;

                        return match ($value) {
                        UserLogStatus::ARRIVED->value => 'success',
                        UserLogStatus::LEFT->value => 'warning',
                        default => 'gray',
                        };
                    })
                    ->formatStateUsing(function (UserLogStatus|string|null $state): string {
                        $value = $state instanceof UserLogStatus ? $state->value : $state;

                        return match ($value) {
                        UserLogStatus::ARRIVED->value => 'Прийшов',
                        UserLogStatus::LEFT->value => 'Пішов',
                        default => (string) $value,
                        };
                    }),
                TextColumn::make('created_at')
                    ->label('Створено')
                    ->dateTime()
                    ->sortable()
                    ->since(),
                TextColumn::make('updated_at')
                    ->label('Оновлено')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Статус')
                    ->options([
                        UserLogStatus::ARRIVED->value => 'Прийшов',
                        UserLogStatus::LEFT->value => 'Пішов',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
