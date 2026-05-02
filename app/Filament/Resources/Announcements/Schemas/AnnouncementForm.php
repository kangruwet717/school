<?php

namespace App\Filament\Resources\Announcements\Schemas;

use App\Filament\Support\ResourceFields;
use Filament\Schemas\Schema;

class AnnouncementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components(ResourceFields::form('Announcement'));
    }
}
