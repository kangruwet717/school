<?php

namespace App\Filament\Resources\PpdbInterestSubmissions;

use App\Filament\Resources\PpdbInterestSubmissions\Pages\CreatePpdbInterestSubmission;
use App\Filament\Resources\PpdbInterestSubmissions\Pages\EditPpdbInterestSubmission;
use App\Filament\Resources\PpdbInterestSubmissions\Pages\ListPpdbInterestSubmissions;
use App\Filament\Resources\PpdbInterestSubmissions\Schemas\PpdbInterestSubmissionForm;
use App\Filament\Resources\PpdbInterestSubmissions\Tables\PpdbInterestSubmissionsTable;
use App\Models\PpdbInterestSubmission;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PpdbInterestSubmissionResource extends Resource
{
    protected static ?string $model = PpdbInterestSubmission::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PpdbInterestSubmissionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PpdbInterestSubmissionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPpdbInterestSubmissions::route('/'),
            'create' => CreatePpdbInterestSubmission::route('/create'),
            'edit' => EditPpdbInterestSubmission::route('/{record}/edit'),
        ];
    }
}
