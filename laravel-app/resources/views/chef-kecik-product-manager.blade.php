<x-filament-widgets::widget>

    <div class="ck-class-manager ck-product-manager">

        <!-- PRODUCTS HERO BANNER -->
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

                <h2>Products & Menu Management</h2>

                <p>
                    Manage your cafe menu, bakery products,
                    categories, pricing and availability
                    in one place.
                </p>

                <div class="ck-class-actions">

                    <a
                        href="{{ \App\Filament\Resources\Products\ProductResource::getUrl('create') }}"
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
                            stroke-linejoin="round"
                            aria-hidden="true"
                        >
                            <path d="M12 5v14M5 12h14"/>
                        </svg>

                        Add New Product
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
                        id="ckProductWaveFill"
                        x1="0" y1="0"
                        x2="1" y2="1"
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
                        id="ckProductGlow"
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
                    fill="url(#ckProductWaveFill)"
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
                    filter="url(#ckProductGlow)"
                />

                <path
                    d="M0 150
                       C280 158 390 142 560 93
                       C740 34 855 68 1000 109
                       C1090 130 1150 108 1200 89"
                    fill="none"
                    stroke="#FFFDD0"
                    stroke-width="1.8"
                    opacity=".9"
                />
            </svg>

        </section>

        <!-- PRODUCT STATISTICS -->
        <section class="ck-class-stats">

            <!-- TOTAL PRODUCTS -->
            <div class="ck-class-stat ck-class-stat-navy">

                <span class="ck-class-stat-icon">
                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">
                        <path d="M4 9h16l-1 11H5L4 9Z"/>
                        <path d="M2 9 5 4h14l3 5"/>
                        <path d="M9 9v11M15 9v11"/>
                    </svg>
                </span>

                <div>
                    <p>Total Products</p>
                    <strong>{{ $totalProducts }}</strong>
                    <small>All menu items</small>
                </div>

            </div>

            <!-- PUBLISHED PRODUCTS -->
            <div class="ck-class-stat ck-class-stat-cream">

                <span class="ck-class-stat-icon">
                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="m8 12 3 3 5-6"/>
                    </svg>
                </span>

                <div>
                    <p>Published Products</p>
                    <strong>{{ $publishedProducts }}</strong>
                    <small>Published menu items</small>
                </div>

            </div>

            <!-- AVAILABLE PRODUCTS -->
            <div class="ck-class-stat ck-class-stat-navy">

                <span class="ck-class-stat-icon">
                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">
                        <path d="M3 8h18l-2 12H5L3 8Z"/>
                        <path d="M8 8V6a4 4 0 0 1 8 0v2"/>
                        <path d="m9 14 2 2 4-4"/>
                    </svg>
                </span>

                <div>
                    <p>Available Products</p>
                    <strong>{{ $availableProducts }}</strong>
                    <small>Published and available</small>
                </div>

            </div>

            <!-- CATEGORIES -->
            <div class="ck-class-stat ck-class-stat-white">

                <span class="ck-class-stat-icon">
                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7">
                        <rect x="3" y="3" width="7" height="7" rx="1"/>
                        <rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/>
                        <rect x="14" y="14" width="7" height="7" rx="1"/>
                    </svg>
                </span>

                <div>
                    <p>Categories</p>
                    <strong>{{ $totalCategories }}</strong>
                    <small>Categories in use</small>
                </div>

            </div>

        </section>

        <!-- PRODUCTS TABLE INTRO -->
        <div class="ck-class-list-intro">

            <div>

                <span class="ck-class-eyebrow">
                    PRODUCT CATALOGUE
                </span>

                <h3>Manage Menu & Products</h3>

                <p>
                    Manage product names, pictures, prices,
                    availability and publishing status below.
                </p>

            </div>

        </div>

    </div>

</x-filament-widgets::widget>
