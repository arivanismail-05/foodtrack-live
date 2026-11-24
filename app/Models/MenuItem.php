<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'price', 'is_available'])]
class MenuItem extends Model
{
    protected function casts(): array
    {
        return [
            'is_available' => 'boolean',
        ];
    }
}
