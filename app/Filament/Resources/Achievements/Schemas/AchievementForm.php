<?php

namespace App\Filament\Resources\Achievements\Schemas;

use App\Filament\Support\ResourceFields;
use Filament\Schemas\Schema;

class AchievementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components(ResourceFields::form('Achievement'));
    }
}
