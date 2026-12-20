<?php

// Validation messages for the public forms (contact, booking, enquiries, court booking,
// newsletter). Rules not listed here fall back to Laravel's English messages.
return [
    'required' => ':attribute alanı zorunludur.',
    'string' => ':attribute alanı metin olmalıdır.',
    'email' => ':attribute alanı geçerli bir e-posta adresi olmalıdır.',
    'max' => [
        'string' => ':attribute alanı en fazla :max karakter olabilir.',
        'numeric' => ':attribute alanı en fazla :max olabilir.',
    ],
    'min' => [
        'string' => ':attribute alanı en az :min karakter olmalıdır.',
        'numeric' => ':attribute alanı en az :min olmalıdır.',
    ],
    'integer' => ':attribute alanı tam sayı olmalıdır.',
    'date' => ':attribute alanı geçerli bir tarih değil.',
    'date_format' => ':attribute alanı :format biçiminde olmalıdır.',
    'after' => ':attribute, :date sonrasında olmalıdır.',
    'after_or_equal' => ':attribute, :date öncesinde olamaz.',
    'exists' => 'Seçilen :attribute geçersiz.',
    'in' => 'Seçilen :attribute geçersiz.',
    'values' => [
        'check_in' => [
            'today' => 'bugün',
        ],
        'booking_date' => [
            'today' => 'bugün',
        ],
    ],
    'attributes' => [
        'name' => 'ad',
        'last_name' => 'soyad',
        'email' => 'e-posta',
        'phone' => 'telefon',
        'subject' => 'konu',
        'message' => 'mesaj',
        'room_id' => 'oda',
        'rooms_count' => 'oda sayısı',
        'passport_id' => 'pasaport veya kimlik numarası',
        'check_in' => 'giriş tarihi',
        'check_out' => 'çıkış tarihi',
        'adults' => 'yetişkin sayısı',
        'children' => 'çocuk sayısı',
        'special_requests' => 'özel istekler',
        'event_date' => 'etkinlik tarihi',
        'guests' => 'misafir sayısı',
        'event_type' => 'etkinlik türü',
        'court_type' => 'kort türü',
        'court_number' => 'kort',
        'date' => 'tarih',
        'booking_date' => 'rezervasyon tarihi',
        'start_time' => 'başlangıç saati',
        'end_time' => 'bitiş saati',
        'price_option' => 'fiyat seçeneği',
        'players' => 'oyuncu sayısı',
    ],
];
