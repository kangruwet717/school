<?php

namespace App\Filament\Resources\AlumniSubmissions\Tables;

use App\Filament\Support\ResourceFields;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class AlumniSubmissionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns(ResourceFields::table('AlumniSubmission'))
            ->filters(ResourceFields::filters('AlumniSubmission'))
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
