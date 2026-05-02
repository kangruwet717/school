<?php

namespace App\Filament\Resources\AlumniSubmissions\Schemas;

use App\Filament\Support\ResourceFields;
use Filament\Schemas\Schema;

class AlumniSubmissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components(ResourceFields::form('AlumniSubmission'));
    }
}
