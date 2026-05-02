<?php

namespace App\Filament\Resources\Posts\Schemas;

use App\Filament\Support\ResourceFields;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components(ResourceFields::form('Post'));
    }
}
