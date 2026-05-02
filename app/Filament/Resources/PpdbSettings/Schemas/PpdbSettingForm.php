<?php

namespace App\Filament\Resources\PpdbSettings\Schemas;

use App\Filament\Support\ResourceFields;
use Filament\Schemas\Schema;

class PpdbSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components(ResourceFields::form('PpdbSetting'));
    }
}
