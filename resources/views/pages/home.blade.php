@extends('layouts.app')

@section('title', 'Prismroute Travel Collective')
@section('meta_description', 'Chicago LGBTQ+ travel with safety notes, destination boards, and booking pathways on one chart - not a generic brochure that skips welcoming hotels.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Prismroute<br>Travel Collective</h1>
        <p>Chicago LGBTQ+ travel with safety notes, destination boards, and booking pathways on one chart - not a generic brochure that skips welcoming hotels.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a Prism brief</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse inclusive services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Prismroute provides LGBTQ+ travel briefs, welcoming destination dossiers, couple and group itineraries, pride-event booking desks, honeymoon and celebration trips, and trip-week support for Chicago and remote clients.</p>
        <div class="grid-3">
            @foreach([
                ['lgbtq-travel-brief','LGBTQ+ Travel Brief','Safety priorities captured first.','https://images.unsplash.com/photo-1465447142348-e9952c393450?auto=format&fit=crop&w=1600&q=80'],
                ['welcoming-destination-dossier','Welcoming Destination Dossier','Hotels and nightlife vetted.','https://images.unsplash.com/photo-1590674899484-d5640e854abe?auto=format&fit=crop&w=1600&q=80'],
                ['pride-event-booking-desk','Pride Event Booking Desk','Holds and tickets tracked.','https://images.unsplash.com/photo-1515162816999-a0c47dc192f7?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Chicago travelers choose Prismroute</h2>
        <p class="lede">An LGBTQ+ travel specialist that treats briefs, destination research, and trip-week support as one continuum clients can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Destination boards that stick</h3>
                <p>Welcoming hotels and safety notes live with the trip.</p>
            </div>
            <div class="panel">
                <h3>Event windows that do not drift</h3>
                <p>Pride and festival holds sit beside deposit dates.</p>
            </div>
            <div class="panel">
                <h3>ERP-run inclusive ops</h3>
                <p>Itineraries, supplier inventory, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Prismroute ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>44</strong> Inclusive trips in pipeline</div>
                    <div class="metric"><strong>$278k</strong> Booking pipeline</div>
                    <div class="metric"><strong>16</strong> Open brief slots</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
