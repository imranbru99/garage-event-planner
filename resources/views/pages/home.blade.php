@extends('layouts.app')
@section('title', 'Civicbarn')
@section('meta_description', 'For automotive in Accra, Civicbarn uses Garage Event Planner instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Accra · Automotive</p>
<h1>Garage Event Planner</h1>
<p>For automotive in Accra, Civicbarn uses Garage Event Planner instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Civicbarn</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Civicbarn keeps</h2>
<p class="lede">These six books are the operating record for Garage Event Planner. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Garage Event Planner</h3><p>Job card, Plate, Due, Window start</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Garage Event Planner</h3><p>Account, Contact, Priority, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Civicbarn</h3><p>Currency, Issued, Due, Paid</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Accra</h3><p>Language, Shift, Hourly rate, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Garage Event Planner</h3><p>Supplier SKU, Last cost, Lead days, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Civicbarn</h3><p>Location, Closed, File reference, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Civicbarn Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@garage-event-planner.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@garage-event-planner.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
