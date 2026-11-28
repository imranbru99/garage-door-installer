@extends('layouts.app')

@section('title', 'Trackwell Garage Doors')
@section('meta_description', 'New doors, quiet openers, and torsion spring service for Dallas homes — crews who measure twice, balance once, and leave the driveway clean.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Trackwell<br>Garage Doors</h1>
        <p>New doors, quiet openers, and torsion spring service for Dallas homes — crews who measure twice, balance once, and leave the driveway clean.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a door visit</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See door & opener services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Trackwell installs residential and light-commercial garage doors, smart openers, torsion springs, weather seals, and tune-ups across metro Dallas.</p>
        <div class="grid-3">
            @foreach([
                ['new-door-install','New Door Install','Measured panels for residential openings.','https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=80'],
                ['opener-upgrade','Opener Upgrade','Quiet, smart-ready operators.','https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1600&q=80'],
                ['spring-service','Spring Service','Safe torsion replacement and balance.','https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Dallas calls Trackwell</h2>
        <p class="lede">Installers who treat track alignment and spring balance as safety work — not a quick swap.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Measured openings</h3>
                <p>We verify jambs, headroom, and sideroom before ordering panels.</p>
            </div>
            <div class="panel">
                <h3>Balanced springs</h3>
                <p>Torsion work includes proper wind and photo documentation.</p>
            </div>
            <div class="panel">
                <h3>ERP-run tickets</h3>
                <p>Quotes, parts, and appointments stay next to the customer file.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Trackwell ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>22</strong> Open tickets</div>
                    <div class="metric"><strong>$96k</strong> Pipeline</div>
                    <div class="metric"><strong>34</strong> Door kits</div>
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
