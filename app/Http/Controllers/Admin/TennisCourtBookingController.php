<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\TennisBookingApproved;
use App\Mail\TennisBookingCancelled;
use App\Models\CourtSetting;
use App\Models\Setting;
use App\Models\TennisCourtBooking;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class TennisCourtBookingController extends Controller
{
    public const RECIPIENTS_SETTING = 'tennis_booking_emails';

    public function index(Request $request)
    {
        $query = TennisCourtBooking::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('court_type')) {
            $query->where('court_type', $request->court_type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->filled('date') && strtotime((string) $request->date)) {
            $query->whereDate('booking_date', $request->date);
        }

        $bookings = $query->latest()->paginate(20)->withQueryString();

        $stats = [
            'total' => TennisCourtBooking::count(),
            'pending' => TennisCourtBooking::pending()->count(),
            'confirmed' => TennisCourtBooking::confirmed()->count(),
            'upcoming' => TennisCourtBooking::upcoming()->count(),
            'unread' => TennisCourtBooking::where('is_read', false)->count(),
        ];

        return Inertia::render('Admin/TennisCourtBookings/Index', [
            'bookings' => $bookings,
            'stats' => $stats,
            'filters' => $request->only(['status', 'court_type', 'search', 'date']),
            'courts' => CourtSetting::active()->ordered()->get(),
            'emailRecipients' => NotificationService::recipientsAsString(self::RECIPIENTS_SETTING),
        ]);
    }

    public function calendar(Request $request)
    {
        $date = $request->filled('date') && strtotime((string) $request->date)
            ? Carbon::parse($request->date)
            : now();
        $selectedDate = $date->copy()->startOfDay();

        $courts = CourtSetting::active()->ordered()->get();

        $bookings = TennisCourtBooking::whereDate('booking_date', $selectedDate->toDateString())
            ->whereNotIn('status', TennisCourtBooking::NON_OCCUPYING_STATUSES)
            ->orderBy('start_time')
            ->get();

        // Schedule grid per court: every booking overlapping a slot, plus used vs capacity
        $schedule = [];
        foreach ($courts as $court) {
            $courtKey = "{$court->court_type}_{$court->court_number}";
            $duration = $court->slot_duration ?: 60;
            $capacity = max(1, (int) $court->capacity);
            $courtBookings = $bookings->filter(fn ($b) => $b->court_type === $court->court_type
                && (int) $b->court_number === (int) $court->court_number);

            $slots = [];
            foreach ($court->available_slots ?? [] as $slot) {
                $from = CourtSetting::toMinutes($slot);
                $to = $from + $duration;
                $slotBookings = $courtBookings->filter(fn ($b) => CourtSetting::toMinutes($b->start_time) < $to
                    && CourtSetting::toMinutes($b->end_time) > $from)->values();
                $used = (int) $slotBookings->sum(fn ($b) => $b->units ?: 1);

                $slots[$slot] = [
                    'bookings' => $slotBookings,
                    'used' => $used,
                    'capacity' => $capacity,
                    'free' => max(0, $capacity - $used),
                ];
            }

            $schedule[$courtKey] = [
                'court' => $court,
                'blocked' => $court->isBlockedOn($selectedDate),
                'bookings_count' => $courtBookings->count(),
                'slots' => $slots,
            ];
        }

        return Inertia::render('Admin/TennisCourtBookings/Calendar', [
            'schedule' => $schedule,
            'courts' => $courts,
            'selectedDate' => $selectedDate->format('Y-m-d'),
            'bookings' => $bookings->values(),
        ]);
    }

    public function show(TennisCourtBooking $tennisCourtBooking)
    {
        // Mark as read only when the booking itself is opened
        if (! $tennisCourtBooking->is_read) {
            $tennisCourtBooking->update(['is_read' => true]);
        }

        return Inertia::render('Admin/TennisCourtBookings/Show', [
            'booking' => $tennisCourtBooking,
            'court' => $tennisCourtBooking->courtSetting(),
            'allowedTransitions' => $tennisCourtBooking->allowedTransitions(),
        ]);
    }

    public function update(Request $request, TennisCourtBooking $tennisCourtBooking)
    {
        $validated = $request->validate([
            'status' => ['sometimes', 'required', Rule::in(TennisCourtBooking::statuses())],
            'admin_notes' => 'nullable|string|max:2000',
        ]);

        if (array_key_exists('admin_notes', $validated)) {
            $tennisCourtBooking->admin_notes = $validated['admin_notes'];
        }

        $status = $validated['status'] ?? $tennisCourtBooking->status;

        if ($status === $tennisCourtBooking->status) {
            $tennisCourtBooking->save();

            return back()->with('success', 'Booking updated successfully.');
        }

        $this->changeStatus($tennisCourtBooking, $status);

        return back()->with('success', 'Booking updated successfully.');
    }

    public function confirm(TennisCourtBooking $tennisCourtBooking)
    {
        return $this->transitionResponse($tennisCourtBooking, TennisCourtBooking::STATUS_CONFIRMED,
            'Booking confirmed and notification sent to customer.');
    }

    public function cancel(TennisCourtBooking $tennisCourtBooking)
    {
        return $this->transitionResponse($tennisCourtBooking, TennisCourtBooking::STATUS_CANCELLED,
            'Booking cancelled and the customer was notified.');
    }

    public function destroy(TennisCourtBooking $tennisCourtBooking)
    {
        $tennisCourtBooking->delete();

        return redirect()->route('admin.tennis-court-bookings.index')
            ->with('success', 'Booking deleted successfully.');
    }

    public function updateRecipients(Request $request)
    {
        $validated = $request->validate([
            'emails' => 'required|string|max:2000',
        ]);

        $emails = NotificationService::normaliseEmails($validated['emails']);

        if (! $emails) {
            return back()->withErrors(['emails' => 'Enter at least one valid email address.']);
        }

        Setting::updateOrCreate(
            ['key' => self::RECIPIENTS_SETTING],
            [
                'value' => implode(', ', $emails),
                'label' => ['en' => 'Tennis Booking Emails', 'mk' => 'Е-пошта за резервации на терени'],
                'type' => 'text',
                'group' => 'notifications',
            ]
        );

        return back()->with('success', 'Email recipients updated successfully.');
    }

    protected function transitionResponse(TennisCourtBooking $booking, string $status, string $success)
    {
        try {
            $this->changeStatus($booking, $status);
        } catch (ValidationException $e) {
            return back()
                ->with('error', collect($e->errors())->flatten()->first())
                ->withErrors($e->errors());
        }

        return back()->with('success', $success);
    }

    /**
     * Apply an allowed status change; re-activating a cancelled booking re-checks the slot under a
     * lock on the court. Sends the guest email that belongs to the new status.
     */
    protected function changeStatus(TennisCourtBooking $booking, string $status): void
    {
        $booking->ensureCanTransitionTo($status);
        $from = $booking->status;

        DB::transaction(function () use ($booking, $status, $from) {
            $reactivating = ! TennisCourtBooking::statusOccupiesCourt($from)
                && TennisCourtBooking::statusOccupiesCourt($status);

            if ($reactivating) {
                $court = CourtSetting::where('court_type', $booking->court_type)
                    ->where('court_number', $booking->court_number)
                    ->lockForUpdate()
                    ->first();

                $available = $court && $court->isRangeAvailable(
                    $booking->booking_date,
                    CourtSetting::toMinutes($booking->start_time),
                    CourtSetting::toMinutes($booking->end_time),
                    $booking->units ?: 1,
                    $booking->id
                ) && ! $court->isBlockedOn($booking->booking_date);

                if (! $available) {
                    throw ValidationException::withMessages([
                        'status' => 'This time slot is no longer available, so the booking cannot be re-activated.',
                    ]);
                }
            }

            $booking->status = $status;

            if ($status === TennisCourtBooking::STATUS_CONFIRMED) {
                $booking->confirmed_at = now();
            }

            $booking->save();
        });

        $locale = $booking->locale ?: 'en';

        if ($status === TennisCourtBooking::STATUS_CONFIRMED) {
            NotificationService::notifyGuest($booking->email, new TennisBookingApproved($booking, $locale));
        } elseif ($status === TennisCourtBooking::STATUS_CANCELLED) {
            NotificationService::notifyGuest($booking->email, new TennisBookingCancelled($booking, $locale));
        }
    }
}
