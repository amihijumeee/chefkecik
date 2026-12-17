<x-filament-widgets::widget>

    <div class="ck-dashboard-panels">

        <!-- RECENT BOOKINGS -->
        <section class="ck-dashboard-panel">

            <div class="ck-panel-heading">

                <h3>Recent Bookings</h3>

                <a href="{{ url('/admin/bookings') }}">
                    View All →
                </a>

            </div>

            <div class="ck-table-scroll">

                <table class="ck-bookings-table">

                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Event Type</th>
                            <th>Received</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse ($recentBookings as $booking)

                            <tr>

                                <td>
                                    {{ $booking->customer_name ?: 'Customer' }}
                                </td>

                                <td>
                                    {{ $booking->event_type ?: 'Enquiry' }}
                                </td>

                                <td>
                                    {{ $booking->created_at?->format('d M Y') ?? '—' }}
                                </td>

                                <td>
                                    @php
                                        $status = strtolower(
                                            (string) $booking->status
                                        );
                                    @endphp

                                    <span class="ck-status ck-status-{{ in_array($status, ['pending', 'confirmed', 'declined', 'cancelled']) ? $status : 'other' }}">
                                        {{ ucfirst($status ?: 'Unknown') }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="ck-empty">
                                    No customer bookings yet.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

        <!-- UPCOMING BAKING CLASSES -->
        <section class="ck-dashboard-panel">

            <div class="ck-panel-heading">

                <h3>Upcoming Baking Classes</h3>

                <a href="{{ url('/admin/baking-classes') }}">
                    View All →
                </a>

            </div>

            <div class="ck-upcoming-list">

                @forelse ($upcomingClasses as $class)

                    <div class="ck-upcoming-item">

                        @if ($class->image_path)

                            <img
                                src="{{ asset('storage/' . $class->image_path) }}"
                                alt="{{ $class->title }}"
                                class="ck-upcoming-image"
                            >

                        @else

                            <div class="ck-upcoming-placeholder">
                                CK
                            </div>

                        @endif

                        <div class="ck-upcoming-info">

                            <h4>{{ $class->title }}</h4>

                            <p>
                                {{ $class->class_date?->format('d M Y') ?? 'Date TBA' }}
                            </p>

                            <span>
                                {{ $class->available_slots }} slots available
                            </span>

                        </div>

                        <div class="ck-upcoming-price">

                            RM {{ number_format((float) $class->price, 2) }}

                        </div>

                    </div>

                @empty

                    <p class="ck-empty">
                        No upcoming baking classes scheduled.
                    </p>

                @endforelse

            </div>

        </section>

    </div>

</x-filament-widgets::widget>
