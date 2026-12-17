<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Enquiry | Chef Kecik</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('chefkecik-site/style.css') }}">

    <style>
        .ck-enquiry-page {
            background: #fbf8f4;
            padding: 85px 20px 110px;
            min-height: 80vh;
            font-family: 'DM Sans', sans-serif;
            color: #39291f;
        }

        .ck-enquiry-container {
            max-width: 760px;
            margin: auto;
        }

        .ck-enquiry-heading {
            text-align: center;
            margin-bottom: 36px;
        }

        .ck-enquiry-heading span {
            color: #b7794e;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2.5px;
        }

        .ck-enquiry-heading h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(34px, 5vw, 52px);
            margin: 12px 0;
        }

        .ck-enquiry-heading p {
            color: #806b5f;
            line-height: 1.7;
        }

        .ck-enquiry-form {
            padding: 36px;
            background: #fff;
            border: 1px solid #e8ddd2;
            border-radius: 20px;
        }

        .ck-enquiry-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .ck-enquiry-field {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .ck-enquiry-field.full {
            grid-column: 1 / -1;
        }

        .ck-enquiry-field label {
            font-size: 13px;
            font-weight: 600;
        }

        .ck-enquiry-field input,
        .ck-enquiry-field select,
        .ck-enquiry-field textarea {
            width: 100%;
            padding: 13px 14px;
            background: #fffdfa;
            border: 1px solid #ddd0c3;
            border-radius: 9px;
            font: inherit;
            font-size: 14px;
            color: #39291f;
            box-sizing: border-box;
        }

        .ck-enquiry-field textarea {
            min-height: 115px;
            resize: vertical;
        }

        .ck-enquiry-submit {
            width: 100%;
            margin-top: 25px;
            padding: 15px;
            background: #6c4630;
            color: #fff;
            border: 0;
            border-radius: 9px;
            font: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        .ck-enquiry-notice {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 9px;
            background: #eff8ef;
            color: #24542b;
        }

        .ck-enquiry-error {
            color: #b42318;
            font-size: 12px;
        }

        .ck-enquiry-back {
            display: inline-block;
            margin-bottom: 24px;
            color: #9f6844;
            text-decoration: none;
        }

        @media (max-width: 600px) {
            .ck-enquiry-grid {
                grid-template-columns: 1fr;
            }

            .ck-enquiry-form {
                padding: 22px;
            }
        }
    </style>
    
    <link rel="stylesheet" href="/chefkecik-site/site-mobile.css?v=1">
</head>

<body>

@include('chefkecik.partials.navbar')

<main class="ck-enquiry-page">
    <div class="ck-enquiry-container">

        <a href="/events-preview" class="ck-enquiry-back">
            &larr; Back to Events
        </a>

        <div class="ck-enquiry-heading">
            <span>CHEF KECIK EVENTS & PARTIES</span>
            <h1>Plan Your Event With Us</h1>
            <p>
                Tell us what you have in mind.
                Our team will review your enquiry and get back to you.
            </p>
        </div>

        @if (session('success'))
            <div class="ck-enquiry-notice" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="ck-enquiry-error" role="alert" style="margin-bottom:20px;">
                Please check the highlighted information below.
            </div>
        @endif

        <form method="POST" action="{{ route('event-enquiry.store') }}"
              class="ck-enquiry-form">

            @csrf

            <div class="ck-enquiry-grid">

                <div class="ck-enquiry-field">
                    <label for="customer_name">Full Name *</label>
                    <input id="customer_name" type="text"
                           name="customer_name"
                           value="{{ old('customer_name') }}" required>
                    @error('customer_name')
                        <small class="ck-enquiry-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="ck-enquiry-field">
                    <label for="customer_email">Email Address *</label>
                    <input id="customer_email" type="email"
                           name="customer_email"
                           value="{{ old('customer_email') }}" required>
                    @error('customer_email')
                        <small class="ck-enquiry-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="ck-enquiry-field">
                    <label for="customer_phone">Phone Number *</label>
                    <input id="customer_phone" type="tel"
                           name="customer_phone"
                           value="{{ old('customer_phone') }}" required>
                    @error('customer_phone')
                        <small class="ck-enquiry-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="ck-enquiry-field">
                    <label for="event_type">Event Type *</label>
                    <select id="event_type" name="event_type" required>
                        <option value="">Select an event</option>
                        @foreach ([
                            'birthday' => 'Birthday Party',
                            'private_event' => 'Private Event',
                            'workshop' => 'Workshop',
                            'corporate' => 'Corporate Event',
                            'gathering' => 'Family Gathering',
                            'others' => 'Others',
                        ] as $value => $label)
                            <option value="{{ $value }}"
                                @selected(old('event_type') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('event_type')
                        <small class="ck-enquiry-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="ck-enquiry-field">
                    <label for="event_date">Preferred Date *</label>
                    <input id="event_date" type="date"
                           name="event_date"
                           min="{{ today()->toDateString() }}"
                           value="{{ old('event_date') }}" required>
                    @error('event_date')
                        <small class="ck-enquiry-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="ck-enquiry-field">
                    <label for="event_time">Preferred Time *</label>
                    <input id="event_time" type="time"
                           name="event_time"
                           value="{{ old('event_time') }}" required>
                    @error('event_time')
                        <small class="ck-enquiry-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="ck-enquiry-field full">
                    <label for="number_of_guests">Number of Guests *</label>
                    <input id="number_of_guests" type="number"
                           name="number_of_guests"
                           min="1" max="500"
                           value="{{ old('number_of_guests') }}" required>
                    @error('number_of_guests')
                        <small class="ck-enquiry-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="ck-enquiry-field full">
                    <label for="message">Tell Us About Your Event</label>
                    <textarea id="message" name="message"
                              placeholder="Share your event ideas or any special requirements...">{{ old('message') }}</textarea>
                    @error('message')
                        <small class="ck-enquiry-error">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <p style="margin-top:20px;font-size:12px;color:#806b5f;">
                Submitting this form is an enquiry, not a confirmed booking.
            </p>

            <button class="ck-enquiry-submit" type="submit">
                Submit Enquiry
            </button>

        </form>

    </div>
</main>

@include('chefkecik.partials.footer')

<script src="{{ asset('chefkecik-site/script.js') }}"></script>

</body>
</html>