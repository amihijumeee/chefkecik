<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Chef Kecik Baking Classes">

    <title>Chef Kecik | Baking Class</title>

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

    <main id="top">

        <!-- BAKING CLASS OVERVIEW -->
        <div class="hero" id="bakingOverview">

            <div class="baking-page">
                <section class="baking-container">

                    <!-- PAGE HEADING -->
                    <div class="baking-heading">

                        <h1>BAKING CLASS</h1>

                        <br>

                        <p>
                            Learn, bake and create wonderful memories with us.
                            <br>
                            Our classes are perfect for beginners and baking lovers!
                        </p>

                    </div>

                    <!-- DYNAMIC BAKING CLASS CARDS -->
                    <div class="baking-class-grid">

                        @forelse ($classes as $class)

                            <article class="baking-card">

                                <div class="baking-card-image">

                                    @if ($class->image_path)
                                        <img
                                            src="{{ asset('storage/' . $class->image_path) }}"
                                            alt="{{ $class->title }}"
                                            loading="lazy"
                                        >
                                    @else
                                        <div style="height: 200px; display: flex; align-items: center; justify-content: center; background: #f6efe7;">
                                            Photo Coming Soon
                                        </div>
                                    @endif

                                </div>

                                <div class="baking-card-content">

                                    <span class="baking-number">
                                        {{ sprintf('%02d', $loop->iteration) }}
                                    </span>

                                    <h2>{{ $class->title }}</h2>

                                    <div class="baking-card-line"></div>

                                    <p class="baking-description">
                                        {{ $class->description ?: 'More details coming soon.' }}
                                    </p>

                                    <ul class="baking-info">

                                        <li>
                                            <span>◷</span>
                                            RM {{ number_format((float) $class->price, 2) }}
                                        </li>

                                        <li>
                                            <span>♙</span>
                                            {{ $class->available_slots }} slots available
                                        </li>

                                        <li>
                                            <span>▣</span>
                                            {{ $class->class_date?->format('d M Y') ?? 'Date to be announced' }}
                                        </li>

                                    </ul>

                                    <a
                                        href="#"
                                        class="baking-view-button"
                                        data-dynamic-class
                                        data-number="{{ sprintf('%02d', $loop->iteration) }}"
                                        data-title="{{ $class->title }}"
                                        data-description="{{ $class->description ?? '' }}"
                                        data-image="{{ $class->image_path ? asset('storage/' . $class->image_path) : '' }}"
                                        data-price="RM {{ number_format((float) $class->price, 2) }}"
                                        data-slots="{{ $class->available_slots }}"
                                        data-date="{{ $class->class_date?->format('d M Y') ?? 'To be announced' }}"
                                    >
                                        View Details
                                        <span>→</span>
                                    </a>

                                </div>

                            </article>

                        @empty

                            <p>
                                No baking classes are available at the moment.
                            </p>

                        @endforelse

                    </div>

                    <!-- PRIVATE CLASS SECTION -->
                    <section class="private-class-box">

                        <div class="private-class-left">

                            <div class="private-class-icon">
                                ♨
                            </div>

                            <div>
                                <h3>Want a private class?</h3>

                                <p>
                                    Book a private baking class for birthdays,
                                    team bonding or special occasions.
                                </p>
                            </div>

                        </div>

                        <a
                            href="https://wa.me/60122413678"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="private-class-button"
                        >
                            <span>✉</span>
                            Enquire Now
                        </a>

                    </section>

                </section>
            </div>

        </div>

        <!-- BAKING CLASS DETAILS -->
        <section
            class="class-detail-page"
            id="classDetailView"
            style="display: none;"
        >

            <div class="class-detail-container">

                <!-- BACK BUTTON -->
                <button
                    class="class-back-link"
                    id="backToClasses"
                    type="button"
                >
                    ← Back to Baking Classes
                </button>

                <!-- DETAIL HERO -->
                <section class="class-detail-hero">

                    <div class="class-detail-image">

                        <img
                            id="classDetailImage"
                            src=""
                            alt="Chef Kecik Baking Class"
                        >

                        <span
                            class="class-detail-number"
                            id="classDetailNumber"
                        >
                            01
                        </span>

                    </div>

                    <div class="class-detail-copy">

                        <p class="class-detail-label">
                            CHEF KECIK BAKING CLASS
                        </p>

                        <h1 id="classDetailTitle"></h1>

                        <div class="class-detail-decoration">
                            <span></span>
                            <i>♥</i>
                            <span></span>
                        </div>

                        <p
                            class="class-detail-intro"
                            id="classDetailIntro"
                        ></p>

                        <!-- CLASS INFORMATION -->
                        <div class="class-detail-info">

                            <div>
                                <span class="detail-icon">◷</span>

                                <div>
                                    <small>PRICE</small>
                                    <strong id="classDetailDuration"></strong>
                                </div>
                            </div>

                            <div>
                                <span class="detail-icon">♙</span>

                                <div>
                                    <small>AVAILABLE SLOTS</small>
                                    <strong id="classDetailLevel"></strong>
                                </div>
                            </div>

                            <div>
                                <span class="detail-icon">▣</span>

                                <div>
                                    <small>CLASS DATE</small>
                                    <strong id="classDetailSchedule"></strong>
                                </div>
                            </div>

                        </div>

                        <!-- WHATSAPP ENQUIRY -->
                        <div class="class-detail-actions">

                            <a
                                href="#"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="class-primary-button"
                                id="classWhatsappButton"
                            >
                                Enquire About This Class
                                <span>→</span>
                            </a>

                        </div>

                    </div>

                </section>

                <!-- CLASS JOURNEY -->
                <section class="class-journey-section">

                    <div class="class-section-heading center">

                        <p>STEP BY STEP</p>

                        <h2>Your Class Journey</h2>

                        <span>
                            A relaxed, hands-on baking experience
                            from start to finish.
                        </span>

                    </div>

                    <div class="class-journey-grid">

                        <div class="journey-item">
                            <span class="journey-number">01</span>

                            <h3>Welcome &amp; Introduction</h3>

                            <p>
                                Meet your instructor and get familiar
                                with the recipe, ingredients and equipment.
                            </p>
                        </div>

                        <div class="journey-item">
                            <span class="journey-number">02</span>

                            <h3>Preparation</h3>

                            <p>
                                Prepare your ingredients and learn
                                the correct techniques before baking.
                            </p>
                        </div>

                        <div class="journey-item">
                            <span class="journey-number">03</span>

                            <h3>Hands-On Baking</h3>

                            <p>
                                Follow the process step by step
                                with guidance throughout the class.
                            </p>
                        </div>

                        <div class="journey-item">
                            <span class="journey-number">04</span>

                            <h3>Finish &amp; Enjoy</h3>

                            <p>
                                Complete the finishing touches,
                                ask questions and enjoy what you created.
                            </p>
                        </div>

                    </div>

                </section>

                <!-- CLASS EXPERIENCE -->
                <section class="class-included-section">

                    <div class="class-section-heading center">

                        <p>EVERYTHING YOU NEED</p>

                        <h2>Class Experience</h2>

                        <span>
                            Designed to make learning enjoyable,
                            practical and memorable.
                        </span>

                    </div>

                    <div class="class-included-grid">

                        <div class="included-card">

                            <span>♨</span>

                            <h3>Hands-On Learning</h3>

                            <p>
                                Learn by doing with guidance
                                throughout the entire class.
                            </p>

                        </div>

                        <div class="included-card">

                            <span>♡</span>

                            <h3>Friendly Environment</h3>

                            <p>
                                Enjoy a relaxed, comfortable and
                                welcoming learning experience.
                            </p>

                        </div>

                        <div class="included-card">

                            <span>✦</span>

                            <h3>Practical Skills</h3>

                            <p>
                                Take home useful techniques
                                that you can practise again.
                            </p>

                        </div>

                    </div>

                </section>

                <!-- FINAL CTA -->
                <section class="class-final-cta">

                    <div>
                        <p>READY TO START?</p>

                        <h2>
                            Bake something special with us.
                        </h2>

                        <span>
                            Have a question about this class?
                            Contact Chef Kecik for availability
                            and more information.
                        </span>
                    </div>

                    <a
                        href="#"
                        target="_blank"
                        rel="noopener noreferrer"
                        id="classBottomWhatsapp"
                    >
                        Enquire Now
                        <span>→</span>
                    </a>

                </section>

            </div>

        </section>

    </main>

    <!-- FOOTER -->
    <div id="footer"></div>

    <!-- ORIGINAL SHARED JAVASCRIPT -->
    <script src="{{ asset('script.js') }}"></script>

    <!-- LARAVEL BAKING CLASS INTERACTION -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const overview = document.getElementById('bakingOverview');
            const detailView = document.getElementById('classDetailView');

            const buttons = document.querySelectorAll(
                '[data-dynamic-class]'
            );

            buttons.forEach(function (button) {

                button.addEventListener('click', function (event) {

                    event.preventDefault();

                    const info = button.dataset;

                    const detailImage =
                        document.getElementById('classDetailImage');

                    if (info.image) {
                        detailImage.src = info.image;
                        detailImage.style.display = '';
                    } else {
                        detailImage.removeAttribute('src');
                        detailImage.style.display = 'none';
                    }

                    detailImage.alt = info.title;

                    document.getElementById(
                        'classDetailNumber'
                    ).textContent = info.number;

                    document.getElementById(
                        'classDetailTitle'
                    ).textContent = info.title;

                    document.getElementById(
                        'classDetailIntro'
                    ).textContent =
                        info.description || 'More information coming soon.';

                    document.getElementById(
                        'classDetailDuration'
                    ).textContent = info.price;

                    document.getElementById(
                        'classDetailLevel'
                    ).textContent = info.slots + ' slots available';

                    document.getElementById(
                        'classDetailSchedule'
                    ).textContent = info.date;

                    // WhatsApp enquiry link
                    const message =
                        "Hi Chef Kecik, I'm interested in the " +
                        info.title +
                        " baking class. May I know more details?";

                    const whatsappUrl =
                        'https://wa.me/60122413678?text=' +
                        encodeURIComponent(message);

                    document.getElementById(
                        'classWhatsappButton'
                    ).href = whatsappUrl;

                    document.getElementById(
                        'classBottomWhatsapp'
                    ).href = whatsappUrl;

                    // Open selected baking class
                    overview.style.display = 'none';
                    detailView.style.display = 'block';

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
