<?php

namespace App\Filament\Resources\PpdbInterestSubmissions\Pages;

use App\Filament\Resources\PpdbInterestSubmissions\PpdbInterestSubmissionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPpdbInterestSubmissions extends ListRecords
{
    protected static string $resource = PpdbInterestSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
