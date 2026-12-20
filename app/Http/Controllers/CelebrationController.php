<?php

namespace App\Http\Controllers;

use App\Services\SeoService;
use App\Mail\CelebrationContactReceived;
use App\Mail\CelebrationContactConfirmation;
use App\Models\CelebrationContact;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CelebrationController extends Controller
{
    public function index()
    {
        return Inertia::render('Celebrations', [
            'seo' => app(SeoService::class)->forPage('celebrations'),
        ]);
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'event_date' => 'nullable|date',
            'guests' => 'nullable|integer|min:1|max:1000',
            'event_type' => 'nullable|string|max:100',
            'message' => 'required|string|max:5000',
        ]);

        $contact = CelebrationContact::create($validated);

        // Recipients from the celebration setting, falling back to the admin/hotel emails
        NotificationService::notifyRecipients(
            NotificationService::getRecipients('celebration_contact_emails'),
            new CelebrationContactReceived($contact)
        );

        // Send confirmation to user
        $locale = app()->getLocale();
        NotificationService::notifyGuest($contact->email, new CelebrationContactConfirmation($contact, $locale));

        $message = $locale === 'mk' 
            ? 'Ви благодариме за вашето барање! Ќе ви одговориме во најкраток можен рок.'
            : 'Thank you for your inquiry! We will get back to you as soon as possible.';

        return back()->with('success', $message);
    }
}
