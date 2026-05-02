<?php

namespace App\Filament\Resources\Downloads\Schemas;

use App\Filament\Support\ResourceFields;
use Filament\Schemas\Schema;

class DownloadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components(ResourceFields::form('Download'));
    }
}
