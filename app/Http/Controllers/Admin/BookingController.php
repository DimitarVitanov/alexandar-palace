<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Room;
use App\Rules\MaxStayLength;
use App\Services\RoomBookingService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['room', 'roomUnit']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('room_id')) {
            $query->where('room_id', $request->room_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('passport_id', 'like', "%{$search}%")
                  ->orWhere('booking_reference', 'like', "%{$search}%");
            });
        }

        if ($request->filled('date_from') && strtotime((string) $request->date_from)) {
            $query->whereDate('check_in', '>=', $request->date_from);
        }

        if ($request->filled('date_to') && strtotime((string) $request->date_to)) {
            $query->whereDate('check_out', '<=', $request->date_to);
        }

        $bookings = $query->latest()->paginate(20)->withQueryString();

        $stats = [
            'total' => Booking::count(),
            'pending' => Booking::pending()->count(),
            'confirmed' => Booking::confirmed()->count(),
            'upcoming' => Booking::upcoming()->count(),
            'current_guests' => Booking::currentGuests()->count(),
            'total_revenue' => Booking::whereIn('status', ['confirmed', 'checked_in', 'checked_out'])
                ->where('payment_status', 'paid')
                ->sum('total_price'),
        ];

        return Inertia::render('Admin/Bookings/Index', [
            'bookings' => $bookings,
            'rooms' => Room::active()->get(),
            'stats' => $stats,
            'filters' => $request->only(['status', 'payment_status', 'room_id', 'search', 'date_from', 'date_to']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Bookings/Create', [
            'rooms' => Room::active()->orderBy('sort_order')->get(),
            'paymentMethods' => Booking::PAYMENT_METHODS,
        ]);
    }

    public function store(Request $request, RoomBookingService $bookings)
    {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'rooms_count' => 'required|integer|min:1|max:100',
            'name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'passport_id' => 'nullable|string|max:100',
            'check_in' => 'required|date_format:Y-m-d|after_or_equal:today',
            'check_out' => ['required', 'date_format:Y-m-d', 'after:check_in', new MaxStayLength(maxNights: Room::MAX_QUERY_NIGHTS)],
            'adults' => 'required|integer|min:1|max:500',
            'children' => 'nullable|integer|min:0|max:500',
            'total_price' => 'nullable|numeric|min:0',
            'deposit_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:5000',
            'special_requests' => 'nullable|string|max:5000',
            'status' => ['nullable', Rule::in([Booking::STATUS_PENDING, Booking::STATUS_CONFIRMED])],
            'payment_status' => ['nullable', Rule::in(Booking::PAYMENT_STATUSES)],
            'payment_method' => ['nullable', Rule::in(Booking::PAYMENT_METHODS)],
        ]);

        $room = Room::findOrFail($validated['room_id']);
        $this->assertGuestsFit($room, (int) $validated['adults'], (int) ($validated['children'] ?? 0), (int) $validated['rooms_count']);

        $validated['children'] = $validated['children'] ?? 0;
        $validated['status'] = $validated['status'] ?? Booking::STATUS_PENDING;
        $validated['payment_status'] = $validated['payment_status'] ?? Booking::PAYMENT_UNPAID;
        $validated['locale'] = $validated['locale'] ?? 'en';

        // Admins may book inactive room types too; availability is re-checked under a lock.
        $booking = $bookings->create($validated, activeRoomOnly: false);

        if ($booking->status === Booking::STATUS_CONFIRMED) {
            $bookings->notifyStatusChange($booking, Booking::STATUS_PENDING);
        }

        return redirect()->route('admin.bookings.show', $booking)
            ->with('success', __('Booking created successfully.'));
    }

    /**
     * Price of a stay for the booking forms (date prices included). Unlike the public
     * availability endpoint it also answers for inactive rooms and past dates.
     */
    public function quote(Request $request, Room $room)
    {
        $validated = $request->validate([
            'check_in' => 'required|date_format:Y-m-d',
            'check_out' => ['required', 'date_format:Y-m-d', 'after:check_in', new MaxStayLength(maxNights: Room::MAX_QUERY_NIGHTS)],
            'rooms_count' => 'nullable|integer|min:1|max:100',
        ]);

        return response()->json($room->quoteFor($validated['check_in'], $validated['check_out'], (int) ($validated['rooms_count'] ?? 1)));
    }

    public function show(Booking $booking)
    {
        return Inertia::render('Admin/Bookings/Show', [
            'booking' => $booking->load(['room', 'roomUnit']),
            'rooms' => Room::orderBy('sort_order')->get(['id', 'name', 'slug', 'price_per_night', 'discounted_price', 'max_guests', 'quantity', 'is_active']),
            'allowedTransitions' => $booking->allowedTransitions(),
            'statuses' => Booking::statuses(),
            'paymentStatuses' => Booking::PAYMENT_STATUSES,
            'paymentMethods' => Booking::PAYMENT_METHODS,
        ]);
    }

    public function update(Request $request, Booking $booking, RoomBookingService $bookings)
    {
        $validated = $request->validate([
            'room_id' => 'sometimes|required|exists:rooms,id',
            'rooms_count' => 'sometimes|required|integer|min:1|max:100',
            'name' => 'sometimes|required|string|max:255',
            'last_name' => 'sometimes|nullable|string|max:255',
            'email' => 'sometimes|required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'passport_id' => 'nullable|string|max:100',
            'check_in' => 'sometimes|required|date_format:Y-m-d',
            'check_out' => 'sometimes|required|date_format:Y-m-d',
            'adults' => 'sometimes|required|integer|min:1|max:500',
            'children' => 'nullable|integer|min:0|max:500',
            'total_price' => 'nullable|numeric|min:0',
            'deposit_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:5000',
            'special_requests' => 'nullable|string|max:5000',
            'status' => ['sometimes', 'required', Rule::in(Booking::statuses())],
            'cancellation_reason' => 'nullable|string|max:255',
            'payment_status' => ['nullable', Rule::in(Booking::PAYMENT_STATUSES)],
            'payment_method' => ['nullable', Rule::in(Booking::PAYMENT_METHODS)],
        ]);

        if (array_key_exists('children', $validated) && $validated['children'] === null) {
            $validated['children'] = 0;
        }

        $room = Room::find($validated['room_id'] ?? $booking->room_id);

        if ($room) {
            $this->assertGuestsFit(
                $room,
                (int) ($validated['adults'] ?? $booking->adults),
                (int) ($validated['children'] ?? $booking->children),
                (int) ($validated['rooms_count'] ?? $booking->rooms_count)
            );
        }

        $bookings->update($booking, $validated);

        return back()->with('success', __('Booking updated successfully.'));
    }

    public function confirm(Booking $booking, RoomBookingService $bookings)
    {
        return $this->transition($bookings, $booking, Booking::STATUS_CONFIRMED, __('Booking confirmed successfully.'));
    }

    public function cancel(Request $request, Booking $booking, RoomBookingService $bookings)
    {
        $request->validate(['cancellation_reason' => 'nullable|string|max:255']);

        return $this->transition($bookings, $booking, Booking::STATUS_CANCELLED, __('Booking cancelled successfully.'), $request->cancellation_reason);
    }

    public function checkIn(Booking $booking, RoomBookingService $bookings)
    {
        return $this->transition($bookings, $booking, Booking::STATUS_CHECKED_IN, __('Guest checked in successfully.'));
    }

    public function checkOut(Booking $booking, RoomBookingService $bookings)
    {
        return $this->transition($bookings, $booking, Booking::STATUS_CHECKED_OUT, __('Guest checked out successfully.'));
    }

    /**
     * Run a status change; invalid moves come back as a flash error plus a "status" validation error.
     */
    protected function transition(RoomBookingService $bookings, Booking $booking, string $status, string $success, ?string $reason = null)
    {
        try {
            $bookings->transition($booking, $status, $reason);
        } catch (ValidationException $e) {
            return back()
                ->with('error', collect($e->errors())->flatten()->first())
                ->withErrors($e->errors());
        }

        return back()->with('success', $success);
    }

    protected function assertGuestsFit(Room $room, int $adults, int $children, int $roomsCount): void
    {
        if ($adults < $roomsCount) {
            throw ValidationException::withMessages(['adults' => 'Each room needs at least one adult.']);
        }

        $maxGuests = (int) $room->max_guests * max(1, $roomsCount);

        if ($room->max_guests && $adults + $children > $maxGuests) {
            throw ValidationException::withMessages([
                'adults' => 'The selected rooms accommodate a maximum of ' . $maxGuests . ' guests.',
            ]);
        }
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('admin.bookings.index')
            ->with('success', __('Booking deleted successfully.'));
    }

    public function calendar()
    {
        $bookings = Booking::with(['room', 'roomUnit'])
            ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
            ->orderBy('check_in')
            ->get()
            ->map(function ($booking) {
                return [
                    'id' => $booking->id,
                    'name' => $booking->name,
                    'room_id' => $booking->room_id,
                    'rooms_count' => $booking->rooms_count,
                    'room' => $booking->room,
                    'room_unit' => $booking->roomUnit,
                    'check_in' => $booking->check_in->format('Y-m-d'),
                    'check_out' => $booking->check_out->format('Y-m-d'),
                    'status' => $booking->status,
                    'booking_reference' => $booking->booking_reference,
                ];
            });

        return Inertia::render('Admin/Bookings/Calendar', [
            'bookings' => $bookings,
            'rooms' => Room::active()->get(),
        ]);
    }
}
