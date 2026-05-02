<?php

namespace App\Filament\Resources\GalleryAlbums\Schemas;

use App\Filament\Support\ResourceFields;
use Filament\Schemas\Schema;

class GalleryAlbumForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components(ResourceFields::form('GalleryAlbum'));
    }
}
