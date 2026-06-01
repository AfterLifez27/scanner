<?php

namespace App\Filament\Resources\User\Users\Pages;

use App\Filament\Resources\User\Users\UserResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('regenerate_token')
                ->label('Перегенерувати токен')
                ->icon('heroicon-o-arrow-path')
                ->color('warning')
                ->requiresConfirmation()
                ->action(function (): void {
                    $user = $this->record;
                    $user->tokens()->delete();

                    $token = $user->createToken('api')->plainTextToken;
                    $user->forceFill(['token' => $token])->save();

                    Notification::make()
                        ->success()
                        ->title('Токен перегенеровано')
                        ->body('Новий токен збережено у полі token.')
                        ->send();
                }),
            DeleteAction::make(),
        ];
    }
}
