<?php

namespace App\Filament\Resources\ParentModels\Resources\ChildModels\Pages;

use App\Filament\Resources\ParentModels\Resources\ChildModels\ChildModelResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditChildModel extends EditRecord
{
    protected static string $resource = ChildModelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
