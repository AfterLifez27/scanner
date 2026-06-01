<?php

namespace App\Filament\Resources\User\Users\Pages;

use App\Filament\Resources\User\Users\UserResource;
use Illuminate\Database\Eloquent\Model;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        unset($data['token'], $data['token_preview']);

        /** @var Model $record */
        $record = static::getModel()::create($data);

        $token = $record->createToken('api')->plainTextToken;
        $record->forceFill(['token' => $token])->save();

        return $record;
    }
}
