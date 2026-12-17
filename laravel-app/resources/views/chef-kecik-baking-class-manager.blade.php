<x-filament-widgets::widget>

    <div class="ck-class-manager">

        <!-- HERO BANNER -->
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

                <h2>Baking Classes Management</h2>

                <p>
                    Create and manage baking classes, schedules,
                    pricing and available slots in one place.
                </p>

                <div class="ck-class-actions">

                    <a
                        href="{{ \App\Filament\Resources\BakingClasses\BakingClassResource::getUrl('create') }}"
                        class="ck-class-button-primary"
                    >
                        <span>+</span>
                        Create New Class
                    </a>

                    <a
                        href="{{ url('/baking-classes-design') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="ck-class-button-secondary"
                    >
                        View Website
                        <span>↗</span>
                    </a>

                </div>

            </div>

            <div class="ck-class-monogram">
                CK
            </div>

            <!-- DECORATIVE CREAM WAVE -->
            <svg
                class="ck-class-wave"
                viewBox="0 0 1200 160"
                preserveAspectRatio="none"
                aria-hidden="true"
            >
                <defs>
                    <linearGradient
                        id="ckClassWaveFill"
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
                        id="ckClassWaveGlow"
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
                    fill="url(#ckClassWaveFill)"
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
                    filter="url(#ckClassWaveGlow)"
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

        <!-- LIVE CLASS STATISTICS -->
        <section class="ck-class-stats">

            <div class="ck-class-stat ck-class-stat-navy">

                <span class="ck-class-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7">
                        <path d="M4 8h16M5 8l1 12h12l1-12M9 8V5a3 3 0 0 1 6 0v3"/>
                    </svg>
                </span>

                <div>
                    <p>Total Classes</p>
                    <strong>{{ $totalClasses }}</strong>
                    <small>All baking classes</small>
                </div>

            </div>

            <div class="ck-class-stat ck-class-stat-cream">

                <span class="ck-class-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7">
                        <path d="m2 9 10-5 10 5-10 5L2 9Z"/>
                        <path d="M6 11v6c3 3 9 3 12 0v-6M22 9v7"/>
                    </svg>
                </span>

                <div>
                    <p>Published Classes</p>
                    <strong>{{ $publishedClasses }}</strong>
                    <small>Visible on the website</small>
                </div>

            </div>

            <div class="ck-class-stat ck-class-stat-navy">

                <span class="ck-class-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M7 2v6M17 2v6M3 11h18"/>
                    </svg>
                </span>

                <div>
                    <p>Upcoming Sessions</p>
                    <strong>{{ $upcomingClasses }}</strong>
                    <small>Within the next 30 days</small>
                </div>

            </div>

            <div class="ck-class-stat ck-class-stat-white">

                <span class="ck-class-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7">
                        <circle cx="9" cy="8" r="3"/>
                        <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>
                        <path d="M17 5a3 3 0 0 1 0 6"/>
                        <path d="M19 15c2 1 3 2.5 3 5"/>
                    </svg>
                </span>

                <div>
                    <p>Remaining Slots</p>
                    <strong>{{ $remainingSlots }}</strong>
                    <small>Available in future classes</small>
                </div>

            </div>

        </section>

        <div class="ck-class-list-intro">
            <div>
                <span class="ck-class-eyebrow">
                    CLASS CATALOGUE
                </span>

                <h3>Manage Baking Classes</h3>

                <p>
                    Search, filter and update your existing classes below.
                </p>
            </div>
        </div>

    </div>

</x-filament-widgets::widget>
