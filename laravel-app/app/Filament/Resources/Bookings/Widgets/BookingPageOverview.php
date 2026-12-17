<?php

namespace App\Filament\Resources\Bookings\Widgets;

use App\Models\Booking;
use Filament\Widgets\Widget;

class BookingPageOverview extends Widget
{
    protected string $view = 'chef-kecik-booking-manager';

    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        return [
            'totalBookings' => Booking::query()
                ->count(),

            'pendingBookings' => Booking::query()
                ->where('status', 'pending')
                ->count(),

            'confirmedBookings' => Booking::query()
                ->where('status', 'confirmed')
                ->count(),

            'upcomingEvents' => Booking::query()
                ->where('status', 'confirmed')
                ->whereBetween('event_date', [
                    today()->toDateString(),
                    today()->addDays(30)->toDateString(),
                ])
                ->count(),
        ];
    }
}
