<?php

namespace App\Filament\Resources\GalleryVideos\Schemas;

use App\Filament\Support\ResourceFields;
use Filament\Schemas\Schema;

class GalleryVideoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components(ResourceFields::form('GalleryVideo'));
    }
}
