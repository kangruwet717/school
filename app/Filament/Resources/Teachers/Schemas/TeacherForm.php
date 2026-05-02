<?php

namespace App\Filament\Resources\Teachers\Schemas;

use App\Filament\Support\ResourceFields;
use Filament\Schemas\Schema;

class TeacherForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components(ResourceFields::form('Teacher'));
    }
}
