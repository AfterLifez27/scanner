<?php

namespace App\Filament\Resources\Admin\Admins\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;

class AdminForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Основна інформація')
                    ->description('Заповніть персональні дані адміністратора')
                    ->schema([
                        Grid::make(2)->schema([
                            TextInput::make('name')
                                ->label('Ім‘я')
                                ->required()
                                ->maxLength(255),

                            TextInput::make('email')
                                ->label('Email адреса')
                                ->email()
                                ->required()
                                ->maxLength(255),
                        ]),

                        Grid::make(2)->schema([
                            DateTimePicker::make('email_verified_at')
                                ->label('Підтверджено'),

                            TextInput::make('password')
                                ->label('Пароль')
                                ->password()
                                ->dehydrateStateUsing(fn ($state) => filled($state) ? $state : null)
                                ->required(fn (?Model $record) => $record === null)
                                ->dehydrated(fn ($state) => filled($state))
                                ->maxLength(255),
                        ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
