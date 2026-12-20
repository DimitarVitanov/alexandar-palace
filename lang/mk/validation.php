<?php

// Validation messages for the public forms (contact, booking, enquiries, court booking,
// newsletter). Rules not listed here fall back to Laravel's English messages.
return [
    'required' => 'Полето :attribute е задолжително.',
    'string' => 'Полето :attribute мора да биде текст.',
    'email' => 'Полето :attribute мора да биде валидна адреса за е-пошта.',
    'max' => [
        'string' => 'Полето :attribute не смее да има повеќе од :max знаци.',
        'numeric' => 'Полето :attribute не смее да биде поголемо од :max.',
    ],
    'min' => [
        'string' => 'Полето :attribute мора да има најмалку :min знаци.',
        'numeric' => 'Полето :attribute мора да биде најмалку :min.',
    ],
    'integer' => 'Полето :attribute мора да биде цел број.',
    'date' => 'Полето :attribute не е валиден датум.',
    'date_format' => 'Полето :attribute не е во форматот :format.',
    'after' => 'Полето :attribute мора да биде по :date.',
    'after_or_equal' => 'Полето :attribute не смее да биде пред :date.',
    'exists' => 'Избраната вредност за :attribute не е валидна.',
    'in' => 'Избраната вредност за :attribute не е валидна.',
    'values' => [
        'check_in' => [
            'today' => 'денес',
        ],
        'booking_date' => [
            'today' => 'денес',
        ],
    ],
    'attributes' => [
        'name' => 'име',
        'last_name' => 'презиме',
        'email' => 'е-пошта',
        'phone' => 'телефон',
        'subject' => 'наслов',
        'message' => 'порака',
        'room_id' => 'соба',
        'rooms_count' => 'број на соби',
        'passport_id' => 'број на пасош или лична карта',
        'check_in' => 'датум на пристигнување',
        'check_out' => 'датум на заминување',
        'adults' => 'возрасни',
        'children' => 'деца',
        'special_requests' => 'посебни барања',
        'event_date' => 'датум на настанот',
        'guests' => 'број на гости',
        'event_type' => 'вид на настан',
        'court_type' => 'вид на терен',
        'court_number' => 'терен',
        'date' => 'датум',
        'booking_date' => 'датум на резервација',
        'start_time' => 'почетно време',
        'end_time' => 'крајно време',
        'price_option' => 'ценовна опција',
        'players' => 'број на играчи',
    ],
];
