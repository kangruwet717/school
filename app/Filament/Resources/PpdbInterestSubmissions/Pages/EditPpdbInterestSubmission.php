<?php

namespace App\Filament\Resources\PpdbInterestSubmissions\Pages;

use App\Filament\Resources\PpdbInterestSubmissions\PpdbInterestSubmissionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPpdbInterestSubmission extends EditRecord
{
    protected static string $resource = PpdbInterestSubmissionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
