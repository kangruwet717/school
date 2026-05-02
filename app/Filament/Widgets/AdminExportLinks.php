<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class AdminExportLinks extends Widget
{
    protected string $view = 'filament.widgets.admin-export-links';

    protected int | string | array $columnSpan = 'full';
}
