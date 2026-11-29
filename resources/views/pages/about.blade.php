@extends('layouts.app')

@section('title', 'About | '.config('brand.name'))

@section('content')
<section class="page-hero">
    <div class="container">
        <div class="section-kicker">About</div>
        <h2>Storage first. Guesswork never.</h2>
        <p class="lead">Stormvault Energy Co. is a Tampa Bay battery installer that treats home energy storage like permanent electrical infrastructure—because it is.</p>
    </div>
</section>
<section class="section" style="padding-top:1rem">
    <div class="container grid-2">
        <div class="article-body">
            <p>We built Stormvault for homeowners who want quiet backup that survives Gulf Coast storms, Florida permitting, and real garage constraints—not generator kits that fail when fuel runs out.</p>
            <p>Every project includes a load audit, permit-ready electrical plans when needed, utility paperwork, and a commissioning walkthrough. The ERP behind the scenes tracks module inventory, crew schedules, and invoices so your timeline stays honest.</p>
            <p><strong>Service area:</strong> Tampa, St. Pete, Clearwater, Brandon, Lakeland, Sarasota, and nearby Gulf Coast communities.</p>
        </div>
        <img src="{{ config('brand.images.about') }}" alt="About Stormvault Energy" style="border-radius:1rem">
    </div>
</section>
@endsection