<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class EventEnquiryController extends Controller
{
    public function create(): View
    {
        return view('chefkecik.event-enquiry');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:40'],
            'event_type' => [
                'required',
                Rule::in([
                    'birthday',
                    'private_event',
                    'workshop',
                    'corporate',
                    'gathering',
                    'others',
                ]),
            ],
            'event_date' => ['required', 'date', 'after_or_equal:today'],
            'event_time' => ['required', 'date_format:H:i'],
            'number_of_guests' => ['required', 'integer', 'between:1,500'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        Booking::create([
            ...$validated,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('event-enquiry.create')
            ->with(
                'success',
                'Your enquiry has been submitted. Our team will review it.'
            );
    }
}