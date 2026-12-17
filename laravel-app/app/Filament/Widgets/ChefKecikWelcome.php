<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class ChefKecikWelcome extends Widget
{
    protected string $view = 'chef-kecik-welcome';

    protected static ?int $sort = 0;

    protected int | string | array $columnSpan = 'full';
}
