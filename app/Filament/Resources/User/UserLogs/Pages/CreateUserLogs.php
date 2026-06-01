<?php

namespace App\Filament\Resources\User\UserLogs\Pages;

use App\Filament\Resources\User\UserLogs\UserLogsResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUserLogs extends CreateRecord
{
    protected static string $resource = UserLogsResource::class;
}
