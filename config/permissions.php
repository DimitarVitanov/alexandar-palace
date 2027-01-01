<?php

/*
|--------------------------------------------------------------------------
| Admin panel permissions and staff roles
|--------------------------------------------------------------------------
|
| `modules` is the permission catalogue, in sidebar order. Each permission:
|   - label:       shown in Admin -> Users (permission matrix)
|   - description: optional help text under the label
|   - route:       the admin page this permission opens; used to send a user
|                  without `dashboard.view` to the first page they may see
|   - implies:     permissions that are granted automatically with this one
|                  (a "manage" permission always includes its "view" one, and
|                  every editor that has an image picker includes media.upload)
|
| `roles` are the presets a user can be given (users.role). `permissions` is
| either a list, '*' (everything) or '*' with `except`. The `custom` role
| ("Specific user") uses exactly the permissions stored on the user
| (users.permissions).
|
| Enforcement: routes/admin.php guards every route with `can:<permission>`
| (App\Providers\PermissionServiceProvider defines one Gate per permission).
| To protect a new admin route, add its permission here (if new) and wrap
| the route in ->middleware('can:<permission>').
*/

return [

    'modules' => [

        'dashboard' => [
            'label' => 'Dashboard',
            'permissions' => [
                'dashboard.view' => [
                    'label' => 'View dashboard',
                    'description' => 'Statistics overview, recent bookings and messages.',
                    'route' => 'admin.dashboard',
                ],
            ],
        ],

        'content' => [
            'label' => 'Website content',
            'permissions' => [
                'homepage.manage' => [
                    'label' => 'Homepage',
                    'route' => 'admin.homepage.index',
                    'implies' => ['media.upload'],
                ],
                'pages.manage' => [
                    'label' => 'Pages',
                    'route' => 'admin.pages.index',
                    'implies' => ['media.upload'],
                ],
                'rooms.manage' => [
                    'label' => 'Rooms',
                    'description' => 'Room types: texts, photos, prices.',
                    'route' => 'admin.rooms.index',
                    'implies' => ['media.upload', 'room_prices.manage'],
                ],
                'room_prices.manage' => [
                    'label' => 'Room prices by date',
                    'description' => 'Price calendar: a different price per night for chosen dates. Included with Rooms.',
                    'route' => 'admin.room-prices.index',
                ],
                'room_availability.manage' => [
                    'label' => 'Room units & availability',
                    'description' => 'Room inventory, room units and blocked dates.',
                    'route' => 'admin.room-units.index',
                ],
                'menu.manage' => [
                    'label' => 'Restaurant menu',
                    'route' => 'admin.menu.index',
                    'implies' => ['media.upload'],
                ],
                'news.manage' => [
                    'label' => 'News & events',
                    'route' => 'admin.news.index',
                    'implies' => ['media.upload'],
                ],
                'gallery.manage' => [
                    'label' => 'Gallery',
                    'route' => 'admin.gallery.index',
                    'implies' => ['media.upload'],
                ],
                'testimonials.manage' => [
                    'label' => 'Testimonials',
                    'route' => 'admin.testimonials.index',
                    'implies' => ['media.upload'],
                ],
                'media.upload' => [
                    'label' => 'Upload images',
                    'description' => 'Included automatically with every editor that has an image picker.',
                ],
            ],
        ],

        'seo' => [
            'label' => 'SEO',
            'permissions' => [
                'seo.manage' => [
                    'label' => 'SEO (all pages)',
                    'route' => 'admin.seo.index',
                    'implies' => ['media.upload'],
                ],
            ],
        ],

        'reservations' => [
            'label' => 'Reservations',
            'permissions' => [
                'bookings.view' => [
                    'label' => 'View room bookings',
                    'description' => 'List, details and calendar.',
                    'route' => 'admin.bookings.index',
                ],
                'bookings.manage' => [
                    'label' => 'Manage room bookings',
                    'description' => 'Create, edit, confirm, cancel, check-in/out, delete.',
                    'route' => 'admin.bookings.index',
                    'implies' => ['bookings.view'],
                ],
                'court_bookings.view' => [
                    'label' => 'View court bookings',
                    'route' => 'admin.tennis-court-bookings.index',
                ],
                'court_bookings.manage' => [
                    'label' => 'Manage court bookings',
                    'description' => 'Edit, confirm, cancel, delete, notification recipients.',
                    'route' => 'admin.tennis-court-bookings.index',
                    'implies' => ['court_bookings.view'],
                ],
                'spa_bookings.view' => [
                    'label' => 'View spa bookings',
                    'route' => 'admin.spa.bookings.index',
                ],
                'spa_bookings.manage' => [
                    'label' => 'Manage spa bookings',
                    'description' => 'Create, edit, confirm, cancel, delete.',
                    'route' => 'admin.spa.bookings.index',
                    'implies' => ['spa_bookings.view'],
                ],
            ],
        ],

        'inquiries' => [
            'label' => 'Inquiries',
            'permissions' => [
                'inquiries.view' => [
                    'label' => 'View inquiries',
                    'description' => 'Contact messages, congress and celebration inquiries.',
                    'route' => 'admin.contacts.index',
                ],
                'inquiries.manage' => [
                    'label' => 'Manage inquiries',
                    'description' => 'Delete inquiries, change notification recipients.',
                    'route' => 'admin.contacts.index',
                    'implies' => ['inquiries.view'],
                ],
                'newsletter.manage' => [
                    'label' => 'Newsletter subscribers',
                    'description' => 'List, enable/disable, delete, export.',
                    'route' => 'admin.newsletter.index',
                ],
            ],
        ],

        'facilities' => [
            'label' => 'Facilities',
            'permissions' => [
                'courts.manage' => [
                    'label' => 'Courts & pricing',
                    'route' => 'admin.court-settings.index',
                ],
                'spa_services.manage' => [
                    'label' => 'Spa services',
                    'route' => 'admin.spa.services.index',
                ],
            ],
        ],

        'system' => [
            'label' => 'Settings',
            'permissions' => [
                'settings.manage' => [
                    'label' => 'Site settings & contacts',
                    'route' => 'admin.settings.index',
                    'implies' => ['media.upload'],
                ],
                'translations.manage' => [
                    'label' => 'Translations',
                    'route' => 'admin.translations.index',
                ],
                'email_templates.manage' => [
                    'label' => 'Email templates',
                    'route' => 'admin.email-templates.index',
                ],
                'users.manage' => [
                    'label' => 'Users & roles',
                    'description' => 'Create staff accounts and assign roles. Only grant to people you fully trust.',
                    'route' => 'admin.users.index',
                ],
            ],
        ],
    ],

    'roles' => [
        'admin' => [
            'label' => 'Admin',
            'description' => 'Full access, including staff accounts and roles.',
            'permissions' => '*',
        ],
        'manager' => [
            'label' => 'Manager',
            'description' => 'Everything except staff accounts and roles.',
            'permissions' => '*',
            'except' => ['users.manage'],
        ],
        'receptionist' => [
            'label' => 'Receptionist',
            'description' => 'Dashboard, room/court/spa bookings and reading inquiries.',
            'permissions' => [
                'dashboard.view',
                'bookings.view',
                'bookings.manage',
                'court_bookings.view',
                'court_bookings.manage',
                'spa_bookings.view',
                'spa_bookings.manage',
                'inquiries.view',
            ],
        ],
        'custom' => [
            'label' => 'Specific user',
            'description' => 'Only the permissions you tick below.',
            'permissions' => null,
        ],
    ],

];
