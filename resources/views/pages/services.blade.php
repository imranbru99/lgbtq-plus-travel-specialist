@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Prismroute provides LGBTQ+ travel briefs, welcoming destination dossiers, couple and group itineraries, pride-event booking desks, honeymoon and celebration trips, and trip-week support for Chicago and remote clients.</p>
        <div class="grid-3">
            @foreach([
                ['lgbtq-travel-brief','LGBTQ+ Travel Brief','https://images.unsplash.com/photo-1465447142348-e9952c393450?auto=format&fit=crop&w=1600&q=80'],
                ['welcoming-destination-dossier','Welcoming Destination Dossier','https://images.unsplash.com/photo-1590674899484-d5640e854abe?auto=format&fit=crop&w=1600&q=80'],
                ['couple-group-itinerary','Couple & Group Itinerary','https://images.unsplash.com/photo-1515162816999-a0c47dc192f7?auto=format&fit=crop&w=1600&q=80'],
                ['pride-event-booking-desk','Pride Event Booking Desk','https://images.unsplash.com/photo-1593784991095-a20506947072?auto=format&fit=crop&w=1600&q=80'],
                ['honeymoon-celebration-trip','Honeymoon & Celebration Trip','https://images.unsplash.com/photo-1545454675-3531b543be5d?auto=format&fit=crop&w=1600&q=80'],
                ['trip-week-support','Trip-Week Support','https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
