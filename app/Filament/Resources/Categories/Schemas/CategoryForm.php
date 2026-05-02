<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Filament\Support\ResourceFields;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components(ResourceFields::form('Category'));
    }
}
