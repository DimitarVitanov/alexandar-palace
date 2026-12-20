<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ContactRequest;
use App\Models\News;
use App\Models\Room;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * /admin is open to every staff member: users without `dashboard.view` are sent to the
     * first page their role allows (403 page when they have no permission at all).
     */
    public function index(Request $request)
    {
        $user = $request->user();

        if (! $user->can('dashboard.view')) {
            $home = $user->adminHomeUrl();

            abort_if($home === null, 403, 'Your account has no admin sections assigned yet. Ask an administrator to give you access.');

            return redirect($home);
        }

        $canBookings = $user->can('bookings.view');
        $canInquiries = $user->can('inquiries.view');

        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'rooms' => Room::count(),
                'news' => News::count(),
                'pending_bookings' => $canBookings ? Booking::where('status', 'pending')->count() : null,
                'unread_contacts' => $canInquiries ? ContactRequest::where('is_read', false)->count() : null,
            ],
            'recent_bookings' => $canBookings ? Booking::latest()->limit(5)->get() : [],
            'recent_contacts' => $canInquiries ? ContactRequest::latest()->limit(5)->get() : [],
        ]);
    }
}
