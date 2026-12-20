<?php

namespace App\Http\Controllers;

use App\Services\SeoService;
use App\Mail\TennisBookingConfirmation;
use App\Mail\TennisBookingReceived;
use App\Models\CourtSetting;
use App\Models\Setting;
use App\Models\TennisCourtBooking;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class ActivitiesController extends Controller
{
    public function index()
    {
        $courts = CourtSetting::active()->get()->groupBy('court_type');
        
        return Inertia::render('Activities', [
            'courts' => $courts,
            'seo' => app(SeoService::class)->forPage('activities'),
        ]);
    }
    
    public function getAvailableSlots(Request $request)
    {
        $validator = Validator::make($request->query(), [
            'court_type' => 'required|string',
            'court_number' => 'required|integer',
            'date' => 'required|date_format:Y-m-d',
            'price_option' => 'nullable|string',
        ]);

        // Called with fetch(): answer with JSON 422 instead of a redirect
        if ($validator->fails()) {
            return response()->json(['slots' => [], 'errors' => $validator->errors()], 422);
        }

        $court = CourtSetting::active()
            ->where('court_type', $request->court_type)
            ->where('court_number', $request->court_number)
            ->first();

        if (!$court) {
            return response()->json(['slots' => []]);
        }

        $units = $court->getPriceOption($request->price_option)['units'] ?? 1;
        // Past dates/blocked dates return no slots; for today, slots that already started are left out.
        $availableSlots = $court->getAvailableSlotsForDate($request->date, $units);

        return response()->json(['slots' => $availableSlots]);
    }

    public function submitBooking(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'booking_date' => 'required|date_format:Y-m-d|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'court_type' => 'required|in:' . implode(',', CourtSetting::COURT_TYPES),
            'court_number' => 'required|integer',
            'price_option' => 'nullable|string|max:50',
            'players' => 'required|integer|min:1|max:50',
            'message' => 'nullable|string|max:2000',
        ]);

        $locale = app()->getLocale();
        $isMk = $locale === 'mk';
        $validated['locale'] = $locale;

        $court = CourtSetting::active()
            ->where('court_type', $validated['court_type'])
            ->where('court_number', $validated['court_number'])
            ->first();
        $option = $court?->getPriceOption($validated['price_option'] ?? null);

        if (!$court || !$option) {
            throw ValidationException::withMessages(['court_number' => $isMk
                ? 'Избраниот терен не е достапен.'
                : 'The selected court is not available.']);
        }

        if ($court->max_players && $validated['players'] > $court->max_players) {
            throw ValidationException::withMessages(['players' => $isMk
                ? 'Максималниот број на играчи за овој терен е ' . $court->max_players . '.'
                : 'This court allows at most ' . $court->max_players . ' players.']);
        }

        $validated['price_option'] = $option['key'];
        $validated['units'] = $option['units'] ?? 1;
        $validated['total_price'] = $court->calculatePrice($validated['start_time'], $validated['end_time'], $option['key'])['total'] ?? null;
        $validated['status'] = TennisCourtBooking::STATUS_PENDING;

        // Re-check the slot inside a transaction holding a lock on the court row, so two
        // simultaneous requests for the last free unit cannot both be accepted.
        $booking = DB::transaction(function () use ($court, $validated, $isMk) {
            $court = CourtSetting::whereKey($court->id)->lockForUpdate()->firstOrFail();

            $problem = $court->bookingProblem(
                $validated['booking_date'],
                $validated['start_time'],
                $validated['end_time'],
                $validated['units']
            );

            if ($problem !== null) {
                throw ValidationException::withMessages(['start_time' => $problem === 'past'
                    ? ($isMk ? 'Избраниот термин веќе помина. Ве молиме изберете друг.' : 'The selected time has already passed. Please choose another one.')
                    : ($isMk ? 'Избраниот термин повеќе не е достапен. Ве молиме изберете друг.' : 'The selected time is no longer available. Please choose another one.')]);
            }

            return TennisCourtBooking::create($validated);
        });

        // Admin notification (in the admin language, default MK) - one message per recipient
        $adminLocale = Setting::where('key', 'admin_email_locale')->value('value') ?: 'mk';
        NotificationService::notifyRecipients(
            NotificationService::getRecipients('tennis_booking_emails'),
            new TennisBookingReceived($booking, is_string($adminLocale) ? $adminLocale : 'mk')
        );

        // Send confirmation to user in their language
        NotificationService::notifyGuest($booking->email, new TennisBookingConfirmation($booking, $locale));

        $message = $isMk
            ? 'Ви благодариме за вашата резервација! Ќе ви одговориме во најкраток можен рок.'
            : 'Thank you for your booking request! We will get back to you as soon as possible.';

        return back()->with('success', $message);
    }
}
