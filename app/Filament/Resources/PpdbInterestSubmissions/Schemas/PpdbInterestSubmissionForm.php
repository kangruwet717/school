<?php

namespace App\Filament\Resources\PpdbInterestSubmissions\Schemas;

use App\Filament\Support\ResourceFields;
use Filament\Schemas\Schema;

class PpdbInterestSubmissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components(ResourceFields::form('PpdbInterestSubmission'));
    }
}
