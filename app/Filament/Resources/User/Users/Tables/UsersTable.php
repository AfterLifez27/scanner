<?php

namespace App\Filament\Resources\User\Users\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Імʼя')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('token')
                    ->label('Токен')
                    ->copyable()
                    ->copyMessage('Токен скопійовано')
                    ->copyMessageDuration(1500)
                    ->wrap()
                    ->placeholder('—'),
                TextColumn::make('created_at')
                    ->label('Створено')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Оновлено')
                    ->dateTime()
                    ->sortable()
                    ->since()
                    ->toggleable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('regenerate_token')
                    ->label('Перегенерувати токен')
                    ->icon('heroicon-o-arrow-path')
                    ->requiresConfirmation()
                    ->action(function ($record): void {
                        $record->tokens()->delete();
                        $token = $record->createToken('api')->plainTextToken;
                        $record->forceFill(['token' => $token])->save();

                        Notification::make()
                            ->success()
                            ->title('Токен оновлено')
                            ->body('Новий токен збережено у полі token.')
                            ->send();
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
