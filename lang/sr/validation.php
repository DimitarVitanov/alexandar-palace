<?php

// Validation messages for the public forms (contact, booking, enquiries, court booking,
// newsletter). Rules not listed here fall back to Laravel's English messages.
return [
    'required' => 'Polje :attribute je obavezno.',
    'string' => 'Polje :attribute mora biti tekst.',
    'email' => 'Polje :attribute mora biti ispravna e-mail adresa.',
    'max' => [
        'string' => 'Polje :attribute ne sme imati više od :max karaktera.',
        'numeric' => 'Polje :attribute ne sme biti veće od :max.',
    ],
    'min' => [
        'string' => 'Polje :attribute mora imati najmanje :min karaktera.',
        'numeric' => 'Polje :attribute mora biti najmanje :min.',
    ],
    'integer' => 'Polje :attribute mora biti ceo broj.',
    'date' => 'Polje :attribute nije ispravan datum.',
    'date_format' => 'Polje :attribute ne odgovara formatu :format.',
    'after' => 'Polje :attribute mora biti posle :date.',
    'after_or_equal' => 'Polje :attribute ne sme biti pre :date.',
    'exists' => 'Izabrana vrednost za :attribute nije ispravna.',
    'in' => 'Izabrana vrednost za :attribute nije ispravna.',
    'values' => [
        'check_in' => [
            'today' => 'danas',
        ],
        'booking_date' => [
            'today' => 'danas',
        ],
    ],
    'attributes' => [
        'name' => 'ime',
        'last_name' => 'prezime',
        'email' => 'e-mail',
        'phone' => 'telefon',
        'subject' => 'naslov',
        'message' => 'poruka',
        'room_id' => 'soba',
        'rooms_count' => 'broj soba',
        'passport_id' => 'broj pasoša ili lične karte',
        'check_in' => 'datum dolaska',
        'check_out' => 'datum odlaska',
        'adults' => 'odrasli',
        'children' => 'deca',
        'special_requests' => 'posebni zahtevi',
        'event_date' => 'datum događaja',
        'guests' => 'broj gostiju',
        'event_type' => 'vrsta događaja',
        'court_type' => 'vrsta terena',
        'court_number' => 'teren',
        'date' => 'datum',
        'booking_date' => 'datum rezervacije',
        'start_time' => 'vreme početka',
        'end_time' => 'vreme završetka',
        'price_option' => 'cenovna opcija',
        'players' => 'broj igrača',
    ],
];
