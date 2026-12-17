<x-filament-widgets::widget>

    <section class="ck-welcome">

        <!-- Baking equipment background -->
        <img
            class="ck-hero-photo"
            src="{{ asset('images/chefkecik/hero-baking.png') }}"
            alt=""
            aria-hidden="true"
        >

        <!-- Glowing cream wave -->
        <svg
            class="ck-hero-wave"
            viewBox="0 0 1200 140"
            preserveAspectRatio="none"
            aria-hidden="true"
        >
            <defs>
                <linearGradient id="ck-wave-fill">
                    <stop offset="0%" stop-color="#FFFDD0" stop-opacity="0"/>
                    <stop offset="60%" stop-color="#FFFDD0" stop-opacity="0.1"/>
                    <stop offset="100%" stop-color="#FFFDD0" stop-opacity="0.45"/>
                </linearGradient>

                <filter id="ck-glow">
                    <feGaussianBlur stdDeviation="5"/>
                </filter>
            </defs>

            <path
                d="M0 150 C255 146 410 144 560 93
                   C720 28 795 32 915 66
                   C1030 100 1114 110 1200 68
                   L1200 150 Z"
                fill="url(#ck-wave-fill)"
            />

            <path
                d="M0 150 C255 146 410 144 560 93
                   C720 28 795 32 915 66
                   C1030 100 1114 110 1200 68"
                fill="none"
                stroke="#FFFDD0"
                stroke-width="5"
                opacity="0.6"
                filter="url(#ck-glow)"
            />

            <path
                d="M0 150 C255 146 410 144 560 93
                   C720 28 795 32 915 66
                   C1030 100 1114 110 1200 68"
                fill="none"
                stroke="#FFFDD0"
                stroke-width="1.5"
            />
        </svg>

        <!-- Welcome content -->
        <div class="ck-welcome-content">

            <span class="ck-welcome-eyebrow">
                WELCOME BACK
            </span>

            <h2>Chef Kecik Admin</h2>

            <p>
                Manage your baking classes, recipes,
                customer bookings and website content
                in one place.
            </p>

            <div class="ck-welcome-actions">

                <a
                    href="{{ url('/admin/bookings') }}"
                    class="ck-welcome-primary"
                >
                    View Bookings
                    <span>→</span>
                </a>

                <a
                    href="{{ url('/admin/baking-classes') }}"
                    class="ck-welcome-secondary"
                >
                    Manage Classes
                </a>

            </div>

        </div>

        <div class="ck-welcome-mark">
            CK
        </div>

    </section>

</x-filament-widgets::widget>
