<?php

namespace App\Filament\Resources\User\Users\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Користувач')
                    ->description('Основні дані користувача та API токен.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Імʼя')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('token')
                            ->label('Поточний токен')
                            ->formatStateUsing(fn (?string $state): string => filled($state)
                                ? Str::limit($state, 36, '...')
                                : 'Токен буде згенеровано автоматично')
                            ->disabled()
                            ->dehydrated(false),
                    ])->columnSpanFull(),
            ]);
    }
}
