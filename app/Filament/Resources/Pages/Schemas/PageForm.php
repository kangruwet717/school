<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Filament\Support\ResourceFields;
use Filament\Schemas\Schema;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components(ResourceFields::form('Page'));
    }
}
