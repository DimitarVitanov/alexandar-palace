@extends('emails.layout')

@section('content')
    @php($isMk = $locale === 'mk')
    <h2 class="greeting">{{ $isMk ? 'Почитуван/а' : 'Dear' }} {{ $booking->name }},</h2>

    <p class="message">
        {{ $isMk
            ? 'Ве известуваме дека вашата резервација на терен во Александар Палас е откажана.'
            : 'We are writing to let you know that your court booking at Aleksandar Palace has been cancelled.' }}
    </p>

    <p class="message" style="text-align: center;">
        <span class="status-badge status-cancelled">{{ $isMk ? 'Откажано' : 'Cancelled' }}</span>
    </p>

    <div class="details-box">
        <h3>{{ $isMk ? 'Детали за резервацијата' : 'Booking Details' }}</h3>
        <div class="details-row">
            <span class="details-label">{{ $isMk ? 'Тип на терен:' : 'Court Type:' }}</span>
            <span class="details-value highlight">
                @switch($booking->court_type)
                    @case('tennis') {{ $isMk ? 'Тенис терен' : 'Tennis Court' }} @break
                    @case('basketball') {{ $isMk ? 'Кошаркарски терен' : 'Basketball Court' }} @break
                    @case('football') {{ $isMk ? 'Фудбалско игралиште' : 'Football Pitch' }} @break
                    @default {{ $booking->court_type }}
                @endswitch
            </span>
        </div>
        <div class="details-row">
            <span class="details-label">{{ $isMk ? 'Датум:' : 'Date:' }}</span>
            <span class="details-value">{{ $booking->booking_date->format($isMk ? 'd.m.Y' : 'l, F j, Y') }}</span>
        </div>
        <div class="details-row">
            <span class="details-label">{{ $isMk ? 'Време:' : 'Time:' }}</span>
            <span class="details-value">{{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}</span>
        </div>
    </div>

    <p class="message">
        {{ $isMk
            ? 'Доколку сакате да изберете друг термин, ве молиме направете нова резервација или контактирајте нè.'
            : 'If you would like another time, please make a new booking on our website or contact us.' }}
    </p>

    <p class="message">
        <em>{{ $isMk ? 'Со почит,' : 'Kind regards,' }}</em><br>
        <strong>{{ $isMk ? 'Тимот на Александар Палас' : 'The Aleksandar Palace Team' }}</strong>
    </p>
@endsection
