<?php

// Validation messages for the public forms (contact, booking, enquiries, court booking,
// newsletter). Rules not listed here fall back to Laravel's English messages.
return [
    'required' => 'Fusha :attribute është e detyrueshme.',
    'string' => 'Fusha :attribute duhet të jetë tekst.',
    'email' => 'Fusha :attribute duhet të jetë një adresë email-i e vlefshme.',
    'max' => [
        'string' => 'Fusha :attribute nuk mund të ketë më shumë se :max karaktere.',
        'numeric' => 'Fusha :attribute nuk mund të jetë më e madhe se :max.',
    ],
    'min' => [
        'string' => 'Fusha :attribute duhet të ketë të paktën :min karaktere.',
        'numeric' => 'Fusha :attribute duhet të jetë të paktën :min.',
    ],
    'integer' => 'Fusha :attribute duhet të jetë numër i plotë.',
    'date' => 'Fusha :attribute nuk është datë e vlefshme.',
    'date_format' => 'Fusha :attribute duhet të jetë në formatin :format.',
    'after' => 'Fusha :attribute duhet të jetë pas :date.',
    'after_or_equal' => 'Fusha :attribute nuk mund të jetë para :date.',
    'exists' => 'Vlera e zgjedhur për :attribute nuk është e vlefshme.',
    'in' => 'Vlera e zgjedhur për :attribute nuk është e vlefshme.',
    'values' => [
        'check_in' => [
            'today' => 'sot',
        ],
        'booking_date' => [
            'today' => 'sot',
        ],
    ],
    'attributes' => [
        'name' => 'emri',
        'last_name' => 'mbiemri',
        'email' => 'email-i',
        'phone' => 'telefoni',
        'subject' => 'subjekti',
        'message' => 'mesazhi',
        'room_id' => 'dhoma',
        'rooms_count' => 'numri i dhomave',
        'passport_id' => 'numri i pasaportës ose letërnjoftimit',
        'check_in' => 'data e mbërritjes',
        'check_out' => 'data e largimit',
        'adults' => 'të rriturit',
        'children' => 'fëmijët',
        'special_requests' => 'kërkesat e veçanta',
        'event_date' => 'data e eventit',
        'guests' => 'numri i të ftuarve',
        'event_type' => 'lloji i eventit',
        'court_type' => 'lloji i terrenit',
        'court_number' => 'terreni',
        'date' => 'data',
        'booking_date' => 'data e rezervimit',
        'start_time' => 'ora e fillimit',
        'end_time' => 'ora e mbarimit',
        'price_option' => 'opsioni i çmimit',
        'players' => 'numri i lojtarëve',
    ],
];
