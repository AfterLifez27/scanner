<?php

namespace App\Filament\Resources\User\UserLogs;

use App\Filament\Resources\User\UserLogs\Pages\CreateUserLogs;
use App\Filament\Resources\User\UserLogs\Pages\EditUserLogs;
use App\Filament\Resources\User\UserLogs\Pages\ListUserLogs;
use App\Filament\Resources\User\UserLogs\Schemas\UserLogsForm;
use App\Filament\Resources\User\UserLogs\Tables\UserLogsTable;
use App\Models\User\UserLogs;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class UserLogsResource extends Resource
{
    protected static ?string $model = UserLogs::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;
    protected static ?string $navigationLabel = 'Логи користувачів';
    protected static ?string $modelLabel = 'Лог користувача';
    protected static ?string $pluralModelLabel = 'Логи користувачів';

    public static function form(Schema $schema): Schema
    {
        return UserLogsForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UserLogsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUserLogs::route('/'),
            'create' => CreateUserLogs::route('/create'),
            'edit' => EditUserLogs::route('/{record}/edit'),
        ];
    }
}
