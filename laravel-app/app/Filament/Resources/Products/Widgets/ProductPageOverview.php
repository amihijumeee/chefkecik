<?php

namespace App\Filament\Resources\Products\Widgets;

use App\Models\Product;
use Filament\Widgets\Widget;

class ProductPageOverview extends Widget
{
    protected string $view = 'chef-kecik-product-manager';

    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        return [
            'totalProducts' => Product::query()
                ->count(),

            'publishedProducts' => Product::query()
                ->where('is_published', true)
                ->count(),

            'availableProducts' => Product::query()
                ->where('is_published', true)
                ->where('is_available', true)
                ->count(),

            'totalCategories' => Product::query()
                ->whereNotNull('category')
                ->distinct()
                ->count('category'),
        ];
    }
}
