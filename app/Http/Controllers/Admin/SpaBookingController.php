<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\SpaBookingConfirmed;
use App\Mail\SpaBookingReceived;
use App\Models\SpaBooking;
use App\Models\SpaService;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class SpaBookingController extends Controller
{
    public function index(Request $request)
    {
        $query = SpaBooking::with('spaService');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('service_id')) {
            $query->where('spa_service_id', $request->service_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('booking_reference', 'like', "%{$search}%");
            });
        }

        if ($request->filled('date') && strtotime((string) $request->date)) {
            $query->whereDate('booking_date', $request->date);
        }

        $bookings = $query->latest()->paginate(20)->withQueryString();

        $stats = [
            'total' => SpaBooking::count(),
            'pending' => SpaBooking::pending()->count(),
            'confirmed' => SpaBooking::confirmed()->count(),
            'upcoming' => SpaBooking::upcoming()->count(),
            'total_revenue' => SpaBooking::whereIn('status', ['confirmed', 'completed'])
                ->where('payment_status', 'paid')
                ->sum('total_price'),
        ];

        return Inertia::render('Admin/Spa/Bookings/Index', [
            'bookings' => $bookings,
            'services' => SpaService::active()->get(),
            'stats' => $stats,
            'filters' => $request->only(['status', 'service_id', 'search', 'date']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/Spa/Bookings/Create', [
            'services' => $this->servicesForForm(),
            'paymentStatuses' => SpaBooking::PAYMENT_STATUSES,
            'paymentMethods' => SpaBooking::PAYMENT_METHODS,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'spa_service_id' => ['required', Rule::exists('spa_services', 'id')->where('is_active', true)],
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'booking_date' => 'required|date_format:Y-m-d|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'guests' => 'required|integer|min:1|max:50',
            'notes' => 'nullable|string|max:5000',
            'special_requests' => 'nullable|string|max:5000',
            'status' => ['nullable', Rule::in([SpaBooking::STATUS_PENDING, SpaBooking::STATUS_CONFIRMED])],
            'payment_status' => ['nullable', Rule::in(SpaBooking::PAYMENT_STATUSES)],
            'payment_method' => ['nullable', Rule::in(SpaBooking::PAYMENT_METHODS)],
        ]);

        $service = SpaService::findOrFail($validated['spa_service_id']);
        $this->assertGuestsFit($service, (int) $validated['guests']);

        // End time and price always come from the service, never from the client
        $validated['end_time'] = $service->endTimeFor($validated['start_time']);
        $validated['total_price'] = $service->priceFor((int) $validated['guests']);
        $validated['payment_status'] = $validated['payment_status'] ?? SpaBooking::PAYMENT_UNPAID;
        $status = $validated['status'] ?? SpaBooking::STATUS_PENDING;
        unset($validated['status']);

        $this->assertNotInPast($validated['booking_date'], $validated['start_time']);

        $booking = DB::transaction(function () use ($service, $validated, $status) {
            $service = SpaService::whereKey($service->id)->lockForUpdate()->firstOrFail();
            $this->assertAvailable($service, $validated['booking_date'], $validated['start_time'], $validated['end_time']);

            $booking = new SpaBooking($validated);
            $booking->applyStatus($status);
            $booking->save();

            return $booking;
        });

        $booking->load('spaService');

        NotificationService::notifyGuest($booking->email, $booking->status === SpaBooking::STATUS_CONFIRMED
            ? new SpaBookingConfirmed($booking)
            : new SpaBookingReceived($booking));

        return redirect()->route('admin.spa.bookings.show', $booking)
            ->with('success', __('Spa booking created successfully.'));
    }

    public function show(SpaBooking $booking)
    {
        return Inertia::render('Admin/Spa/Bookings/Show', [
            'booking' => $booking->load('spaService'),
            'services' => $this->servicesForForm($booking->spa_service_id),
            'allowedTransitions' => $booking->allowedTransitions(),
            'statuses' => SpaBooking::statuses(),
            'paymentStatuses' => SpaBooking::PAYMENT_STATUSES,
            'paymentMethods' => SpaBooking::PAYMENT_METHODS,
        ]);
    }

    public function update(Request $request, SpaBooking $booking)
    {
        $validated = $request->validate([
            'spa_service_id' => 'sometimes|required|exists:spa_services,id',
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'booking_date' => 'sometimes|required|date_format:Y-m-d',
            'start_time' => 'sometimes|required|date_format:H:i',
            'guests' => 'sometimes|required|integer|min:1|max:50',
            'notes' => 'nullable|string|max:5000',
            'special_requests' => 'nullable|string|max:5000',
            'status' => ['sometimes', 'required', Rule::in(SpaBooking::statuses())],
            'cancellation_reason' => 'nullable|string|max:255',
            'payment_status' => ['nullable', Rule::in(SpaBooking::PAYMENT_STATUSES)],
            'payment_method' => ['nullable', Rule::in(SpaBooking::PAYMENT_METHODS)],
        ]);

        $from = $booking->status;
        $status = $validated['status'] ?? $from;
        unset($validated['status']);

        if ($status !== $from) {
            $booking->ensureCanTransitionTo($status);
        }

        $booking->fill($validated);
        $service = SpaService::findOrFail($booking->spa_service_id);
        $this->assertGuestsFit($service, (int) $booking->guests);

        $slotChanged = $booking->isDirty(['spa_service_id', 'booking_date', 'start_time', 'guests']);
        $reactivating = ! SpaBooking::statusOccupiesSlot($from) && SpaBooking::statusOccupiesSlot($status);

        if ($slotChanged) {
            $booking->end_time = $service->endTimeFor($booking->start_time);
            $booking->total_price = $service->priceFor((int) $booking->guests);
        }

        DB::transaction(function () use ($booking, $service, $status, $from, $slotChanged, $reactivating) {
            if (($slotChanged || $reactivating) && SpaBooking::statusOccupiesSlot($status)) {
                $service = SpaService::whereKey($service->id)->lockForUpdate()->firstOrFail();
                $this->assertAvailable($service, $booking->booking_date, $booking->start_time, $booking->end_time, $booking->id);
            }

            if ($status !== $from) {
                $booking->applyStatus($status, $status === SpaBooking::STATUS_CANCELLED ? $booking->cancellation_reason : null);
            }

            $booking->save();
        });

        if ($status !== $from && $status === SpaBooking::STATUS_CONFIRMED) {
            NotificationService::notifyGuest($booking->email, new SpaBookingConfirmed($booking->load('spaService')));
        }

        return back()->with('success', __('Spa booking updated successfully.'));
    }

    public function confirm(SpaBooking $booking)
    {
        return $this->transitionResponse($booking, SpaBooking::STATUS_CONFIRMED, __('Booking confirmed successfully.'));
    }

    public function cancel(Request $request, SpaBooking $booking)
    {
        $request->validate(['cancellation_reason' => 'nullable|string|max:255']);

        return $this->transitionResponse($booking, SpaBooking::STATUS_CANCELLED, __('Booking cancelled successfully.'), $request->cancellation_reason);
    }

    public function destroy(SpaBooking $booking)
    {
        $booking->delete();

        return redirect()->route('admin.spa.bookings.index')
            ->with('success', __('Spa booking deleted successfully.'));
    }

    public function calendar(Request $request)
    {
        $month = $request->filled('month') && preg_match('/^\d{4}-\d{2}$/', (string) $request->month)
            ? Carbon::createFromFormat('!Y-m', $request->month)
            : now()->startOfMonth();
        $start = $month->copy()->startOfMonth();
        $end = $month->copy()->endOfMonth();

        $bookings = SpaBooking::with('spaService')
            ->whereNotIn('status', SpaBooking::NON_OCCUPYING_STATUSES)
            ->whereDate('booking_date', '>=', $start->toDateString())
            ->whereDate('booking_date', '<=', $end->toDateString())
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->get()
            ->map(fn (SpaBooking $booking) => [
                'id' => $booking->id,
                'booking_reference' => $booking->booking_reference,
                'name' => $booking->name,
                'service' => $booking->spaService?->getTranslation('name', 'en') ?? 'Unknown',
                'spa_service_id' => $booking->spa_service_id,
                'date' => $booking->booking_date->format('Y-m-d'),
                'start_time' => substr((string) $booking->start_time, 0, 5),
                'end_time' => substr((string) $booking->end_time, 0, 5),
                'guests' => $booking->guests,
                'status' => $booking->status,
            ]);

        return Inertia::render('Admin/Spa/Bookings/Calendar', [
            'bookings' => $bookings,
            'services' => SpaService::active()->orderBy('sort_order')->get(['id', 'name', 'slug']),
            'month' => $start->format('Y-m'),
        ]);
    }

    protected function transitionResponse(SpaBooking $booking, string $status, string $success, ?string $reason = null)
    {
        try {
            $booking->ensureCanTransitionTo($status);
            $from = $booking->status;

            DB::transaction(function () use ($booking, $status, $from, $reason) {
                if (! SpaBooking::statusOccupiesSlot($from) && SpaBooking::statusOccupiesSlot($status)) {
                    $service = SpaService::whereKey($booking->spa_service_id)->lockForUpdate()->firstOrFail();
                    $this->assertAvailable($service, $booking->booking_date, $booking->start_time, $booking->end_time, $booking->id);
                }

                $booking->applyStatus($status, $reason);
                $booking->save();
            });
        } catch (ValidationException $e) {
            return back()
                ->with('error', collect($e->errors())->flatten()->first())
                ->withErrors($e->errors());
        }

        if ($status === SpaBooking::STATUS_CONFIRMED) {
            NotificationService::notifyGuest($booking->email, new SpaBookingConfirmed($booking->load('spaService')));
        }

        return back()->with('success', $success);
    }

    protected function assertAvailable(SpaService $service, $date, string $start, string $end, ?int $excludeBookingId = null): void
    {
        $problem = $service->availabilityProblem($date, substr($start, 0, 5), substr($end, 0, 5), $excludeBookingId);

        if ($problem === null) {
            return;
        }

        throw ValidationException::withMessages(['start_time' => match ($problem) {
            'blocked' => 'The spa is closed on this date.',
            'full' => 'This time is fully booked for the selected service.',
            default => 'The selected time is outside the opening hours of this service.',
        }]);
    }

    protected function assertGuestsFit(SpaService $service, int $guests): void
    {
        if ($service->max_guests && $guests > $service->max_guests) {
            throw ValidationException::withMessages([
                'guests' => 'This service allows at most '.$service->max_guests.' guest(s).',
            ]);
        }
    }

    protected function assertNotInPast(string $date, string $start): void
    {
        if (Carbon::parse($date.' '.$start)->lt(now())) {
            throw ValidationException::withMessages(['start_time' => 'The selected time has already passed.']);
        }
    }

    protected function servicesForForm(?int $includeServiceId = null)
    {
        return SpaService::query()
            ->where(fn ($query) => $query->where('is_active', true)->when($includeServiceId, fn ($q) => $q->orWhere('id', $includeServiceId)))
            ->orderBy('sort_order')->with('availability')->get()
            ->map(fn (SpaService $service) => [
                'id' => $service->id,
                'name' => $service->getTranslation('name', 'en'),
                'duration_minutes' => (int) $service->duration_minutes,
                'price' => (float) $service->price,
                'discounted_price' => $service->discounted_price === null ? null : (float) $service->discounted_price,
                'effective_price' => $service->effective_price,
                'max_guests' => (int) $service->max_guests,
                'availability' => $service->availability->map(fn ($day) => [
                    'day_of_week' => (int) $day->day_of_week,
                    'open_time' => substr((string) $day->open_time, 0, 5),
                    'close_time' => substr((string) $day->close_time, 0, 5),
                    'is_available' => (bool) $day->is_available,
                ])->values(),
            ]);
    }
}
