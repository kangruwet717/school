<?php

namespace App\Filament\Resources\AlumniSubmissions\Pages;

use App\Filament\Resources\AlumniSubmissions\AlumniSubmissionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAlumniSubmission extends EditRecord
{
    protected static string $resource = AlumniSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
