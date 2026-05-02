<?php

namespace App\Filament\Resources\PpdbSettings\Tables;

use App\Filament\Support\ResourceFields;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class PpdbSettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns(ResourceFields::table('PpdbSetting'))
            ->filters(ResourceFields::filters('PpdbSetting'))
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
