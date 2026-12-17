<?php

namespace App\Filament\Resources\Recipes\Widgets;

use App\Models\Recipe;
use Filament\Widgets\Widget;

class RecipePageOverview extends Widget
{
    protected string $view = 'chef-kecik-recipe-manager';

    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        return [
            'totalRecipes' => Recipe::count(),

            'publishedRecipes' => Recipe::where(
                'is_published',
                true
            )->count(),

            'draftRecipes' => Recipe::where(
                'is_published',
                false
            )->count(),

            'totalCategories' => Recipe::whereNotNull('category')
                ->distinct()
                ->count('category'),
        ];
    }
}
