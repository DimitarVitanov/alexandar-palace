<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HomepageController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\ContactRequestController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SpaServiceController;
use App\Http\Controllers\Admin\SpaBookingController;
use App\Http\Controllers\Admin\CourtSettingController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\EmailTemplateController;
use App\Http\Controllers\Admin\NewsletterController;
use App\Http\Controllers\Admin\TranslationController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\CongressContactController;
use App\Http\Controllers\Admin\CelebrationContactController;
use App\Http\Controllers\Admin\TennisCourtBookingController;
use App\Http\Controllers\Admin\RoomInventoryController;
use App\Http\Controllers\Admin\RoomPriceController;
use App\Http\Controllers\Admin\RoomUnitController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

/*
| Every route below requires a staff role (AdminMiddleware) and, except the dashboard,
| a permission from config/permissions.php via `can:<permission>`.
| View permissions guard list/show/calendar pages; manage permissions guard create/edit
| forms and every POST/PUT/DELETE. A new admin route must get a `can:` middleware
| (tests/Feature/Admin/RolesPermissionsTest checks that none is left unguarded).
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', AdminMiddleware::class])->group(function () {
    // Open to all staff: without `dashboard.view` it forwards to the first page the user may see.
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('can:homepage.manage')->group(function () {
        Route::get('/homepage', [HomepageController::class, 'index'])->name('homepage.index');
        Route::put('/homepage', [HomepageController::class, 'update'])->name('homepage.update');
    });

    // Media: single image upload endpoint used by every ImagePicker (returns {path, url})
    Route::post('media/upload', [MediaController::class, 'upload'])->name('media.upload')->middleware('can:media.upload');

    // SEO for every public page (per locale) - rows live in `pages`, keyed by slug
    Route::middleware('can:seo.manage')->group(function () {
        Route::get('seo', [SeoController::class, 'index'])->name('seo.index');
        Route::get('seo/{slug}/edit', [SeoController::class, 'edit'])->where('slug', '[a-z0-9-]+')->name('seo.edit');
        Route::put('seo/{slug}', [SeoController::class, 'update'])->where('slug', '[a-z0-9-]+')->name('seo.update');
    });

    Route::resource('pages', PageController::class)->except(['show'])->middleware('can:pages.manage');
    Route::resource('rooms', RoomController::class)->except(['show'])->middleware('can:rooms.manage');

    // Room prices by date (price calendar)
    Route::middleware('can:room_prices.manage')->group(function () {
        Route::get('room-prices', [RoomPriceController::class, 'index'])->name('room-prices.index');
        Route::post('rooms/{room:id}/prices', [RoomPriceController::class, 'store'])->name('room-prices.store');
        Route::delete('rooms/{room:id}/prices', [RoomPriceController::class, 'destroy'])->name('room-prices.destroy');
    });

    Route::middleware('can:room_availability.manage')->group(function () {
        // Room Availability (quantity based inventory)
        Route::get('room-availability', [RoomInventoryController::class, 'index'])->name('room-availability.index');
        Route::post('rooms/{room:id}/availability', [RoomInventoryController::class, 'store'])->name('room-availability.store');
        Route::put('room-availability/{inventory}', [RoomInventoryController::class, 'update'])->name('room-availability.update');
        Route::delete('room-availability/{inventory}', [RoomInventoryController::class, 'destroy'])->name('room-availability.destroy');

        // Room Units Management
        Route::get('room-units', [RoomUnitController::class, 'index'])->name('room-units.index');
        Route::get('rooms/{room:id}/units/create', [RoomUnitController::class, 'create'])->name('room-units.create');
        Route::post('rooms/{room:id}/units', [RoomUnitController::class, 'store'])->name('room-units.store');
        Route::get('room-units/{roomUnit}/edit', [RoomUnitController::class, 'edit'])->name('room-units.edit');
        Route::put('room-units/{roomUnit}', [RoomUnitController::class, 'update'])->name('room-units.update');
        Route::delete('room-units/{roomUnit}', [RoomUnitController::class, 'destroy'])->name('room-units.destroy');
        Route::get('room-units/{roomUnit}/availability', [RoomUnitController::class, 'availability'])->name('room-units.availability');
        Route::post('room-units/{roomUnit}/availability', [RoomUnitController::class, 'storeAvailability'])->name('room-units.availability.store');
        Route::put('room-unit-availability/{availability}', [RoomUnitController::class, 'updateAvailability'])->name('room-units.availability.update');
        Route::delete('room-unit-availability/{availability}', [RoomUnitController::class, 'destroyAvailability'])->name('room-units.availability.destroy');
    });

    // Admin binds news by id (the public site uses the slug)
    Route::resource('news', NewsController::class)->except(['show'])->scoped(['news' => 'id'])->middleware('can:news.manage');
    Route::resource('testimonials', TestimonialController::class)->except(['show'])->middleware('can:testimonials.manage');
    Route::resource('gallery', GalleryController::class)->except(['show'])->middleware('can:gallery.manage');

    // Room Bookings: list/show/calendar = view; everything that changes a booking = manage
    Route::middleware('can:bookings.view')->group(function () {
        Route::get('bookings/calendar', [BookingController::class, 'calendar'])->name('bookings.calendar');
        Route::get('bookings/quote/{room:id}', [BookingController::class, 'quote'])->name('bookings.quote');
        Route::resource('bookings', BookingController::class)->except(['edit'])
            ->middlewareFor(['create', 'store', 'update', 'destroy'], 'can:bookings.manage');

        Route::middleware('can:bookings.manage')->group(function () {
            Route::post('bookings/{booking}/confirm', [BookingController::class, 'confirm'])->name('bookings.confirm');
            Route::post('bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
            Route::post('bookings/{booking}/check-in', [BookingController::class, 'checkIn'])->name('bookings.check-in');
            Route::post('bookings/{booking}/check-out', [BookingController::class, 'checkOut'])->name('bookings.check-out');
        });
    });

    // Spa Management
    Route::prefix('spa')->name('spa.')->group(function () {
        Route::middleware('can:spa_services.manage')->group(function () {
            Route::resource('services', SpaServiceController::class)->except(['show']);
            Route::put('services/{service}/availability', [SpaServiceController::class, 'updateAvailability'])->name('services.availability');
        });

        Route::middleware('can:spa_bookings.view')->group(function () {
            Route::get('bookings/calendar', [SpaBookingController::class, 'calendar'])->name('bookings.calendar');
            Route::resource('bookings', SpaBookingController::class)->except(['edit'])
                ->middlewareFor(['create', 'store', 'update', 'destroy'], 'can:spa_bookings.manage');

            Route::middleware('can:spa_bookings.manage')->group(function () {
                Route::post('bookings/{booking}/confirm', [SpaBookingController::class, 'confirm'])->name('bookings.confirm');
                Route::post('bookings/{booking}/cancel', [SpaBookingController::class, 'cancel'])->name('bookings.cancel');
            });
        });
    });

    // Courts (tennis/basketball/football) offered on the public /activities page
    Route::middleware('can:courts.manage')->group(function () {
        Route::resource('court-settings', CourtSettingController::class)->except(['show']);
        // The old TennisCourt admin was never read by the public site; keep its URL working for existing links
        Route::redirect('tennis/courts', '/admin/court-settings');
    });

    // Contact messages: reading = inquiries.view, deleting = inquiries.manage
    Route::middleware('can:inquiries.view')->group(function () {
        Route::resource('contacts', ContactRequestController::class)->only(['index', 'show', 'destroy'])
            ->middlewareFor('destroy', 'can:inquiries.manage');
    });

    Route::middleware('can:settings.manage')->group(function () {
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
    });

    Route::resource('users', UserController::class)->except(['show'])->middleware('can:users.manage');

    // Restaurant Menu Management
    Route::prefix('menu')->name('menu.')->middleware('can:menu.manage')->group(function () {
        Route::get('/', [MenuController::class, 'index'])->name('index');
        Route::post('/categories', [MenuController::class, 'storeCategory'])->name('categories.store');
        Route::put('/categories/{category}', [MenuController::class, 'updateCategory'])->name('categories.update');
        Route::delete('/categories/{category}', [MenuController::class, 'destroyCategory'])->name('categories.destroy');
        Route::post('/categories/{category}/items', [MenuController::class, 'storeItem'])->name('items.store');
        Route::put('/items/{item}', [MenuController::class, 'updateItem'])->name('items.update');
        Route::delete('/items/{item}', [MenuController::class, 'destroyItem'])->name('items.destroy');
    });

    // Email Templates
    Route::middleware('can:email_templates.manage')->group(function () {
        Route::resource('email-templates', EmailTemplateController::class)->only(['index', 'edit', 'update']);
        Route::get('email-templates/{emailTemplate}/preview', [EmailTemplateController::class, 'preview'])->name('email-templates.preview');
    });

    // Newsletter Subscribers
    Route::middleware('can:newsletter.manage')->group(function () {
        Route::get('newsletter', [NewsletterController::class, 'index'])->name('newsletter.index');
        Route::delete('newsletter/{subscriber}', [NewsletterController::class, 'destroy'])->name('newsletter.destroy');
        Route::post('newsletter/{subscriber}/toggle', [NewsletterController::class, 'toggleStatus'])->name('newsletter.toggle');
        Route::get('newsletter/export', [NewsletterController::class, 'export'])->name('newsletter.export');
    });

    // Translations
    Route::middleware('can:translations.manage')->group(function () {
        Route::get('translations', [TranslationController::class, 'index'])->name('translations.index');
        Route::get('translations/create', [TranslationController::class, 'create'])->name('translations.create');
        Route::post('translations', [TranslationController::class, 'store'])->name('translations.store');
        Route::get('translations/{translation}/edit', [TranslationController::class, 'edit'])->name('translations.edit');
        Route::put('translations/{translation}', [TranslationController::class, 'update'])->name('translations.update');
        Route::delete('translations/{translation}', [TranslationController::class, 'destroy'])->name('translations.destroy');
        Route::post('translations/sync', [TranslationController::class, 'sync'])->name('translations.sync');
    });

    // Congress & celebration inquiries: reading = inquiries.view; delete/recipients = inquiries.manage
    Route::middleware('can:inquiries.view')->group(function () {
        Route::get('congress-contacts', [CongressContactController::class, 'index'])->name('congress-contacts.index');
        Route::get('congress-contacts/{congressContact}', [CongressContactController::class, 'show'])->name('congress-contacts.show');
        Route::delete('congress-contacts/{congressContact}', [CongressContactController::class, 'destroy'])->name('congress-contacts.destroy')->middleware('can:inquiries.manage');
        Route::post('congress-contacts/recipients', [CongressContactController::class, 'updateRecipients'])->name('congress-contacts.recipients')->middleware('can:inquiries.manage');

        Route::get('celebration-contacts', [CelebrationContactController::class, 'index'])->name('celebration-contacts.index');
        Route::get('celebration-contacts/{celebrationContact}', [CelebrationContactController::class, 'show'])->name('celebration-contacts.show');
        Route::delete('celebration-contacts/{celebrationContact}', [CelebrationContactController::class, 'destroy'])->name('celebration-contacts.destroy')->middleware('can:inquiries.manage');
        Route::post('celebration-contacts/recipients', [CelebrationContactController::class, 'updateRecipients'])->name('celebration-contacts.recipients')->middleware('can:inquiries.manage');
    });

    // Tennis Court Bookings (Activities): list/show/calendar = view; changes and recipients = manage
    Route::middleware('can:court_bookings.view')->group(function () {
        Route::get('tennis-court-bookings', [TennisCourtBookingController::class, 'index'])->name('tennis-court-bookings.index');
        Route::get('tennis-court-bookings/calendar', [TennisCourtBookingController::class, 'calendar'])->name('tennis-court-bookings.calendar');
        Route::post('tennis-court-bookings/recipients', [TennisCourtBookingController::class, 'updateRecipients'])->name('tennis-court-bookings.recipients')->middleware('can:court_bookings.manage');
        Route::get('tennis-court-bookings/{tennisCourtBooking}', [TennisCourtBookingController::class, 'show'])->name('tennis-court-bookings.show');

        Route::middleware('can:court_bookings.manage')->group(function () {
            Route::put('tennis-court-bookings/{tennisCourtBooking}', [TennisCourtBookingController::class, 'update'])->name('tennis-court-bookings.update');
            Route::post('tennis-court-bookings/{tennisCourtBooking}/confirm', [TennisCourtBookingController::class, 'confirm'])->name('tennis-court-bookings.confirm');
            Route::post('tennis-court-bookings/{tennisCourtBooking}/cancel', [TennisCourtBookingController::class, 'cancel'])->name('tennis-court-bookings.cancel');
            Route::delete('tennis-court-bookings/{tennisCourtBooking}', [TennisCourtBookingController::class, 'destroy'])->name('tennis-court-bookings.destroy');
        });
    });
});
