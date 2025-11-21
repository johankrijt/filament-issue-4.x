<?php

namespace App\Filament\Resources\ParentModels\Resources\ChildModels\Schemas;

use Filament\Schemas\Schema;

class ChildModelForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
            ]);
    }
}
