<?php

namespace App\Http\Controllers;

use App\Mail\ContactRequestAdminNotification;
use App\Mail\ContactRequestReceived;
use App\Models\ContactRequest;
use App\Models\Page;
use App\Models\Room;
use App\Models\Setting;
use App\Services\NotificationService;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ContactController extends Controller
{
    public function __construct(
        protected SeoService $seoService
    ) {}

    public function index()
    {
        $page = Page::with('sections')->where('slug', 'contacts')->active()->first();
        $settings = Setting::all()->keyBy('key');
        $rooms = Room::where('is_active', true)->orderBy('sort_order')->get();

        return Inertia::render('Contact', [
            'page' => $page,
            'sections' => $page?->sections->keyBy('key'),
            'rooms' => $rooms,
            'settings' => $settings,
            'seo' => $this->seoService->forPage('contacts', ['schema' => [$this->seoService->getLocalBusinessSchema()]]),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        $contact = ContactRequest::create($validated);

        // Send confirmation email to guest
        NotificationService::notifyGuest($contact->email, new ContactRequestReceived($contact));
        
        // Send notification to admins (using contact_admin_notification template recipients)
        NotificationService::notifyAdmins(new ContactRequestAdminNotification($contact), 'contact_admin_notification');

        return back()->with('success', __('Thank you for your message. We will get back to you as soon as possible.'));
    }
}
