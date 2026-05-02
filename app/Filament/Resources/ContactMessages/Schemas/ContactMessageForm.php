<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use App\Filament\Support\ResourceFields;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components(ResourceFields::form('ContactMessage'));
    }
}
