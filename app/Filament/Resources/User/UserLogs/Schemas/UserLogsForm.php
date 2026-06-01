<?php

namespace App\Filament\Resources\User\UserLogs\Schemas;

use App\Enums\UserLogStatus;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserLogsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Запис логу')
                    ->description('Вкажіть користувача та статус події.')
                    ->schema([
                        Select::make('user_id')
                            ->label('Користувач')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('status')
                            ->label('Статус')
                            ->options([
                                UserLogStatus::ARRIVED->value => 'Прийшов',
                                UserLogStatus::LEFT->value => 'Пішов',
                            ])
                            ->native(false)
                            ->required(),
                    ])->columnSpanFull(),
            ]);
    }
}
