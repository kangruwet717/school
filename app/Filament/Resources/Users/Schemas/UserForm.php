<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Filament\Support\ResourceFields;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components(ResourceFields::form('User'));
    }
}
