<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Our Menu | Chef Kecik</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap"
        rel="stylesheet"
    >

    <!-- Original Chef Kecik CSS -->
    <link
        rel="stylesheet"
        href="{{ asset('chefkecik-site/style.css') }}"
    >
    <link rel="stylesheet" href="/chefkecik-site/site-mobile.css?v=1">
</head>

<body>

    <!-- Original Navbar -->
    @include('chefkecik.partials.navbar')

    <main class="menu-page">

        <!-- MENU HEADER -->
        <section class="menu-header text-center">

            <span class="menu-subtitle">
                MADE WITH LOVE, BAKED WITH PASSION
            </span>

            <h1>OUR MENU</h1>

            <p>
                Discover something delicious for every moment.
            </p>

            <div class="menu-divider">
                <span></span>
                <i>✦</i>
                <span></span>
            </div>

        </section>

        <!-- MENU CATEGORIES -->
        <div class="container menu-container">

            @forelse ($menuCategories as $category => $items)

                <section class="menu-category">

                    <!-- CATEGORY TITLE -->
                    <div class="category-heading">

                        <span class="category-line"></span>

                        <h2>
                            {{ ucwords(str_replace('_', ' ', $category)) }}
                        </h2>

                        <span class="category-line"></span>

                    </div>

                    <!-- FOOD ITEMS -->
                    <div class="row g-4">

                        @foreach ($items as $product)

                            <div class="col-6 col-md-4">

                                <div class="menu-item">

                                    <!-- PRODUCT IMAGE -->
                                    <div class="menu-image">

                                        @if ($product->image_path)

                                            <img
                                                src="{{ asset('storage/' . ltrim($product->image_path, '/')) }}"
                                                alt="{{ $product->name }}"
                                                loading="lazy"
                                            >

                                        @else

                                            <div class="bg-light h-100 d-flex align-items-center justify-content-center text-center p-3">
                                                <span class="text-muted">
                                                    Photo coming soon
                                                </span>
                                            </div>

                                        @endif

                                    </div>

                                    <!-- PRODUCT NAME -->
                                    <h3>
                                        {{ $product->name }}
                                    </h3>

                                    <!-- PRODUCT PRICE -->
                                    <p class="menu-product-price">
                                        RM {{ number_format((float) $product->price, 2) }}
                                    </p>

                                    <!-- AVAILABILITY -->
                                    @if (! $product->is_available)

                                        <p class="text-muted small">
                                            Currently unavailable
                                        </p>

                                    @endif

                                </div>

                            </div>

                        @endforeach

                    </div>

                </section>

            @empty

                <div class="text-center py-5">

                    <h3>No menu items published yet.</h3>

                    <p>
                        New products will appear here once
                        they are published in the admin panel.
                    </p>

                </div>

            @endforelse

        </div>

    </main>

    <!-- Original Footer -->
    @include('chefkecik.partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
