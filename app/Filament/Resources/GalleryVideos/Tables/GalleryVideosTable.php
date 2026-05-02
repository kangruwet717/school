<?php

namespace App\Filament\Resources\GalleryVideos\Tables;

use App\Filament\Support\ResourceFields;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class GalleryVideosTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns(ResourceFields::table('GalleryVideo'))
            ->filters(ResourceFields::filters('GalleryVideo'))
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
