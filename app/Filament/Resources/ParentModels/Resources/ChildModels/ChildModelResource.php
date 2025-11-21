<?php

namespace App\Filament\Resources\ParentModels\Resources\ChildModels;

use App\Filament\Resources\ParentModels\ParentModelResource;
use App\Filament\Resources\ParentModels\Resources\ChildModels\Pages\CreateChildModel;
use App\Filament\Resources\ParentModels\Resources\ChildModels\Pages\EditChildModel;
use App\Filament\Resources\ParentModels\Resources\ChildModels\Schemas\ChildModelForm;
use App\Filament\Resources\ParentModels\Resources\ChildModels\Tables\ChildModelsTable;
use App\Models\ChildModel;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ChildModelResource extends Resource
{
    protected static ?string $model = ChildModel::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $parentResource = ParentModelResource::class;

    public static function form(Schema $schema): Schema
    {
        return ChildModelForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ChildModelsTable::configure($table);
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
            'create' => CreateChildModel::route('/create'),
            'edit' => EditChildModel::route('/{record}/edit'),
        ];
    }
}
