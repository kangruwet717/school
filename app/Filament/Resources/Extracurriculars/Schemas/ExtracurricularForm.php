<?php

namespace App\Filament\Resources\Extracurriculars\Schemas;

use App\Filament\Support\ResourceFields;
use Filament\Schemas\Schema;

class ExtracurricularForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components(ResourceFields::form('Extracurricular'));
    }
}
