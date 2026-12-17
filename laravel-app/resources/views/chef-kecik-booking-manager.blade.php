<x-filament-widgets::widget>

    <div class="ck-class-manager ck-booking-manager">

        <!-- BOOKINGS HERO -->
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

                <h2>Bookings Management</h2>

                <p>
                    Manage customer bookings, event requests
                    and private party enquiries in one place.
                </p>

                <div class="ck-class-actions">

                    <a
                        href="#ck-booking-requests"
                        class="ck-class-button-primary"
                    >
                        View Booking Requests
                        <span>→</span>
                    </a>

                    <a
                        href="{{ url('/admin') }}"
                        class="ck-class-button-secondary"
                    >
                        Back to Dashboard
                        <span>↗</span>
                    </a>

                </div>

            </div>

            <!-- CK MONOGRAM -->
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
                        id="ckBookingWaveFill"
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
                        id="ckBookingGlow"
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
                    fill="url(#ckBookingWaveFill)"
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
                    filter="url(#ckBookingGlow)"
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

        <!-- BOOKINGS STATISTICS -->
        <section class="ck-class-stats">

            <!-- TOTAL BOOKINGS -->
            <div class="ck-class-stat ck-class-stat-navy">

                <span class="ck-class-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M7 2v6M17 2v6M3 11h18"/>
                    </svg>
                </span>

                <div>
                    <p>Total Bookings</p>
                    <strong>{{ $totalBookings }}</strong>
                    <small>All booking requests</small>
                </div>

            </div>

            <!-- PENDING BOOKINGS -->
            <div class="ck-class-stat ck-class-stat-cream">

                <span class="ck-class-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 7v5l3 2"/>
                    </svg>
                </span>

                <div>
                    <p>Pending Requests</p>
                    <strong>{{ $pendingBookings }}</strong>
                    <small>Awaiting confirmation</small>
                </div>

            </div>

            <!-- CONFIRMED BOOKINGS -->
            <div class="ck-class-stat ck-class-stat-navy">

                <span class="ck-class-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7">
                        <circle cx="12" cy="12" r="9"/>
                        <path d="m8 12 3 3 5-6"/>
                    </svg>
                </span>

                <div>
                    <p>Confirmed Bookings</p>
                    <strong>{{ $confirmedBookings }}</strong>
                    <small>Confirmed customer requests</small>
                </div>

            </div>

            <!-- UPCOMING EVENTS -->
            <div class="ck-class-stat ck-class-stat-white">

                <span class="ck-class-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7">
                        <rect x="3" y="5" width="18" height="16" rx="2"/>
                        <path d="M7 2v6M17 2v6M3 11h18"/>
                        <path d="m9 16 2 2 4-5"/>
                    </svg>
                </span>

                <div>
                    <p>Upcoming Events</p>
                    <strong>{{ $upcomingEvents }}</strong>
                    <small>Confirmed, next 30 days</small>
                </div>

            </div>

        </section>

        <!-- BOOKING TABLE INTRO -->
        <div
            class="ck-class-list-intro"
            id="ck-booking-requests"
        >

            <div>

                <span class="ck-class-eyebrow">
                    CUSTOMER ENQUIRIES
                </span>

                <h3>Manage Booking Requests</h3>

                <p>
                    Review customer details, event dates,
                    guest numbers and booking statuses below.
                </p>

            </div>

        </div>

    </div>

</x-filament-widgets::widget>
