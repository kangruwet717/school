<?php

namespace App\Filament\Resources\GalleryPhotos\Schemas;

use App\Filament\Support\ResourceFields;
use Filament\Schemas\Schema;

class GalleryPhotoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components(ResourceFields::form('GalleryPhoto'));
    }
}
