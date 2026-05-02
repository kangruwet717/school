<?php

namespace App\Filament\Resources\SiteSettings\Tables;

use App\Filament\Support\ResourceFields;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class SiteSettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns(ResourceFields::table('SiteSetting'))
            ->filters(ResourceFields::filters('SiteSetting'))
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
