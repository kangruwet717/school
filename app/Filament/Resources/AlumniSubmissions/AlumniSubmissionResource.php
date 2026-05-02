<?php

namespace App\Filament\Resources\AlumniSubmissions;

use App\Filament\Resources\AlumniSubmissions\Pages\CreateAlumniSubmission;
use App\Filament\Resources\AlumniSubmissions\Pages\EditAlumniSubmission;
use App\Filament\Resources\AlumniSubmissions\Pages\ListAlumniSubmissions;
use App\Filament\Resources\AlumniSubmissions\Schemas\AlumniSubmissionForm;
use App\Filament\Resources\AlumniSubmissions\Tables\AlumniSubmissionsTable;
use App\Models\AlumniSubmission;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class AlumniSubmissionResource extends Resource
{
    protected static ?string $model = AlumniSubmission::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return AlumniSubmissionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AlumniSubmissionsTable::configure($table);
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
            'index' => ListAlumniSubmissions::route('/'),
            'create' => CreateAlumniSubmission::route('/create'),
            'edit' => EditAlumniSubmission::route('/{record}/edit'),
        ];
    }
}
