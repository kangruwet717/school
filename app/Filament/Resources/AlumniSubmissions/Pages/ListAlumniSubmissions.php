<?php

namespace App\Filament\Resources\AlumniSubmissions\Pages;

use App\Filament\Resources\AlumniSubmissions\AlumniSubmissionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAlumniSubmissions extends ListRecords
{
    protected static string $resource = AlumniSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
