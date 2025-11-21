<?php

namespace App\Models;

use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Model;

class ChildModel extends Model
{
    public static function booting()
    {
        if (!request()->isJson()) {
            var_dump(Filament::auth()->user());
        }
    }
}
