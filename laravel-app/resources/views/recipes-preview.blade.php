<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Chef Kecik | Recipes</title>

    <link rel="stylesheet"
          href="{{ asset('style.css') }}">
</head>

<body>

<div id="navbar"></div>

<main class="recipe-page">
    <section class="recipe-container">

        <div class="recipe-heading">
            <h1>RECIPES</h1>
            <p>
                Simple, delicious, and made with love.
                Explore our baking recipes!
            </p>
        </div>

        <div class="recipe-categories">
            <button type="button"
                    class="recipe-category active"
                    data-recipe-filter="all">
                All Recipes
            </button>

            @foreach ($recipes->pluck('category')->unique()->sort() as $category)
                <button type="button"
                        class="recipe-category"
                        data-recipe-filter="{{ $category }}">
                    {{ ucwords(str_replace('_', ' ', $category)) }}
                </button>
            @endforeach
        </div>

        <div class="recipe-main-layout">
            <section class="recipe-list-area">

                <div class="recipe-grid" id="recipeGrid">

                    @foreach ($recipes as $recipe)
                        <article class="recipe-card"
                                 data-recipe-category="{{ $recipe->category }}">

                            <div class="recipe-card-image">
                                @if ($recipe->image_path)
                                    <img
                                        src="{{ asset('storage/' . $recipe->image_path) }}"
                                        alt="{{ $recipe->title }}"
                                        loading="lazy">
                                @endif
                            </div>

                            <div class="recipe-card-content">

                                <h2>{{ $recipe->title }}</h2>

                                <p>{{ $recipe->description }}</p>

                                <div class="recipe-meta">
                                    <span>
                                        {{ ucwords(str_replace('_', ' ', $recipe->category)) }}
                                    </span>
                                </div>

                            </div>

                        </article>
                    @endforeach

                </div>

                <p id="recipeEmpty"
                   style="{{ $recipes->isEmpty() ? '' : 'display:none;' }}">
                    No published recipes found.
                </p>

            </section>
        </div>

    </section>
</main>

<div id="footer"></div>

<script src="{{ asset('script.js') }}"></script>

</body>
</html>
