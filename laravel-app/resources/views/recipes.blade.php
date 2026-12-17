<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Chef Kecik | Recipes</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Playfair+Display:ital,wght@0,500;0,600;1,500&display=swap"
        rel="stylesheet"
    >

    <!-- Original Chef Kecik CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/chefkecik-site/style.css?v=4">
    <link rel="stylesheet" href="/chefkecik-site/site-mobile.css?v=4">
</head>

<body>

    <!-- NAVBAR -->
    <div id="navbar" style="display:none !important" aria-hidden="true"></div>
@include('chefkecik.partials.navbar')

    <!-- ORIGINAL RECIPES PAGE -->
    <main id="recipeOverview" class="recipe-page">

        <section class="recipe-container">

            <!-- PAGE HEADER -->
            <div class="recipe-heading">

                <span class="recipe-doodle recipe-doodle-left">
                    ♡ ♡
                </span>

                <h1>RECIPES</h1>

                <div class="recipe-heading-heart">♥</div>

                <p>
                    Simple, delicious, and made with love.
                    <br>
                    Try our easy baking recipes at home!
                </p>

                <span class="recipe-doodle recipe-doodle-right">
                    ♡ ♡
                </span>

            </div>

            <!-- CATEGORY FILTERS -->
            <div class="recipe-categories">

                <button
                    type="button"
                    class="recipe-category active"
                    data-recipe-filter="all"
                >
                    All Recipes
                </button>

                @foreach ($recipes->pluck('category')->unique()->sort() as $category)

                    <button
                        type="button"
                        class="recipe-category"
                        data-recipe-filter="{{ $category }}"
                    >
                        {{ ucwords(str_replace('_', ' ', $category)) }}
                    </button>

                @endforeach

            </div>

            <!-- MAIN CONTENT -->
            <div class="recipe-main-layout">

                <!-- RECIPE CARDS -->
                <section class="recipe-list-area">

                    <div class="recipe-grid" id="recipeGrid">

                        @foreach ($recipes as $recipe)

                            <article
                                class="recipe-card"
                                data-recipe-category="{{ $recipe->category }}"
                                data-dynamic-recipe-id="{{ $recipe->id }}"
                                style="cursor: pointer;"
                            >

                                <a
                                    href="#"
                                    class="recipe-card-image"
                                    aria-label="View {{ $recipe->title }}"
                                >

                                    @if ($recipe->image_path)

                                        <img
                                            src="{{ asset('storage/' . $recipe->image_path) }}"
                                            alt="{{ $recipe->title }}"
                                            loading="lazy"
                                        >

                                    @else

                                        <div
                                            style="height: 240px; display: flex; align-items: center; justify-content: center; background: #f6efe7;"
                                        >
                                            No Image Available
                                        </div>

                                    @endif

                                </a>

                                <div class="recipe-card-content">

                                    <h2>{{ $recipe->title }}</h2>

                                    <p>
                                        {{ $recipe->description }}
                                    </p>

                                    <div class="recipe-meta">

                                        <span>
                                            ♡ {{ ucwords(str_replace('_', ' ', $recipe->category)) }}
                                        </span>

                                    </div>

                                </div>

                            </article>

                        @endforeach

                    </div>

                    <!-- EMPTY MESSAGE -->
                    <div
                        class="recipe-empty"
                        id="recipeEmpty"
                        style="{{ $recipes->isEmpty() ? '' : 'display: none;' }}"
                    >
                        No recipes are available in this category yet.
                    </div>

                    <!-- VIEW ALL -->
                    <div class="recipe-view-all">

                        <a href="/recipes-design">
                            View All Recipes
                            <span>→</span>
                        </a>

                    </div>

                </section>

                <!-- RIGHT SIDEBAR -->
                <aside class="recipe-sidebar">

                    <!-- BAKING TIPS -->
                    <div class="recipe-side-card baking-made-easy">

                        <h3>
                            Baking Made Easy
                            <span>♥</span>
                        </h3>

                        <p>
                            Simple tips and tricks
                            to help you bake with confidence.
                        </p>

                        <a href="#">
                            Baking Tips &amp; Guides
                        </a>

                    </div>

                    <!-- INSTAGRAM -->
                    <div class="recipe-side-card instagram-card">

                        <h3>
                            Follow Us on Instagram
                            <span>♥</span>
                        </h3>

                        <p>
                            More bakes, behind-the-scenes
                            and daily sweetness!
                        </p>

                        <div class="instagram-grid">

                            <img
                                src="https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=300&q=80"
                                alt="Chef Kecik Cake"
                            >

                            <img
                                src="https://images.unsplash.com/photo-1499636136210-6f4ee915583e?auto=format&fit=crop&w=300&q=80"
                                alt="Chef Kecik Cookies"
                            >

                            <img
                                src="https://images.unsplash.com/photo-1486427944299-d1955d23e34d?auto=format&fit=crop&w=300&q=80"
                                alt="Chef Kecik Cupcakes"
                            >

                            <img
                                src="https://images.unsplash.com/photo-1464349095431-e9a21285b5f3?auto=format&fit=crop&w=300&q=80"
                                alt="Chef Kecik Cake"
                            >

                        </div>

                        <a href="#" class="instagram-link">
                            ◎ chefkecik_
                        </a>

                    </div>

                </aside>

            </div>

            <!-- NEWSLETTER -->
            <section class="recipe-newsletter">

                <div class="recipe-newsletter-icon">✉</div>

                <div class="recipe-newsletter-copy">

                    <h3>Never Miss a Recipe!</h3>

                    <p>
                        Subscribe to get new recipes,
                        baking tips and special updates
                        straight to your inbox.
                    </p>

                </div>

                <form
                    class="recipe-newsletter-form"
                    id="recipeNewsletterForm"
                >

                    <input
                        type="email"
                        id="recipeEmail"
                        placeholder="Enter your email"
                        required
                    >

                    <button type="submit">
                        Subscribe
                    </button>

                </form>

                <span
                    class="recipe-newsletter-message"
                    id="recipeNewsletterMessage"
                ></span>

            </section>

        </section>

    </main>

    <!-- RECIPE DETAIL VIEW -->
    <main
        class="recipe-detail-page"
        id="recipeDetailView"
        style="display: none;"
    >

        <div class="recipe-detail-container">

            <!-- BACK -->
            <a
                href="#"
                class="recipe-detail-back"
                id="backToRecipes"
            >
                ← Back to Recipes
            </a>

            <!-- HERO -->
            <section class="recipe-detail-hero">

                <!-- IMAGE -->
                <div class="recipe-detail-image">

                    <img
                        id="recipeDetailImage"
                        src=""
                        alt="Chef Kecik Recipe"
                    >

                    <span
                        class="recipe-detail-category"
                        id="recipeDetailCategory"
                    ></span>

                </div>

                <!-- INFORMATION -->
                <div class="recipe-detail-copy">

                    <p class="recipe-detail-label">
                        CHEF KECIK RECIPE
                    </p>

                    <h1 id="recipeDetailTitle"></h1>

                    <div class="recipe-detail-decoration">
                        <span></span>
                        <i>♥</i>
                        <span></span>
                    </div>

                    <p
                        class="recipe-detail-description"
                        id="recipeDetailDescription"
                    ></p>

                    <!-- Kept for future CMS fields -->
                    <div class="recipe-detail-meta" style="display: none;">

                        <div>
                            <span>◷</span>
                            <div>
                                <small>TIME</small>
                                <strong id="recipeDetailTime"></strong>
                            </div>
                        </div>

                        <div>
                            <span>♨</span>
                            <div>
                                <small>DIFFICULTY</small>
                                <strong id="recipeDetailLevel"></strong>
                            </div>
                        </div>

                        <div>
                            <span>♙</span>
                            <div>
                                <small>SERVINGS</small>
                                <strong id="recipeDetailServing"></strong>
                            </div>
                        </div>

                    </div>

                    <p class="recipe-detail-note">
                        Made with love, best enjoyed
                        with family and friends.
                    </p>

                </div>

            </section>

            <!-- INGREDIENTS AND METHOD -->
            <section class="recipe-method-section">

                <!-- INGREDIENTS -->
                <div class="recipe-ingredients">

                    <div class="recipe-section-title">
                        <p>WHAT YOU'LL NEED</p>
                        <h2>Ingredients</h2>
                    </div>

                    <div
                        class="ingredients-list"
                        id="recipeIngredients"
                    ></div>

                </div>

                <!-- METHOD -->
                <div class="recipe-instructions">

                    <div class="recipe-section-title">
                        <p>LET'S BAKE</p>
                        <h2>Method</h2>
                    </div>

                    <div
                        class="recipe-steps"
                        id="recipeSteps"
                    ></div>

                </div>

            </section>

            <!-- CHEF TIP (future CMS field) -->
            <section class="recipe-tip-box" style="display: none;">

                <div class="recipe-tip-icon">♡</div>

                <div>
                    <p>CHEF KECIK TIP</p>
                    <h3>A little baking tip</h3>
                    <span id="recipeTip"></span>
                </div>

            </section>

            <!-- BOTTOM -->
            <section class="recipe-detail-bottom">

                <div>
                    <p>LOVE THIS RECIPE?</p>
                    <h2>Happy baking!</h2>

                    <span>
                        Explore more simple and delicious
                        recipes from Chef Kecik.
                    </span>
                </div>

                <a href="#" id="exploreMoreRecipes">
                    Explore More Recipes
                    <span>→</span>
                </a>

            </section>

        </div>

    </main>

    <!-- FOOTER -->
    <div id="footer"></div>

    <!-- ORIGINAL JAVASCRIPT -->
    <script src="{{ asset('script.js') }}"></script>

    <!-- LARAVEL RECIPE DATA -->
    @php
        $recipeDetails = $recipes->mapWithKeys(function ($recipe) {
            return [
                (string) $recipe->id => [
                    'title' => $recipe->title,
                    'category' => ucwords(
                        str_replace('_', ' ', $recipe->category)
                    ),
                    'image' => $recipe->image_path
                        ? asset('storage/' . $recipe->image_path)
                        : '',
                    'description' => $recipe->description ?? '',
                    'ingredients' => preg_split(
                        '/\r\n|\r|\n/',
                        trim((string) $recipe->ingredients),
                        -1,
                        PREG_SPLIT_NO_EMPTY
                    ),
                    'steps' => preg_split(
                        '/\r\n|\r|\n/',
                        trim((string) $recipe->instructions),
                        -1,
                        PREG_SPLIT_NO_EMPTY
                    ),
                ],
            ];
        })->all();
    @endphp

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const recipes = {{ \Illuminate\Support\Js::from($recipeDetails) }};

            const overview = document.getElementById('recipeOverview');
            const detailView = document.getElementById('recipeDetailView');

            const cards = document.querySelectorAll(
                '.recipe-card[data-dynamic-recipe-id]'
            );

            cards.forEach(function (card) {

                card.addEventListener('click', function (event) {

                    event.preventDefault();

                    const id = card.dataset.dynamicRecipeId;
                    const recipe = recipes[id];

                    if (!recipe) {
                        return;
                    }

                    // Recipe information
                    const detailImage =
                        document.getElementById('recipeDetailImage');

                    if (recipe.image) {
                        detailImage.src = recipe.image;
                        detailImage.style.display = '';
                    } else {
                        detailImage.removeAttribute('src');
                        detailImage.style.display = 'none';
                    }

                    detailImage.alt = recipe.title;

                    document.getElementById(
                        'recipeDetailTitle'
                    ).textContent = recipe.title;

                    document.getElementById(
                        'recipeDetailCategory'
                    ).textContent = recipe.category;

                    document.getElementById(
                        'recipeDetailDescription'
                    ).textContent = recipe.description;

                    // Ingredients
                    const ingredientsContainer =
                        document.getElementById('recipeIngredients');

                    ingredientsContainer.replaceChildren();

                    recipe.ingredients.forEach(function (ingredient) {

                        const item = document.createElement('div');
                        item.className = 'ingredient-item';

                        const check = document.createElement('span');
                        check.className = 'ingredient-check';
                        check.textContent = '✓';

                        const text = document.createElement('p');
                        text.textContent = ingredient;

                        item.append(check, text);
                        ingredientsContainer.appendChild(item);

                    });

                    // Instructions
                    const stepsContainer =
                        document.getElementById('recipeSteps');

                    stepsContainer.replaceChildren();

                    recipe.steps.forEach(function (step, index) {

                        const item = document.createElement('div');
                        item.className = 'recipe-step';

                        const number = document.createElement('span');
                        number.className = 'recipe-step-number';
                        number.textContent = String(index + 1).padStart(2, '0');

                        const content = document.createElement('div');

                        const heading = document.createElement('h3');
                        heading.textContent = 'Step ' + (index + 1);

                        const description = document.createElement('p');
                        description.textContent = step;

                        content.append(heading, description);
                        item.append(number, content);

                        stepsContainer.appendChild(item);

                    });

                    // Switch from list to details
                    overview.style.display = 'none';
                    detailView.style.display = 'block';

                    document.title = recipe.title + ' | Chef Kecik';

                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });

                });

            });

        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
