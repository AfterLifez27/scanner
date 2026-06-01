<?php

namespace App\Filament\Resources\Admin\Admins;

use App\Filament\Resources\Admin\Admins\Pages\CreateAdmin;
use App\Filament\Resources\Admin\Admins\Pages\EditAdmin;
use App\Filament\Resources\Admin\Admins\Pages\ListAdmins;
use App\Filament\Resources\Admin\Admins\Schemas\AdminForm;
use App\Filament\Resources\Admin\Admins\Tables\AdminsTable;
use App\Models\Admin\Admin;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AdminResource extends Resource
{
    protected static ?string $model = Admin::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::ShieldCheck;

    protected static ?string $modelLabel = 'адміністратора';
    protected static ?string $pluralModelLabel = 'Адміністратори';
    protected static ?string $navigationLabel = 'Адміністратори';
    protected static bool $hasTitleCaseModelLabel = false;

    protected static string | UnitEnum | null $navigationGroup = "Користувачі";

    public static function form(Schema $schema): Schema
    {
        return AdminForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AdminsTable::configure($table);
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
            'index' => ListAdmins::route('/'),
            'create' => CreateAdmin::route('/create'),
            'edit' => EditAdmin::route('/{record}/edit'),
        ];
    }
}
