<?php

namespace App\Filament\Resources\Facilities\Schemas;

use App\Filament\Support\ResourceFields;
use Filament\Schemas\Schema;

class FacilityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components(ResourceFields::form('Facility'));
    }
}
