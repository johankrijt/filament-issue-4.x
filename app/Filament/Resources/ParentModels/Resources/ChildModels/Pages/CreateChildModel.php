<?php

namespace App\Filament\Resources\ParentModels\Resources\ChildModels\Pages;

use App\Filament\Resources\ParentModels\Resources\ChildModels\ChildModelResource;
use Filament\Resources\Pages\CreateRecord;

class CreateChildModel extends CreateRecord
{
    protected static string $resource = ChildModelResource::class;
}
