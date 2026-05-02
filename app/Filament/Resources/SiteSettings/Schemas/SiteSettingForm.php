<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use App\Filament\Support\ResourceFields;
use Filament\Schemas\Schema;

class SiteSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components(ResourceFields::form('SiteSetting'));
    }
}
