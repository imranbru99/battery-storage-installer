@extends('layouts.app')

@section('title', config('brand.name').' | Home Battery Storage Tampa Bay')
@section('meta_description', 'Stormvault Energy Co. installs whole-home battery storage across Tampa Bay—storm backup, solar pairing, and inspection-ready commissioning.')

@section('content')
<section class="hero">
    <div class="hero-media" style="background-image:url('{{ config('brand.images.hero') }}')"></div>
    <div class="container hero-content fade-up">
        <div class="section-kicker" style="color:var(--accent)">Tampa Bay home energy</div>
        <h1>Stormvault Energy Co.</h1>
        <p>{{ config('brand.tagline') }} Quiet wall batteries, clean conduit, and crews who plan for hurricane season.</p>
        <div class="hero-actions">
            <a class="btn btn-accent" href="{{ route('contact') }}">Book a free energy consult</a>
            <a class="btn btn-ghost" style="color:#fff;border-color:rgba(255,255,255,.45)" href="{{ route('services.index') }}">Explore services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-kicker">What we install</div>
        <h2>Battery systems sized for real Florida outages.</h2>
        <p class="lead">From single-wall residential packs to solar-paired storage and light commercial cabinets, Stormvault designs for critical loads—not brochure kilowatt-hours.</p>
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
            <div class="section-kicker">About Stormvault</div>
            <h2>A Tampa Bay crew obsessed with storm-ready homes.</h2>
            <p class="lead">We started Stormvault after too many Gulf Coast homes waited days for generators to arrive. Our crews engineer critical-load panels, mount sealed battery cabinets correctly, and commission monitoring so you know the vault is ready before the next storm.</p>
            <a class="btn btn-primary" href="{{ route('about') }}">Our story</a>
        </div>
        <div>
            <img src="{{ config('brand.images.about') }}" alt="Stormvault battery storage install" style="border-radius:1rem; box-shadow:0 20px 50px rgba(13,21,38,.15)">
        </div>
    </div>
</section>

<section class="section" style="background:var(--mist)">
    <div class="container">
        <div class="panel fade-up">
            <div class="section-kicker" style="color:var(--accent)">Ops preview</div>
            <h2 style="color:#fff;margin:0">ERP dashboard for battery crews</h2>
            <p style="max-width:50ch;opacity:.9">Jobs, module inventory, invoices, and AI assistants live in one admin—so energy consults become scheduled installs without spreadsheet chaos.</p>
            <div class="stats">
                <div class="stat"><strong>1–2</strong><span>typical install days</span></div>
                <div class="stat"><strong>10-yr</strong><span>workmanship warranty</span></div>
                <div class="stat"><strong>TPA</strong><span>Tampa Bay focus</span></div>
            </div>
            <img src="{{ config('brand.images.dashboard') }}" alt="Stormvault operations dashboard visual">
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-kicker">From the journal</div>
        <h2>Battery storage tips & storm prep notes</h2>
        <div class="grid-3" style="margin-top:1.5rem">
            @foreach($posts as $post)
                <article>
                    <img src="{{ $post->cover_image }}" alt="{{ $post->title }}" style="height:180px;width:100%;object-fit:cover;border-radius:.75rem">
                    <h3 style="font-family:var(--font-display);font-size:1.45rem;margin:1rem 0 .4rem">{{ $post->title }}</h3>
                    <p style="color:rgba(13,21,38,.7)">{{ $post->excerpt }}</p>
                    <a href="{{ route('blog.show', $post) }}">Read →</a>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="container" style="text-align:center">
        <h2>Ready for quiet, storm-ready backup?</h2>
        <p class="lead" style="margin-inline:auto">Tell us your panel size and must-run circuits—we’ll map a battery plan and timeline.</p>
        <a class="btn btn-primary" href="{{ route('contact') }}">Request free estimate</a>
    </div>
</section>
@endsection