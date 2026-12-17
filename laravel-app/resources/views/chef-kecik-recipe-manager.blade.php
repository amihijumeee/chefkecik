<x-filament-widgets::widget>

    <div class="ck-class-manager ck-recipe-manager">

        <!-- RECIPES BANNER -->
        <section class="ck-class-hero">

            <img
                src="{{ asset('images/chefkecik/hero-baking.png') }}"
                class="ck-class-hero-image"
                alt=""
                aria-hidden="true"
            >

            <div class="ck-class-hero-content">

                <span class="ck-class-eyebrow">
                    CHEF KECIK MANAGEMENT
                </span>

                <h2>Recipes Management</h2>

                <p>
                    Organise your recipes, ingredients,
                    preparation steps and published content
                    in one place.
                </p>

                <div class="ck-class-actions">

                    <a
                        href="{{ \App\Filament\Resources\Recipes\RecipeResource::getUrl('create') }}"
                        class="ck-class-button-primary"
                    >
                        <svg
                            width="17"
                            height="17"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            aria-hidden="true"
                        >
                            <path d="M12 5v14M5 12h14"/>
                        </svg>

                        Add New Recipe
                    </a>

                    <a
                        href="{{ url('/admin') }}"
                        class="ck-class-button-secondary"
                    >
                        <svg
                            width="17"
                            height="17"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M19 12H5"/>
                            <path d="m12 19-7-7 7-7"/>
                        </svg>

                        Back to Dashboard
                    </a>

                </div>

            </div>

            <div class="ck-class-monogram">
                CK
            </div>

            <!-- GLOWING CREAM WAVE -->
            <svg
                class="ck-class-wave"
                viewBox="0 0 1200 160"
                preserveAspectRatio="none"
                aria-hidden="true"
            >
                <defs>
                    <linearGradient
                        id="ckRecipeWaveFill"
                        x1="0"
                        y1="0"
                        x2="1"
                        y2="1"
                    >
                        <stop
                            offset="0%"
                            stop-color="#FFFDD0"
                            stop-opacity="0"
                        />
                        <stop
                            offset="100%"
                            stop-color="#FFFDD0"
                            stop-opacity=".37"
                        />
                    </linearGradient>

                    <filter
                        id="ckRecipeGlow"
                        x="-20%"
                        y="-50%"
                        width="140%"
                        height="200%"
                    >
                        <feGaussianBlur stdDeviation="5"/>
                    </filter>
                </defs>

                <path
                    d="M0 150
                       C280 158 390 142 560 93
                       C740 34 855 68 1000 109
                       C1090 130 1150 108 1200 89
                       L1200 160 L0 160 Z"
                    fill="url(#ckRecipeWaveFill)"
                />

                <path
                    d="M0 150
                       C280 158 390 142 560 93
                       C740 34 855 68 1000 109
                       C1090 130 1150 108 1200 89"
                    fill="none"
                    stroke="#FFFDD0"
                    stroke-width="6"
                    opacity=".7"
                    filter="url(#ckRecipeGlow)"
                />

                <path
                    d="M0 150
                       C280 158 390 142 560 93
                       C740 34 855 68 1000 109
                       C1090 130 1150 108 1200 89"
                    fill="none"
                    stroke="#FFFDD0"
                    stroke-width="1.8"
                />
            </svg>

        </section>

        <!-- RECIPE STATISTICS -->
        <section class="ck-class-stats">

            <div class="ck-class-stat ck-class-stat-navy">

                <span class="ck-class-stat-icon">
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                    >
                        <path d="M5 3h11a3 3 0 0 1 3 3v15H7a3 3 0 0 1-3-3V6a3 3 0 0 1 3-3Z"/>
                        <path d="M4 18a3 3 0 0 1 3-3h12"/>
                        <path d="M9 8h6"/>
                    </svg>
                </span>

                <div>
                    <p>Total Recipes</p>
                    <strong>{{ $totalRecipes }}</strong>
                    <small>All saved recipes</small>
                </div>

            </div>

            <div class="ck-class-stat ck-class-stat-cream">

                <span class="ck-class-stat-icon">
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                    >
                        <circle cx="12" cy="12" r="9"/>
                        <path d="m8 12 3 3 5-6"/>
                    </svg>
                </span>

                <div>
                    <p>Published Recipes</p>
                    <strong>{{ $publishedRecipes }}</strong>
                    <small>Visible on website</small>
                </div>

            </div>

            <div class="ck-class-stat ck-class-stat-navy">

                <span class="ck-class-stat-icon">
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                    >
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"/>
                    </svg>
                </span>

                <div>
                    <p>Draft Recipes</p>
                    <strong>{{ $draftRecipes }}</strong>
                    <small>Not yet published</small>
                </div>

            </div>

            <div class="ck-class-stat ck-class-stat-white">

                <span class="ck-class-stat-icon">
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.7"
                    >
                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/>
                        <rect x="14" y="14" width="7" height="7" rx="1"/>
                    </svg>
                </span>

                <div>
                    <p>Categories</p>
                    <strong>{{ $totalCategories }}</strong>
                    <small>Recipe categories in use</small>
                </div>

            </div>

        </section>

        <!-- RECIPES TABLE INTRO -->
        <div class="ck-class-list-intro">

            <div>

                <span class="ck-class-eyebrow">
                    RECIPE COLLECTION
                </span>

                <h3>Manage Your Recipes</h3>

                <p>
                    Review recipe details, images,
                    categories and publishing status below.
                </p>

            </div>

        </div>

    </div>

</x-filament-widgets::widget>
