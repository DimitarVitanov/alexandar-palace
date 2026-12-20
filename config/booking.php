<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Online Room Reservations
    |--------------------------------------------------------------------------
    |
    | While this is false, every booking form on the site is replaced with an
    | "Online reservations coming soon" notice and POST /bookings is refused.
    |
    */

    'online' => (bool) env('ONLINE_BOOKING', false),

];
