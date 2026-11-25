@extends('layouts.app')

@section('title', config('brand.name').' | Standby Generator Installation Columbus OH')
@section('meta_description', 'Bastion Standby Power installs whole-home standby generators across Columbus, OH—automatic backup, transfer switches, and maintenance for blackout-ready homes.')

@section('content')
<section class="hero">
    <div class="hero-media" style="background-image:url('{{ config('brand.images.hero') }}')"></div>
    <div class="container hero-content fade-up">
        <div class="section-kicker" style="color:var(--accent)">Central Ohio standby power</div>
        <h1>Bastion Standby Power</h1>
        <p>{{ config('brand.tagline') }} Load-calculated installs, automatic transfer switches, and commissioning built for Ohio storms.</p>
        <div class="hero-actions">
            <a class="btn btn-accent" href="{{ route('contact') }}">Book a load calc</a>
            <a class="btn btn-ghost" style="color:#fff;border-color:rgba(255,255,255,.45)" href="{{ route('services.index') }}">Explore services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-kicker">What we install</div>
        <h2>Automatic backup that starts when the grid fails.</h2>
        <p class="lead">From whole-home standby generators to transfer-switch upgrades and maintenance plans, Bastion designs for your real loads—not brochure guesswork.</p>
        <div class="grid-3">
            @foreach($services as $service)
                <article class="service-card">
                    <img src="{{ $service->image_url }}" alt="{{ $service->name }}">
                    <h3>{{ $service->name }}</h3>
                    <p>{{ $service->summary }}</p>
                    @if($service->starting_price)
                        <div class="price">From ${{ number_format($service->starting_price, 0) }}</div>
                    @endif
                    <a href="{{ route('services.show', $service) }}">View details →</a>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="container grid-2">
        <div>
            <div class="section-kicker">About Bastion</div>
            <h2>A Columbus crew obsessed with outage readiness.</h2>
            <p class="lead">We started Bastion after too many portable generators failed families mid-storm. Our techs size kW honestly, coordinate gas and electrical permits, and commission systems so lights and HVAC stay on.</p>
            <a class="btn btn-primary" href="{{ route('about') }}">Our story</a>
        </div>
        <div>
            <img src="{{ config('brand.images.about') }}" alt="Bastion technician commissioning standby power" style="border-radius:1rem; box-shadow:0 20px 50px rgba(13,27,34,.15)">
        </div>
    </div>
</section>

<section class="section" style="background:var(--mist)">
    <div class="container">
        <div class="panel fade-up">
            <div class="section-kicker" style="color:var(--accent)">Ops preview</div>
            <h2 style="color:#fff;margin:0">ERP dashboard for generator crews</h2>
            <p style="max-width:50ch;opacity:.9">Jobs, parts inventory, invoices, and AI assistants live in one admin—so load calcs become scheduled installs without spreadsheet chaos.</p>
            <div class="stats">
                <div class="stat"><strong>1–3</strong><span>typical install days</span></div>
                <div class="stat"><strong>2-yr</strong><span>workmanship warranty</span></div>
                <div class="stat"><strong>CMH</strong><span>Columbus metro focus</span></div>
            </div>
            <img src="{{ config('brand.images.dashboard') }}" alt="Bastion operations dashboard visual">
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-kicker">From the journal</div>
        <h2>Standby power tips & install notes</h2>
        <div class="grid-3" style="margin-top:1.5rem">
            @foreach($posts as $post)
                <article>
                    <img src="{{ $post->cover_image }}" alt="{{ $post->title }}" style="height:180px;width:100%;object-fit:cover;border-radius:.75rem">
                    <h3 style="font-family:var(--font-display);font-size:1.45rem;margin:1rem 0 .4rem">{{ $post->title }}</h3>
                    <p style="color:rgba(13,27,34,.7)">{{ $post->excerpt }}</p>
                    <a href="{{ route('blog.show', $post) }}">Read →</a>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="container" style="text-align:center">
        <h2>Ready for blackout-ready living?</h2>
        <p class="lead" style="margin-inline:auto">Tell us your panel size and must-run circuits—we’ll map a standby plan and timeline.</p>
        <a class="btn btn-primary" href="{{ route('contact') }}">Request free estimate</a>
    </div>
</section>
@endsection
