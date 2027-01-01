<?php

namespace App\Http\Controllers;

use App\Services\SeoService;
use App\Mail\BookingAdminNotification;
use App\Mail\BookingRequestReceived;
use App\Models\Booking;
use App\Models\Room;
use App\Rules\MaxStayLength;
use App\Services\NotificationService;
use App\Services\RoomBookingService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        $rooms = Room::active()->orderBy('sort_order')->get();
        $selectedRoomId = $rooms->firstWhere('slug', $request->query('room'))?->id;

        return Inertia::render('Booking', [
            'rooms' => $rooms,
            'selectedRoomId' => $selectedRoomId,
            'bookingDefaults' => [
                'check_in' => $request->query('check_in', ''),
                'check_out' => $request->query('check_out', ''),
                'adults' => max(1, (int) $request->query('adults', 1)),
                'children' => max(0, (int) $request->query('children', 0)),
            ],
            'seo' => app(SeoService::class)->forPage('booking'),
        ]);
    }

    public function store(Request $request, RoomBookingService $bookings)
    {
        abort_unless(config('booking.online'), 404);

        $validated = $request->validate([
            'room_id' => ['required', 'integer', Rule::exists('rooms', 'id')->where('is_active', true)],
            'rooms_count' => 'required|integer|min:1|max:100',
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'passport_id' => 'required|string|max:100',
            'check_in' => 'required|date_format:Y-m-d|after_or_equal:today',
            'check_out' => ['required', 'date_format:Y-m-d', 'after:check_in', new MaxStayLength()],
            'adults' => 'required|integer|min:1|max:100',
            'children' => 'required|integer|min:0|max:100',
            'special_requests' => 'nullable|string|max:5000',
        ]);

        $room = Room::active()->findOrFail($validated['room_id']);
        $roomsCount = (int) $validated['rooms_count'];
        $totalGuests = $validated['adults'] + $validated['children'];

        if ($validated['adults'] < $roomsCount) {
            throw ValidationException::withMessages([
                'adults' => 'Each room needs at least one adult (' . $roomsCount . ' room(s) requested).',
            ]);
        }

        if ($totalGuests > $room->max_guests * $roomsCount) {
            throw ValidationException::withMessages([
                'adults' => 'The selected rooms accommodate a maximum of ' . ($room->max_guests * $roomsCount) . ' guests.',
            ]);
        }

        // Availability is re-checked inside a locked transaction; the price is computed server-side.
        $booking = $bookings->create([
            ...$validated,
            'locale' => app()->getLocale(),
            'status' => Booking::STATUS_PENDING,
            'total_price' => null,
        ], activeRoomOnly: true, errorField: 'check_in');

        $booking->load('room');

        // Send confirmation email to guest
        NotificationService::notifyGuest($booking->email, new BookingRequestReceived($booking, $booking->locale));

        // Send notification to admins (using booking_admin_notification template recipients)
        NotificationService::notifyAdmins(new BookingAdminNotification($booking), 'booking_admin_notification');

        return back()->with('success', __('Thank you for your booking request. We will confirm shortly.'));
    }

    public function checkAvailability(Request $request, Room $room)
    {
        if (! $room->is_active) {
            abort(404);
        }

        if (! $request->filled('check_in') || ! $request->filled('check_out')) {
            return response()->json(['available' => false, 'available_rooms' => 0, 'message' => 'Dates are required']);
        }

        $validated = $request->validate([
            'check_in' => 'required|date_format:Y-m-d|after_or_equal:today',
            'check_out' => ['required', 'date_format:Y-m-d', 'after:check_in', new MaxStayLength()],
            'rooms_count' => 'nullable|integer|min:1|max:100',
        ]);

        $checkIn = $validated['check_in'];
        $checkOut = $validated['check_out'];
        $roomsCount = (int) ($validated['rooms_count'] ?? 1);

        $room->load('inventories');

        $availableRooms = $room->getAvailableUnits($checkIn, $checkOut);
        $isAvailable = $availableRooms >= $roomsCount;
        $locale = app()->getLocale();

        if ($isAvailable) {
            $message = $locale === 'mk'
                ? 'Достапни соби: ' . $availableRooms
                : $availableRooms . ' room(s) available';
        } elseif ($availableRooms > 0) {
            $message = $locale === 'mk'
                ? 'Само ' . $availableRooms . ' соба(и) се достапни за избраните датуми.'
                : 'Only ' . $availableRooms . ' room(s) available for the selected dates.';
        } else {
            $message = $locale === 'mk'
                ? 'Не е достапно за избраните датуми'
                : 'Not available for selected dates';
        }

        // Price of the stay: nights with their own price (Admin -> Room prices) are charged that price.
        $quote = $room->quoteFor($checkIn, $checkOut, $roomsCount);

        return response()->json([
            'available' => $isAvailable,
            'available_rooms' => $availableRooms,
            'requested_rooms' => $roomsCount,
            'message' => $message,
            'nights' => $quote['nights'],
            'total_price' => $quote['total_price'],
            'rate_min' => $quote['rate_min'],
            'rate_max' => $quote['rate_max'],
            'nightly_rates' => $quote['nightly_rates'],
        ]);
    }
}
