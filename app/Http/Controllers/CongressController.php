<?php

namespace App\Http\Controllers;

use App\Services\SeoService;
use App\Mail\CongressContactReceived;
use App\Models\CongressContact;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CongressController extends Controller
{
    public function index()
    {
        return Inertia::render('Congress', [
            'seo' => app(SeoService::class)->forPage('congress-center'),
        ]);
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $contact = CongressContact::create($validated);

        // Recipients from the congress setting, falling back to the admin/hotel emails
        NotificationService::notifyRecipients(
            NotificationService::getRecipients('congress_contact_emails'),
            new CongressContactReceived($contact)
        );

        return back()->with('success', 'Thank you for your inquiry! We will get back to you as soon as possible.');
    }
}
