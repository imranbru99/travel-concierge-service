@extends('layouts.app')

@section('title', 'Fernroute Concierge')
@section('meta_description', 'Portland travel concierge with itinerary boards, reservation windows, and guest holds on one chart - not a spreadsheet that loses the next restaurant hold.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Fernroute<br>Concierge</h1>
        <p>Portland travel concierge with itinerary boards, reservation windows, and guest holds on one chart - not a spreadsheet that loses the next restaurant hold.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan concierge travel</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse concierge services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Fernroute provides trip briefs, reservation-match desks, itinerary stacks, kit routing, lodging logistics, and trip-week support across Portland travel concierge corridors.</p>
        <div class="grid-3">
            @foreach([
                ['trip-brief','Trip Brief','Dates and cities captured first.','https://images.unsplash.com/photo-1488085061387-422e29b40080?auto=format&fit=crop&w=1600&q=80'],
                ['reservation-match-desk','Reservation Match Desk','Venue notes before tickets.','https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1600&q=80'],
                ['itinerary-stack','Itinerary Stack','Stops through last reservation.','https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Portland travelers choose Fernroute</h2>
        <p class="lede">A travel concierge service that treats trip briefs, reservation desks, and guest logistics as one continuum travelers can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Itinerary boards that stick</h3>
                <p>Stops and booking notes live with the trip.</p>
            </div>
            <div class="panel">
                <h3>Reservation windows that do not drift</h3>
                <p>Guest holds sit beside lodging maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run concierge ops</h3>
                <p>Trips, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Fernroute ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>52</strong> Concierge trips in pipeline</div>
                    <div class="metric"><strong>$610k</strong> Booking pipeline</div>
                    <div class="metric"><strong>19</strong> Open brief slots</div>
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
