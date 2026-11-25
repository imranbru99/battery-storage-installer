@extends('layouts.app')

@section('title', 'About | '.config('brand.name'))

@section('content')
<section class="page-hero">
    <div class="container">
        <div class="section-kicker">About</div>
        <h2>Power first. Guesswork never.</h2>
        <p class="lead">Bastion Standby Power is a Columbus installer that treats standby generators like life-safety systems—because during an ice storm, they are.</p>
    </div>
</section>
<section class="section" style="padding-top:1rem">
    <div class="container grid-2">
        <div class="article-body">
            <p>We built Bastion for homeowners who want automatic backup that survives Ohio weather, utility coordination, and real household loads—not portable units that die after an hour of heavy use.</p>
            <p>Every project includes a load calculation, permit-ready electrical plans when needed, gas or LP coordination, and a commissioning walkthrough. The ERP behind the scenes tracks parts inventory, crew schedules, and invoices so your timeline stays honest.</p>
            <p><strong>Service area:</strong> Columbus metro, Dublin, Westerville, Hilliard, Grove City, Powell, and nearby Central Ohio communities.</p>
        </div>
        <img src="{{ config('brand.images.about') }}" alt="About Bastion Standby Power" style="border-radius:1rem">
    </div>
</section>
@endsection
