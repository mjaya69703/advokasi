<?php

namespace App\Filament\Resources\Aduans;

use App\Filament\Resources\Aduans\Pages\CreateAduan;
use App\Filament\Resources\Aduans\Pages\EditAduan;
use App\Filament\Resources\Aduans\Pages\ListAduans;
use App\Filament\Resources\Aduans\Pages\ViewAduan;
use App\Filament\Resources\Aduans\Schemas\AduanForm;
use App\Filament\Resources\Aduans\Tables\AduansTable;
use App\Models\Aduan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AduanResource extends Resource
{
    protected static ?string $model = Aduan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::DocumentText;

    protected static ?string $navigationLabel = 'Aduan';

    protected static ?string $recordTitleAttribute = 'code';

    public static function form(Schema $schema): Schema
    {
        return AduanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AduansTable::configure($table);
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
            'index' => ListAduans::route('/'),
            'create' => CreateAduan::route('/create'),
            'view' => ViewAduan::route('/{record}'),
            'edit' => EditAduan::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
