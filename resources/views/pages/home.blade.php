@extends('layouts.app')

@section('title', 'Ridgebark Kennels')
@section('meta_description', 'Front Range boarding with play groups, suite upgrades, and medication logs — every stay scheduled cleanly from meet & greet to pickup.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Ridgebark<br>Kennels</h1>
        <p>Front Range boarding with play groups, suite upgrades, and medication logs — every stay scheduled cleanly from meet & greet to pickup.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Reserve a boarding stay</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View kennel services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ridgebark offers overnight boarding, daycare day stays, luxury suites, medication administration, airport late pickup, and temperament evaluations across the Denver Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['overnight-boarding','Overnight Boarding','Play groups and evening enrichment.','https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1600&q=80'],
                ['daycare-stay','Daycare Stay','Weekday play with rest cycles.','https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=1600&q=80'],
                ['luxury-suite','Luxury Suite','Quieter rooms with webcam access.','https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Denver boards at Ridgebark</h2>
        <p class="lede">A kennel that treats vaccine records, play compatibility, and meds timing as non-negotiable — not paperwork after the dog is already in a run.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Play matching</h3>
                <p>Energy and size groups keep yard time safer.</p>
            </div>
            <div class="panel">
                <h3>Meds logging</h3>
                <p>Dose times and food notes live on the stay record.</p>
            </div>
            <div class="panel">
                <h3>ERP-run occupancy</h3>
                <p>Suites, daycare, and invoices sync so holiday weeks stay organized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Ridgebark ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>41</strong> Dogs in</div>
                    <div class="metric"><strong>$62k</strong> Pipeline</div>
                    <div class="metric"><strong>18</strong> Suites free</div>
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
