<?php

namespace App\Filament\Resources\User\UserLogs\Pages;

use App\Filament\Resources\User\UserLogs\UserLogsResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditUserLogs extends EditRecord
{
    protected static string $resource = UserLogsResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
